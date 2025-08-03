<?php

use App\Http\Controllers\Web\Backend\AboutUsController;
use App\Http\Controllers\Web\Backend\ContactController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\FabricationTechnologyController;
use App\Http\Controllers\Web\Backend\FAQController;
use App\Http\Controllers\Web\Backend\MissionController;
use App\Http\Controllers\Web\Backend\PartnerLevelController;
use App\Http\Controllers\Web\Backend\ProductController;
use App\Http\Controllers\Web\Backend\ReviewController;
use App\Http\Controllers\Web\Backend\TransactionController;
use App\Http\Controllers\Web\Backend\UserController;
use Illuminate\Support\Facades\Route;

//! Route for Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

//! Route for Users Page
Route::controller(UserController::class)->group(function () {
    Route::get('/user', 'index')->name('user.index');
    Route::get('/user/create', 'create')->name('user.create');
    Route::post('/user/store', 'store')->name('user.store');
    Route::get('/user/edit/{id}', 'edit')->name('user.edit');
    Route::put('/user/update/{id}', 'update')->name('user.update');
    Route::get('/user/status/{id}', 'status')->name('user.status');
    Route::delete('/user/destroy/{id}', 'destroy')->name('user.destroy');
});

//! Route for AboutUs Page
Route::controller(AboutUsController::class)->group(function () {
    Route::get('/about-us', 'index')->name('about-us.index');
    Route::patch('/about-us', 'update')->name('about-us.update');
});

//! Route for FAQ Page
Route::controller(FAQController::class)->group(function () {
    Route::get('/faq', 'index')->name('faq.index');
    Route::get('/faq/create', 'create')->name('faq.create');
    Route::post('/faq/store', 'store')->name('faq.store');
    Route::get('/faq/edit/{id}', 'edit')->name('faq.edit');
    Route::put('/faq/update/{id}', 'update')->name('faq.update');
    Route::get('/faq/status/{id}', 'status')->name('faq.status');
    Route::delete('/faq/destroy/{id}', 'destroy')->name('faq.destroy');
});

//! Route for Mission Page
Route::controller(MissionController::class)->group(function () {
    Route::get('/mission', 'index')->name('mission.index');
    Route::patch('/mission', 'update')->name('mission.update');
});

//! Route for Fabrication Technology Page
Route::controller(FabricationTechnologyController::class)->group(function () {
    Route::get('/fabrication-technology', 'index')->name('fabrication-technology.index');
    Route::patch('/fabrication-technology', 'update')->name('fabrication-technology.update');
});

//! Route for Partner Level Page
Route::controller(PartnerLevelController::class)->group(function () {
    Route::get('/partner-level', 'index')->name('partner-level.index');
    Route::post('/partner-level/store', 'store')->name('partner-level.store');
    Route::get('/partner-level/edit/{id}', 'edit')->name('partner-level.edit');
    Route::put('/partner-level/update/{id}', 'update')->name('partner-level.update');
    Route::get('/partner-level/status/{id}', 'status')->name('partner-level.status');
    Route::delete('/partner-level/destroy/{id}', 'destroy')->name('partner-level.destroy');
});

//! Route for Product Page
Route::controller(ProductController::class)->group(function () {
    Route::get('/product', 'index')->name('product.index');
    Route::get('/product/create', 'create')->name('product.create');
    Route::post('/product/store', 'store')->name('product.store');
    Route::get('/product/edit/{id}', 'edit')->name('product.edit');
    Route::patch('/product/update/{id}', 'update')->name('product.update');
    Route::get('/product/status/{id}', 'status')->name('product.status');
    Route::delete('/product/gellery/{photoGallery}', 'imageDestory')->name('product.gallery.destroy');
    Route::delete('/product/destroy/{id}', 'destroy')->name('product.destroy');
});

//! Route for Review Page
Route::controller(ReviewController::class)->group(function () {
    Route::get('/review', 'index')->name('review.index');
    Route::post('/review/status/{id}', 'status')->name('review.status');
});

//! Route for Invoice Page
Route::controller(TransactionController::class)->group(function () {
    Route::get('/transaction', 'index')->name('transaction.index');
    Route::get('/transaction/{id}', 'show')->name('transaction.show');
    Route::get('/transaction/download/{id}', 'download')->name('invoice.download');
    Route::get('/transaction/status/{id}', 'status')->name('transaction.status');
});

//! Route for Contacts Page
Route::controller(ContactController::class)->group(function () {
    Route::get('/contacts', 'index')->name('contacts.index');
    Route::get('/contacts/show/{id}', 'show')->name('contacts.show');
    Route::get('/contacts/status/{id}', 'status')->name('contacts.status');
    Route::delete('/contacts/destroy/{id}', 'destroy')->name('contacts.destroy');
});
