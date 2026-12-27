<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubcategoryController extends Controller
{
    // Display all subcategories
    public function index()
    {
        $subcategories = Subcategory::with('category')->get();

        return view(
            'subcategories.index',
            compact('subcategories')
        );
    }

    // Display creation form
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view(
            'subcategories.create',
            compact('categories')
        );
    }

    // Store a new subcategory
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('subcategories', 'name')
                    ->where('category_id', $request->integer('category_id')),
            ],

            'description' => 'nullable|string|max:5000',

            'is_active' => 'required|boolean',
        ]);

        Subcategory::create($validated);

        return redirect()
            ->route('subcategories.index')
            ->with('success', 'Subcategory created successfully.');
    }

    // Display individual subcategory
    public function show(Subcategory $subcategory)
    {
        $subcategory->load('category');

        return view(
            'subcategories.show',
            compact('subcategory')
        );
    }

    // Display editing form
    public function edit(Subcategory $subcategory)
    {
        $categories = Category::orderBy('name')->get();

        return view(
            'subcategories.edit',
            compact('subcategory', 'categories')
        );
    }

    // Update subcategory
    public function update(
        Request $request,
        Subcategory $subcategory
    ) {
        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('subcategories', 'name')
                    ->where('category_id', $request->integer('category_id'))
                    ->ignore($subcategory),
            ],

            'description' => 'nullable|string|max:5000',

            'is_active' => 'required|boolean',
        ]);

        $subcategory->update($validated);

        return redirect()
            ->route('subcategories.index')
            ->with('success', 'Subcategory updated successfully.');
    }

    // Delete subcategory
    public function destroy(Subcategory $subcategory)
    {
        if ($subcategory->products()->exists()) {
        return redirect()
            ->route('subcategories.index')
            ->with(
                'error',
                'Cannot delete a subcategory containing products.'
            );
        
        }
        
        $subcategory->delete();

        return redirect()
            ->route('subcategories.index')
            ->with('success', 'Subcategory deleted successfully.');
    }
}