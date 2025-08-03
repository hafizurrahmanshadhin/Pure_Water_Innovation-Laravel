<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller {
    /**
     * Display the dashboard page.
     *
     * @return View
     */
    public function index(): View {
        $totalUsers        = User::where('role', 'user')->where('status', 'active')->whereNull('deleted_at')->count();
        $totalProducts     = Product::where('status', 'active')->whereNull('deleted_at')->count();
        $totalReviewers    = Review::count();
        $totalTransactions = Transaction::where('status', 'active')->whereNull('deleted_at')->count();

        return view('backend.layouts.dashboard.index', compact(
            'totalUsers',
            'totalProducts',
            'totalReviewers',
            'totalTransactions',
        ));
    }
}
