@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')

    <h2>Edit Category</h2>

    <form>
        <div>
            <label for="name">Category Name</label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ $category['name'] }}"
            >
        </div>

        <br>

        <div>
            <label for="description">Description</label>

            <textarea
                id="description"
                name="description"
            >{{ $category['description'] }}</textarea>
        </div>

        <br>

        <div>
            <label for="status">Status</label>

            <select id="status" name="Active">
                <option value="1" @selected($category['is_active'])>
                    Active
                </option>

                <option value="0" @selected(!$category['is_active'])>
                    Inactive
                </option>
            </select>
        </div>

        <br>

        <button type="button" disabled>
            Update Category
        </button>

        <a href="{{ route('categories.index') }}">
            Cancel
        </a>
    </form>

@endsection