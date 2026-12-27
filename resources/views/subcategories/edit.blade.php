@extends('layouts.app')

@section('title', 'Edit Subcategory')

@section('content')

    <h2>Edit Subcategory</h2>

    <form
        action="{{ route('subcategories.update', $subcategory) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div>
            <label for="category_id">Parent Category</label>
            <br>

            <select name="category_id" id="category_id" required>

                <option value="">Select Category</option>

                @foreach ($categories as $category)

                    <option
                        value="{{ $category->id }}"
                        @selected(
                            old('category_id', $subcategory->category_id)
                            == $category->id
                        )
                    >
                        {{ $category->name }}
                    </option>

                @endforeach

            </select>

            @error('category_id')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="name">Subcategory Name</label>
            <br>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $subcategory->name) }}"
                required
            >

            @error('name')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="description">Description</label>
            <br>

            <textarea
                id="description"
                name="description"
                rows="4"
                cols="40"
            >{{ old('description', $subcategory->description) }}</textarea>

            @error('description')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="is_active">Status</label>

            <select name="is_active" id="is_active">

                <option
                    value="1"
                    @selected(old('is_active', $subcategory->is_active) == 1)
                >
                    Active
                </option>

                <option
                    value="0"
                    @selected(old('is_active', $subcategory->is_active) == 0)
                >
                    Inactive
                </option>

            </select>

            @error('is_active')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">
            Update Subcategory
        </button>

        <a href="{{ route('subcategories.index') }}">
            Cancel
        </a>

    </form>

@endsection