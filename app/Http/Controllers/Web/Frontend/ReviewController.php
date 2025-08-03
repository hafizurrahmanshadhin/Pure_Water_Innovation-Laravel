<?php

namespace App\Http\Controllers\Web\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller {
    /**
     * Store a newly created review in storage or update the existing review.
     *
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function store(Request $request): JsonResponse | RedirectResponse {
        try {
            $validate = Validator::make($request->all(), [
                'rating'     => 'required|integer|min:0|max:5',
                'review'     => 'nullable|string',
                'product_id' => 'required|exists:products,id',
            ]);

            if ($validate->fails()) {
                return response()->json([
                    'success' => false,
                    'errors'  => $validate->errors(),
                ], 200);
            }

            $userId    = auth()->id();
            $productId = $request->input('product_id');

            //? Check if the user has already reviewed this product
            $existingReview = Review::where('user_id', $userId)
                ->where('product_id', $productId)
                ->first();

            if ($existingReview) {
                //! Update the existing review
                $existingReview->update([
                    'rating' => $request->input('rating'),
                    'review' => $request->input('review'),
                ]);
            } else {
                //* Create a new review
                Review::create([
                    'user_id'    => $userId,
                    'product_id' => $productId,
                    'rating'     => $request->input('rating'),
                    'review'     => $request->input('review'),
                ]);
            }

            return redirect()->back()->with('t-success', 'Review submitted successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', 'An error occurred: ' . $e->getMessage());
        }
    }
}
