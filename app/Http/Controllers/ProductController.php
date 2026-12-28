<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('subcategory.category')
            ->orderBy('name')
            ->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $subcategories = Subcategory::with('category')
            ->orderBy('name')
            ->get();

        return view(
            'products.create',
            compact('subcategories')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subcategory_id' => 'required|integer|exists:subcategories,id',

            'name' => 'required|string|max:255',

            'sku' => 'required|string|max:64|unique:products,sku',

            'description' => 'nullable|string|max:5000',

            'buying_price' => 'required|numeric|decimal:0,2|min:0|max:9999999999.99',

            'selling_price' => 'required|numeric|decimal:0,2|min:0|max:9999999999.99',
            'quantity' => 'required|integer|min:0|max:4294967295',


            'is_active' => 'required|boolean',
        ]);

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        $product->load('subcategory.category');

        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $subcategories = Subcategory::with('category')
            ->orderBy('name')
            ->get();

        return view(
            'products.edit',
            compact('product', 'subcategories')
        );
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'subcategory_id' => 'required|integer|exists:subcategories,id',

            'name' => 'required|string|max:255',

            'sku' => [
                'required',
                'string',
                'max:64',
                Rule::unique('products', 'sku')->ignore($product),
            ],

            'description' => 'nullable|string|max:5000',

            'buying_price' => 'required|numeric|decimal:0,2|min:0|max:9999999999.99',

            'selling_price' => 'required|numeric|decimal:0,2|min:0|max:9999999999.99',

            'quantity' => 'required|integer|min:0|max:4294967295',


            'is_active' => 'required|boolean',
        ]);

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}