<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // Display all categories
    public function index()
    {
        $categories = Category::all();

        return view('categories.index', compact('categories'));
    }

    // Display creation form
    public function create()
    {
        return view('categories.create');
    }

    // Store a new category
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        Category::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category created successfully.');
    }

    // Display an individual category
    // route model binding
    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    // Display editing form
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    // Update an existing category
    // route model binding
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($category),
            ],

            'description' => 'nullable|string',

            'is_active' => 'required|boolean',
        ]);

        $category->update($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    // Delete an existing category
    public function destroy(Category $category)
    {
        if ($category->subcategories()->exists()) {

        return redirect()
            ->route('categories.index')
            ->with(
                'error',
                'Cannot delete a category containing subcategories.'
            );
        }
        
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}