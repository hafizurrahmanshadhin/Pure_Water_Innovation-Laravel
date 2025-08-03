<?php

namespace App\Http\Controllers\Web\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;

class ShopController extends Controller {
    /**
     * Display the shop page.
     *
     * @return View
     */
    public function index(): View {
        $stationarySolutions = Product::with('productDetail', 'photoGalleries')
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->where('category', 'stationary')
            ->orderBy('id', 'desc')
            ->get();

        $propertyManagements = Product::with('productDetail', 'photoGalleries')
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->where('category', 'management')
            ->orderBy('id', 'desc')
            ->take(3)
            ->get();

        $services = Product::with('productDetail', 'photoGalleries')
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->where('category', 'service')
            ->orderBy('id', 'desc')
            ->get();

        return view('frontend.layouts.shop.index', compact(
            'stationarySolutions',
            'propertyManagements',
            'services',
        ));
    }
}
