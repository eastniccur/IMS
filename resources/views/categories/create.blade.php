@extends('layouts.app')

@section('title', 'Add Category')

@section('content')

    <h2>Create Category</h2>

    <form action="{{ route('categories.store') }}" method="POST">

        @csrf

        <div>
            <label for="name">Category Name:</label><br>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
            >
        </div>

        @error('name')
            <p style="color: red;">
            {{ $message }}
            </p>
        @enderror

        <br>

        <div>
            <label for="description">Category Description:</label><br>

            <textarea
                id="description"
                name="description"
                placeholder="Your description..."
                >
                {{ old('description')}}
            </textarea>
        </div>
        @error('description')
            <p style="color: red;">
                {{ $message }}
            </p>
        @enderror

        <br>

        <div>
            <label for="status">Status</label>

            <select name="is_active">

                <option value="1" @selected(old('is_active', '1') == '1')>
                    Active
                </option>

                <option value="0" @selected(old('is_active', '1') == '0')>
                    Inactive
                </option>
            </select>
        </div>

        @error('is_active')
            <p style="color: red;">
                {{ $message }}
            </p>
        @enderror

        <br>

        <button type="submit">
            Save Category
        </button>
        <br>

        <a href="{{ route('categories.index') }}">
        Back to Categories
        </a>

    </form>

@endsection