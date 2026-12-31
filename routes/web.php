<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Middleware\EnsureTwoFactorEnabled;
use App\Http\Controllers\UserController;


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
// The routes can only be viewed only when user is logged in, has 2FA and is eligible to do the action.
// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('can:view dashboard')
    ->name('dashboard.index');

// Category routes
// resource routing
Route::resource('categories', CategoryController::class)
    ->middlewareFor(
        ['index', 'show'],
        'can:view categories'
        )

    ->middlewareFor(
        ['create', 'store'],
        'can:create categories'

        )

    ->middlewareFor(
        ['edit', 'update'],
        'can:edit categories'
        )

    ->middlewareFor(
        'destroy',
        'can:delete categories'
        )
    ->whereNumber('category');

// subCategory routes
Route::resource('subcategories', SubcategoryController::class)
    ->middlewareFor(
        ['index', 'show'],
        'can:view subcategories'
        )
    ->middlewareFor(
        ['create', 'store'],
        'can:create subcategories'
        )

        

    ->middlewareFor(
        ['edit', 'update'],
        'can:edit subcategories'
        )

    ->middlewareFor(
        'destroy',
        'can:delete subcategories'
        )
    ->whereNumber('subcategory');

// Product routes
Route::resource('products', ProductController::class)
    ->middlewareFor(
        ['index', 'show'],
        'can:view products'
        )

    ->middlewareFor(
        ['create', 'store'],
        'can:create products'
        )

    ->middlewareFor(
        ['edit', 'update'],
        'can:edit products'
        )

    ->middlewareFor(
        'destroy',
         'can:delete products'
        )
    ->whereNumber('product');



// User Management

Route::resource('users', UserController::class)

    ->only([
        'index',
        'create',
        'store',
        'edit',
        'update',
    ])

    ->middlewareFor(
        'index',
        'can:view users'
    )

    ->middlewareFor(
        ['create', 'store'],
        ['can:create users', 'can:manage roles', 'password.confirm']
    )

    ->middlewareFor(
        ['edit', 'update'],
        ['can:edit users', 'can:manage roles', 'password.confirm']
    );

});