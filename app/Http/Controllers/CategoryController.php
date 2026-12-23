<?php

namespace App\Http\Controllers;

class CategoryController extends Controller
{
    private function getCategories()
    {
        return [
            [
                'id' => 1,
                'name' => 'Electronics',
                'description' => 'Electronic devices',
                'is_active' => true,
            ],
            [
                'id' => 2,
                'name' => 'Furniture',
                'description' => 'Office furniture',
                'is_active' => true,
            ],
            [
                'id' => 3,
                'name' => 'Groceries',
                'description' => 'Household supplies',
                'is_active' => false,
            ],
            [
                'id' => 4,
                'name' => 'Clothing',
                'description' => 'Fashion and apparel',
                'is_active' => true,
            ],
        ];
    }

    public function index()
    {
        $categories = $this->getCategories();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function show($id)
    {
        $category = collect($this->getCategories())
            ->firstWhere('id', $id);

        abort_if(!$category, 404);

        return view('categories.show', compact('category'));
    }

    public function edit($id)
    {
        $category = collect($this->getCategories())
            ->firstWhere('id', $id);

        abort_if(!$category, 404);

        return view('categories.edit', compact('category'));
    }
}