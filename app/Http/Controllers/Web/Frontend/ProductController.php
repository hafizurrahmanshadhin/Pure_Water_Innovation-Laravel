<?php
namespace App\Http\Controllers\Web\Frontend;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use App\Models\PartnerLevel;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller {
    /**
     * Display the specified product with all the details and also frequently asked questions.
     *
     * @param string $productSlug
     * @return View
     */
    public function show($productSlug): View {
        $product = Product::with(['productDetail', 'photoGalleries'])->whereSlug($productSlug)->firstOrFail();
        $faqs    = FAQ::where('status', 'active')->whereNull('deleted_at')->latest()->get();

        //! Calculate ratings distribution
        $totalReviews = $product->reviews()->count();
        $ratings      = [
            ['stars' => 5, 'count' => $product->reviews()->where('rating', 5)->count()],
            ['stars' => 4, 'count' => $product->reviews()->where('rating', 4)->count()],
            ['stars' => 3, 'count' => $product->reviews()->where('rating', 3)->count()],
            ['stars' => 2, 'count' => $product->reviews()->where('rating', 2)->count()],
            ['stars' => 1, 'count' => $product->reviews()->where('rating', 1)->count()],
        ];

        //* Calculate percentage for each rating
        foreach ($ratings as &$rating) {
            $rating['percentage'] = $totalReviews > 0 ? ($rating['count'] / $totalReviews) * 100 : 0;
        }

        //* Get the user's transaction count within the last six months
        $userId           = auth()->id();
        $transactionCount = Transaction::countTransection($userId);

        //* Determine the user's partner level and discount percentage
        $partnerLevels      = PartnerLevel::where('status', 'active')->whereNull('deleted_at')->orderBy('max_units_sold', 'asc')->get();
        $discountPercentage = 0;

        foreach ($partnerLevels as $level) {
            if ($transactionCount >= $level->min_units_sold && ($level->max_units_sold === null || $transactionCount <= $level->max_units_sold)) {
                $discountPercentage = $level->discount_percentage;
                break;
            }
        }

        //! Calculate the discounted price
        $originalPrice   = $product->productDetail->price ?? 0;
        $discountedPrice = $originalPrice - ($originalPrice * ($discountPercentage / 100));

        $data = [
            'product'            => $product,
            'faqs'               => $faqs,
            'reating'            => $product->rating(),
            'reatingCount'       => count($product->reviews),
            'ratings'            => $ratings,
            'discountPercentage' => $discountPercentage,
            'discountedPrice'    => $discountedPrice,
        ];

        return view('frontend.layouts.product-details.index', $data);
    }

    /**
     * Search for products by title or category.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function search(Request $request): JsonResponse {
        $query = $request->input('query');

        $products = Product::select('title', 'slug')
            ->where('title', 'LIKE', "%{$query}%")
            ->orWhere('category', 'LIKE', "%{$query}%")
            ->where('status', 'active')
            ->get();

        return response()->json($products);
    }
}
