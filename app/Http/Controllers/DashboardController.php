<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalCategories = Category::count();

        $totalSubcategories = Subcategory::count();

        $totalProducts = Product::count();

        $totalQuantity = Product::sum('quantity');

        $outOfStockCount = Product::where('quantity', 0)
            ->count();

        $totalUsers = $request->user()->can('view users')
            ? User::count()
            : null;

        $recentProducts = Product::with('subcategory.category')
            ->latest()
            ->take(5)
            ->get();

        $outOfStockProducts = Product::where('quantity', 0)
            ->orderBy('name')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalCategories',
            'totalSubcategories',
            'totalProducts',
            'totalQuantity',
            'outOfStockCount',
            'totalUsers',
            'recentProducts',
            'outOfStockProducts'
        ));
    }
}