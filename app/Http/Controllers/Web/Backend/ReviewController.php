<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class ReviewController extends Controller {
    /**
     * Display the list of reviewrs.
     *
     * @param Request $request
     * @return View|JsonResponse
     */
    public function index(Request $request): View | JsonResponse {
        if ($request->ajax()) {
            $data = Review::with(['product', 'user'])->latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('user_name', function ($data) {
                    if ($data->user->name) {
                        return $data->user->name;
                    } else {
                        return 'N/A';
                    }
                })
                ->addColumn('product_name', function ($data) {
                    if ($data->product->title) {
                        return $data->product->title;
                    } else {
                        return 'N/A';
                    }
                })
                ->addColumn('review', function ($data) {
                    $review = $data->review;
                    if ($review == null) {
                        return 'Not Available';
                    } else {
                        $shortReview = strlen($review) > 20 ? substr($review, 0, 20) . '...' : $review;
                        return $shortReview;
                    }
                })
                ->addColumn('status', function ($data) {
                    $statusOptions  = ['public' => 'Public', 'private' => 'Private'];
                    $statusDropdown = '<select class="form-select" onchange="changeStatus(' . $data->id . ', this.value)">';
                    foreach ($statusOptions as $value => $label) {
                        $selected = $data->status == $value ? 'selected' : '';
                        $statusDropdown .= '<option value="' . $value . '" ' . $selected . '>' . $label . '</option>';
                    }
                    $statusDropdown .= '</select>';
                    return $statusDropdown;
                })
                ->rawColumns(['user_name', 'product_name', 'status'])
                ->make();
        }
        return view('backend.layouts.review.index');
    }

    /**
     * Update the status of the review.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function status(Request $request, int $id): JsonResponse {
        $review = Review::findOrFail($id);

        $newStatus      = $request->input('status');
        $review->status = $newStatus;

        $review->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.',
            'data'    => $review,
        ]);
    }
}
