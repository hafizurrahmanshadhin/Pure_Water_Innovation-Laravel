<?php

namespace App\Http\Controllers\Web\Frontend;

use App\Http\Controllers\Controller;
use App\Models\FabricationTechnology;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller {
    /**
     * Display the home page.
     *
     * @return View
     */
    public function index(): View {
        $privateUses = Product::with('productDetail', 'photoGalleries')
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->where('category', 'stationary')
            ->orderBy('id', 'desc')
            ->take(6)
            ->get();

        $propertyManagements = Product::with('productDetail', 'photoGalleries')
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->where('category', 'management')
            ->orderBy('id', 'desc')
            ->take(3)
            ->get();

        $fabricationsTechnology = FabricationTechnology::first();

        return view('frontend.layouts.home.index', compact(
            'privateUses',
            'propertyManagements',
            'fabricationsTechnology'
        ));
    }
}
