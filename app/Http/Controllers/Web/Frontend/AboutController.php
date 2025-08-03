<?php

namespace App\Http\Controllers\Web\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use App\Models\Mission;
use App\Models\Review;
use Illuminate\View\View;

class AboutController extends Controller {
    /**
     * Display the about us page.
     *
     * @return View
     */
    public function index(): View {
        $about         = AboutUs::whereNull('deleted_at')->first();
        $missions      = Mission::with('missionItems')->get();
        $clientReviews = Review::with('user')->where('status', 'public')->take(5)->get();

        return view('frontend.layouts.about.index', compact(
            'about',
            'missions',
            'clientReviews',
        ));
    }
}
