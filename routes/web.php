<?php

use App\Http\Controllers\Web\Frontend\AboutController;
use App\Http\Controllers\Web\Frontend\CartController;
use App\Http\Controllers\Web\Frontend\CompanyInformationController;
use App\Http\Controllers\Web\Frontend\ContactController;
use App\Http\Controllers\Web\Frontend\DynamicPageController;
use App\Http\Controllers\Web\Frontend\HomeController;
use App\Http\Controllers\Web\Frontend\ProductController;
use App\Http\Controllers\Web\Frontend\ProfileController;
use App\Http\Controllers\Web\Frontend\ReviewController;
use App\Http\Controllers\Web\Frontend\ShopController;
use App\Http\Controllers\Web\Frontend\StripePaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('store-contact');

//! This Route is for Company Information
Route::get('/company-info', [CompanyInformationController::class, 'index'])->name('company-info');
Route::post('/company-info', [CompanyInformationController::class, 'store'])->name('company-info.store');

//! This Route is for Dynamic Page in the frontend footer
Route::get('/page/{page_slug}', [DynamicPageController::class, 'index'])->name('custom.page');

Route::middleware('auth')->group(function () {
    //! This Route is for Company Information
    // Route::get('/company-info', [CompanyInformationController::class, 'index'])->name('company-info');
    // Route::post('/company-info', [CompanyInformationController::class, 'store'])->name('company-info.store');

    Route::get('/shop', [ShopController::class, 'index'])->name('shop');

    //! This Route is for showing the spcific product
    Route::get('product/{productSlug}', [ProductController::class, 'show'])->name('product.show');

    //! This Route is for searching the products
    Route::get('/search-products', [ProductController::class, 'search'])->name('products.search');

    //! This Route is for Cart
    Route::get('/cart-items', [CartController::class, 'fetchCartItems'])->name('cart.items');
    Route::post('/cart/store', [CartController::class, 'store'])->name('cart.store');
    Route::post('/cart/increase', [CartController::class, 'increase'])->name('cart.increase');
    Route::post('/cart/decrease', [CartController::class, 'decrease'])->name('cart.decrease');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/validate-quantity', [CartController::class, 'validateQuantity'])->name('cart.validateQuantity');
    Route::get('/cart/has-items', [CartController::class, 'hasItems'])->name('cart.hasItems');

    //! This Route is for Review
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    Route::view('/payment', 'frontend.layouts.shop.payment')->name('payment');

    //! Route for User Profile
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile')->middleware('user');

    Route::post('/edit-profile', [ProfileController::class, 'EditProfile'])
        ->name('user.edit.profile')->middleware('user');

    Route::get('/profile/partner', [ProfileController::class, 'ShowPartnershipDetails'])
        ->name('partner-details')->middleware('user');

    Route::patch('/update-profile', [App\Http\Controllers\Web\Backend\Settings\ProfileController::class, 'UpdateProfile'])
        ->name('user.update.profile')->middleware('user');
    Route::put('/update-profile-password', [App\Http\Controllers\Web\Backend\Settings\ProfileController::class, 'UpdatePassword'])
        ->name('user.update.Password')->middleware('user');

    //! This Route is for Stripe Payment
    Route::controller(StripePaymentController::class)->group(callback: function () {
        Route::post('stripe/checkout', 'checkout')->name('stripe.checkout');
        Route::get('stripe/success', 'success')->name('stripe.payment.success');
        Route::get('stripe/cancel', 'cancel')->name('stripe.payment.cancel');
    });
});

require __DIR__ . '/auth.php';
