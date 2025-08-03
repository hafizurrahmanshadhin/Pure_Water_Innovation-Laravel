<?php
namespace App\Http\Controllers\Web\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\PartnerLevel;
use App\Models\ProductDetail;
use App\Models\Transaction;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Stripe;

class StripePaymentController extends Controller {
    /**
     * Redirect to Stripe checkout
     *
     * @param Request $request
     */
    public function checkout(Request $request): RedirectResponse {
        $cartItems  = Cart::where('user_id', Auth::id())->with('product')->get();
        $totalPrice = $cartItems->sum('total_price');

        //* Set the Stripe API key
        Stripe::setApiKey(config('stripe.secret_key'));

        $successUrl = route('stripe.payment.success') . '?session_id={CHECKOUT_SESSION_ID}&notes=' . urlencode($request->notes);
        $cancelUrl  = route('stripe.payment.cancel');

        //* Create a checkout session with SEPA Direct Debit enabled
        $session = StripeSession::create([
            'payment_method_types' => ['card', 'sepa_debit'],
            'line_items'           => $cartItems->map(function ($item) {
                return [
                    'price_data' => [
                        'currency'     => 'eur',
                        'product_data' => [
                            'name' => $item->product->title,
                        ],
                        'unit_amount'  => round($item->price * 100),
                    ],
                    'quantity'   => $item->quantity,
                ];
            })->toArray(),
            'mode'                 => 'payment',
            'customer_email'       => Auth::user()->email,
            'success_url'          => $successUrl,
            'cancel_url'           => $cancelUrl,
        ]);

        return redirect()->away($session->url);
    }

    /**
     * Success URL for Stripe
     *
     * @param Request $request
     */
    public function success(Request $request): RedirectResponse {
        DB::beginTransaction();

        try {
            //* Retrieve the Stripe session by session_id
            $session = StripeSession::retrieve($request->session_id);

            //* Get the total amount from the session (in cents, so divide by 100)
            $amount = $session->amount_total / 100;

            //! Create a new transaction record
            $transaction = Transaction::create([
                'user_id'        => Auth::id(),
                'transaction_id' => $request->session_id,
                'amount'         => $amount,
                'currency'       => 'eur',
                'payment_status' => 'paid',
                'payment_method' => $session->payment_method_types[0],
                'name'           => 'Cart Checkout',
            ]);

            //! Get the user's transaction count within the last six months
            $userId           = Auth::id();
            $transactionCount = Transaction::countTransection($userId);

            //? Determine the user's partner level and discount percentage
            $partnerLevels      = PartnerLevel::where('status', 'active')->whereNull('deleted_at')->orderBy('max_units_sold', 'asc')->get();
            $discountPercentage = 0;

            foreach ($partnerLevels as $level) {
                if ($transactionCount >= $level->min_units_sold && ($level->max_units_sold === null || $transactionCount <= $level->max_units_sold)) {
                    $discountPercentage = $level->discount_percentage;
                    break;
                }
            }

            //! Create order records for each item in the cart
            $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
            foreach ($cartItems as $item) {
                $originalPrice = $item->price;
                $payedAmount   = $item->price * $item->quantity;

                Order::create([
                    'transaction_id'      => $transaction->id,
                    'user_id'             => Auth::id(),
                    'product_id'          => $item->product_id,
                    'product_price'       => $originalPrice,
                    'quantity'            => $item->quantity,
                    'discount_percentage' => $discountPercentage,
                    'payed_amount'        => $payedAmount,
                    'currency'            => 'usd',
                    'payment_status'      => 'paid',
                    'notes'               => $request->notes,
                ]);

                //! Decrease the product quantity in the product_details table
                $productDetail = ProductDetail::where('product_id', $item->product_id)->first();
                if ($productDetail) {
                    $productDetail->quantity -= $item->quantity;
                    $productDetail->save();
                }
            }

            //! Clear the cart after successful payment
            Cart::where('user_id', Auth::id())->delete();

            //! Create the invoice
            $this->createInvoice($transaction);

            DB::commit();

            return redirect()->route('shop')->with('t-success', 'Payment successful');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->route('shop')->with('t-error', $e->getMessage());
        }
    }

    /**
     * Create an invoice for the transaction
     *
     * @param Transaction $transaction
     */
    private function createInvoice(Transaction $transaction): void {
        $invoiceNumber = 'INV-' . strtoupper(uniqid());

        $invoiceData = [
            'user_id'        => $transaction->user_id,
            'transaction_id' => $transaction->id,
            'invoice_number' => $invoiceNumber,
            'invoice_date'   => now(),
            'total_amount'   => $transaction->amount,
            'currency'       => $transaction->currency,
            'status'         => 'paid',
            'notes'          => $transaction->name,
        ];

        Invoice::create($invoiceData);
    }

    /**
     * Cancel URL for Stripe
     *
     * @param Request $request
     */
    public function cancel(): RedirectResponse {
        return redirect()->route('shop')->with('t-error', 'Payment cancelled');
    }
}
