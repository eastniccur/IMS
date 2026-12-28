<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\TwoFactorController;

use App\Http\Middleware\EnsureTwoFactorEnabled;

Route::get('/', function () {
    return redirect()->route('dashboard.index');
    });
// 2FA set up
Route::middleware(['auth', 'password.confirm'])->group(function () {
    Route::get('/two-factor/setup', [
        TwoFactorController::class,
        'setup'
    ])->name('two-factor.setup');

    });



    // protection grouping for all routes.
Route::middleware(['auth', EnsureTwoFactorEnabled::class])->group(function () {

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard.index');

// Category routes
// resource routing
Route::resource('categories', CategoryController::class)
    ->whereNumber('category');

// subCategory routes
Route::resource('subcategories', SubcategoryController::class)
    ->whereNumber('subcategory');

// Product routes
Route::resource('products', ProductController::class)
    ->whereNumber('product');

});