<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureTwoFactorEnabled;
use Illuminate\Support\Facades\Route;

// The home page sends the user to the dashboard
Route::get('/', function () {
    return redirect()->route('dashboard.index');
});

// 2FA set up
Route::middleware(['auth', 'password.confirm'])->group(function () {
    Route::get('/two-factor/setup', [TwoFactorController::class, 'setup'])
        ->name('two-factor.setup');
});

// Protected routes: the user must be logged in, have 2FA enabled
// and have the permission named in each "can:" check.
Route::middleware(['auth', EnsureTwoFactorEnabled::class])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('can:view dashboard')
        ->name('dashboard.index');

    // Change password page (every user can change their own password).
    // The form is saved by Fortify, so only the page is needed here.
    Route::view('/change-password', 'auth.change-password')
        ->name('password.change');

    // Categories
    Route::resource('categories', CategoryController::class)
        ->middlewareFor(['index', 'show'], 'can:view categories')
        ->middlewareFor(['create', 'store'], 'can:create categories')
        ->middlewareFor(['edit', 'update'], 'can:edit categories')
        ->middlewareFor('destroy', 'can:delete categories')
        ->whereNumber('category');

    // Subcategories
    Route::resource('subcategories', SubcategoryController::class)
        ->middlewareFor(['index', 'show'], 'can:view subcategories')
        ->middlewareFor(['create', 'store'], 'can:create subcategories')
        ->middlewareFor(['edit', 'update'], 'can:edit subcategories')
        ->middlewareFor('destroy', 'can:delete subcategories')
        ->whereNumber('subcategory');

    // Products
    Route::resource('products', ProductController::class)
        ->middlewareFor(['index', 'show'], 'can:view products')
        ->middlewareFor(['create', 'store'], 'can:create products')
        ->middlewareFor(['edit', 'update'], 'can:edit products')
        ->middlewareFor('destroy', 'can:delete products')
        ->whereNumber('product');

    // User management (also asks for the password again)
    Route::resource('users', UserController::class)
        ->only(['index', 'create', 'store', 'edit', 'update'])
        ->middlewareFor('index', 'can:view users')
        ->middlewareFor(
            ['create', 'store'],
            ['can:create users', 'can:manage roles', 'password.confirm']
        )
        ->middlewareFor(
            ['edit', 'update'],
            ['can:edit users', 'can:manage roles', 'password.confirm']
        );
});
