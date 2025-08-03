<?php

namespace App\Http\Controllers\Web\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\ProductDetail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller {
    /**
     * Fetch the cart items.
     *
     * @return JsonResponse
     */
    public function fetchCartItems(): JsonResponse {
        $userId = Auth::id();

        //! If the user is not authenticated, return an empty cart
        if (!$userId) {
            return response()->json([
                'cartItems'  => [],
                'totalPrice' => 0,
            ]);
        }

        $cartItems  = Cart::where('user_id', $userId)->with('product')->get();
        $totalPrice = $cartItems->sum('total_price');

        return response()->json([
            'cartItems'  => $cartItems,
            'totalPrice' => $totalPrice,
        ]);
    }

    /**
     * Add a product to the cart.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'price'      => 'required|numeric|min:0',
        ]);

        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'User not authenticated'], 403);
        }

        $productId = $request->input('product_id');
        $quantity  = $request->input('quantity');
        $price     = $request->input('price');

        $productDetail = ProductDetail::where('product_id', $productId)->first();
        if ($productDetail->quantity < $quantity) {
            return response()->json(['message' => 'Not enough product quantity available'], 400);
        }

        //? Check if the product already exists in the cart for the user
        $cartItem = Cart::where('user_id', $userId)->where('product_id', $productId)->first();

        if ($cartItem) {
            if ($productDetail->quantity < $cartItem->quantity + $quantity) {
                return response()->json(['message' => 'Not enough product quantity available'], 400);
            }

            $cartItem->quantity += $quantity;
            $cartItem->total_price = $cartItem->quantity * $cartItem->price;
            $cartItem->save();
        } else {
            $totalPrice = $quantity * $price;

            Cart::create([
                'user_id'     => $userId,
                'product_id'  => $productId,
                'quantity'    => $quantity,
                'price'       => $price,
                'total_price' => $totalPrice,
            ]);
        }

        return $this->getCartData($userId);
    }

    /**
     * Increase the quantity of a product in the cart.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function increase(Request $request): JsonResponse {
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
        ]);

        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'User not authenticated'], 403);
        }

        $cartItem = Cart::where('id', $request->input('cart_id'))->where('user_id', $userId)->first();
        if ($cartItem) {
            $productDetail = ProductDetail::where('product_id', $cartItem->product_id)->first();
            if ($productDetail->quantity < $cartItem->quantity + 1) {
                return response()->json(['message' => 'Not enough product quantity available'], 400);
            }
            $cartItem->quantity += 1;
            $cartItem->total_price = $cartItem->quantity * $cartItem->price;
            $cartItem->save();
        }

        return $this->getCartData($userId);
    }

    /**
     * Decrease the quantity of a product in the cart.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function decrease(Request $request): JsonResponse {
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
        ]);

        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'User not authenticated'], 403);
        }

        $cartItem = Cart::where('id', $request->input('cart_id'))->where('user_id', $userId)->first();
        if ($cartItem && $cartItem->quantity > 1) {
            $cartItem->quantity -= 1;
            $cartItem->total_price = $cartItem->quantity * $cartItem->price;
            $cartItem->save();
        }

        return $this->getCartData($userId);
    }

    /**
     * Remove a product from the cart.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function remove(Request $request): JsonResponse {
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
        ]);

        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'User not authenticated'], 403);
        }

        Cart::where('id', $request->input('cart_id'))->where('user_id', $userId)->delete();

        return $this->getCartData($userId);
    }

    /**
     * Validate the product quantity.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function validateQuantity(Request $request): JsonResponse {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $productId = $request->input('product_id');
        $quantity  = $request->input('quantity');

        $productDetail = ProductDetail::where('product_id', $productId)->first();
        if ($productDetail->quantity < $quantity) {
            return response()->json(['valid' => false, 'message' => 'Not enough product quantity available'], 400);
        }

        return response()->json(['valid' => true]);
    }

    /**
     * Get the cart data.
     *
     * @param int $userId
     * @return JsonResponse
     */
    private function getCartData(int $userId): JsonResponse {
        $cartItems  = Cart::where('user_id', $userId)->with('product')->get();
        $totalPrice = $cartItems->sum('total_price');

        return response()->json([
            'message'    => 'Product added to cart successfully',
            'cartItems'  => $cartItems,
            'totalPrice' => $totalPrice,
        ]);
    }

    /**
     * Check if the user has items in the cart.
     *
     * @return JsonResponse
     */
    public function hasItems(): JsonResponse {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['hasItems' => false]);
        }

        $hasItems = Cart::where('user_id', $userId)->exists();
        return response()->json(['hasItems' => $hasItems]);
    }
}
