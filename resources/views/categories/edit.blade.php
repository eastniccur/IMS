@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')

    <h2>Edit Category</h2>

    <form action="{{ route('categories.update', $category) }}" method="POST" class="form">

        @csrf
        @method('PUT')

        {{-- Fields are kept in one shared file --}}
        @include('categories.form')

        <button type="submit">
            Update Category
        </button>

        <a href="{{ route('categories.index') }}" class="button button-secondary">
            Cancel
        </a>

    </form>

@endsection
