<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // index
    public function index()
    {
        // retrieving data from db using ::all()
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    // create
    public function create()
    {
        return view('categories.create');
    }

    // store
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
        ->with('success', 'Category created successfuly');

    }

    // show
    public function show($id)
    {
        // using find0rFail() to search and display an error if missing
        $category = Category::findOrFail($id);

        return view('categories.show', compact('category'));
    }

    // edit
    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('categories.edit', compact('category'));
    }

    // update
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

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

    // Delete 
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}

