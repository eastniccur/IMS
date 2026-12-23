<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    private function getProducts()
    {
        return [
            [
                'id' => 1,
                'name' => 'HP EliteBook',
                'category' => 'Electronics',
                'price' => 65000,
                'quantity' => 10,
            ],
            [
                'id' => 2,
                'name' => 'Office Chair',
                'category' => 'Furniture',
                'price' => 15000,
                'quantity' => 20,
            ],
            [
                'id' => 3,
                'name' => 'Wireless Mouse',
                'category' => 'Electronics',
                'price' => 1500,
                'quantity' => 30,
            ],
        ];
    }

    public function index()
    {
        $products = $this->getProducts();

        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        $product = collect($this->getProducts())
            ->firstWhere('id', $id);

        abort_if(!$product, 404);

        return view('products.show', compact('product'));
    }
}