@extends('layouts.app')

@section('title', 'Create Category')

@section('content')

    <h2>Create Category</h2>

    <form action="{{ route('categories.store') }}" method="POST" class="form">

        @csrf

        {{-- Fields are kept in one shared file --}}
        @include('categories.form')

        <button type="submit">
            Save Category
        </button>

        <a href="{{ route('categories.index') }}" class="button button-secondary">
            Cancel
        </a>

    </form>

@endsection
