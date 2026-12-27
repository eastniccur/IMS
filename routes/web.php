<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SubcategoryController;

Route::get('/', function () {
    return view('welcome');
});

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