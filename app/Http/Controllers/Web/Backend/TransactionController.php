<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\SystemSetting;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class TransactionController extends Controller {
    /**
     * Display the list of transactions.
     *
     * @param Request $request
     * @return JsonResponse|View
     */
    public function index(Request $request): JsonResponse | View {
        if ($request->ajax()) {
            $data = Transaction::with(['user', 'orders.product', 'invoices'])->latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('user_name', function ($data) {
                    if ($data->user->name) {
                        return $data->user->name;
                    } else {
                        return 'N/A';
                    }
                })
                ->addColumn('image', function ($data) {
                    $defaultImage = asset('frontend/images/profile-avatar.png');
                    if ($data->user->avatar) {
                        $url = asset($data->user->avatar);
                    } else {
                        $url = $defaultImage;
                    }
                    return '<img src="' . $url . '" alt="Image" width="50px" height="50px">';
                })
                ->addColumn('invoice_number', function ($data) {
                    return $data->invoices->isNotEmpty() ? $data->invoices->first()->invoice_number : 'No Invoice';
                })
                ->addColumn('status', function ($data) {
                    $backgroundColor  = $data->status == "active" ? '#4CAF50' : '#ccc';
                    $sliderTranslateX = $data->status == "active" ? '26px' : '2px';
                    $sliderStyles     = "position: absolute; top: 2px; left: 2px; width: 20px; height: 20px; background-color: white; border-radius: 50%; transition: transform 0.3s ease; transform: translateX($sliderTranslateX);";

                    $status = '<div class="form-check form-switch" style="margin-left:40px; position: relative; width: 50px; height: 24px; background-color: ' . $backgroundColor . '; border-radius: 12px; transition: background-color 0.3s ease; cursor: pointer;">';
                    $status .= '<input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status" style="position: absolute; width: 100%; height: 100%; opacity: 0; z-index: 2; cursor: pointer;">';
                    $status .= '<span style="' . $sliderStyles . '"></span>';
                    $status .= '<label for="customSwitch' . $data->id . '" class="form-check-label" style="margin-left: 10px;"></label>';
                    $status .= '</div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="javascript:void(0);" data-id="' . $data->id . '" class="btn btn-info fs-14 text-white view-icn" title="View Details">
                                    <i class="fe fe-eye"></i>
                                </a>

                                <a href="' . route('invoice.download', $data->invoices->first()->id) . '" class="btn btn-success fs-14 text-white" title="Download Invoice">
                                    <i class="fe fe-download"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['user_name', 'image', 'transaction_id', 'status', 'action'])
                ->make();
        }
        return view('backend.layouts.transaction.index');
    }

    /**
     * Display the details of a transaction.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse {
        $invoice        = Invoice::with(['user', 'transaction.orders.product'])->findOrFail($id);
        $systemSettings = SystemSetting::first();

        $view = view('backend.layouts.invoices.pdf', compact('invoice', 'systemSettings'))->render();
        return response()->json(['html' => $view]);
    }

    /**
     * Download the invoice.
     *
     * @param int $id
     */
    public function download(int $id) {
        $invoice        = Invoice::with(['user', 'transaction.orders.product'])->findOrFail($id);
        $systemSettings = SystemSetting::first();

        //* Generate the PDF
        $pdf = PDF::loadView('backend.layouts.invoices.pdf', compact('invoice', 'systemSettings'));

        //! Download the PDF
        return $pdf->download('invoice_' . $invoice->invoice_number . '.pdf');
    }

    /**
     * Change the status of the transaction.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function status(int $id): JsonResponse {
        $data = Transaction::findOrFail($id);
        if ($data->status == 'active') {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        }
    }
}
