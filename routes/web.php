<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

// Route, method, url , action
Route::get('/dashboard',[DashboardController::class , 'index' ])
     ->name('dashboard.index');

// Category routes
Route::get('/categories',[CategoryController::class, 'index'] )
     ->name('categories.index');

Route::get('/categories/create', [CategoryController::class, 'create'])
     ->name('categories.create');

// processing the information filled in.
Route::post('/categories',[CategoryController::class, 'store'] )
     ->name('categories.store');


// Creating a dynamic placeholder
Route::get('/categories/{id}', [CategoryController::class, 'show'])
     ->whereNumber('id')
     ->name('categories.show');

Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])
     ->whereNumber('id')
     ->name('categories.edit');

// update
Route::put('/categories/{id}',[CategoryController::class, 'update'] )
     ->whereNumber('id')
     ->name('categories.update');

// Delete 
Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
    ->whereNumber('id')
    ->name('categories.destroy');


// product routes
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');
// Creating a dynamic placeholder
Route::get('/products/{id}', [ProductController::class, 'show'])
     ->whereNumber('id')
     ->name('products.show');




