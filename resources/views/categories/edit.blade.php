@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')

    <h2>Edit Category</h2>

    <p>Update the existing category information.</p>

    <form action="{{ route('categories.update', ['id' => $category->id]) }}"
          method="POST">

        @csrf
        @method('PUT')

        {{-- Category Name --}}
        <div>
            <label for="name">Category Name</label>
            <br>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $category->name) }}"
                required
            >

            @error('name')
                <p style="color: red;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <br>

        {{-- Category Description --}}
        <div>
            <label for="description">Description</label>
            <br>

            <textarea
                id="description"
                name="description"
                rows="4"
                cols="40"
            >{{ old('description', $category->description) }}</textarea>

            @error('description')
                <p style="color: red;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <br>

        {{-- Category Status --}}
        <div>
            <label for="is_active">Status</label>
            <br>

            <select id="is_active" name="is_active">

                <option
                    value="1"
                    @selected(old('is_active', $category->is_active) == 1)
                >
                    Active
                </option>

                <option
                    value="0"
                    @selected(old('is_active', $category->is_active) == 0)
                >
                    Inactive
                </option>

            </select>

            @error('is_active')
                <p style="color: red;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <br>

        {{-- Form Actions --}}
        <button type="submit">
            Update Category
        </button>

        <a href="{{ route('categories.index') }}">
            Cancel
        </a>

    </form>

@endsection