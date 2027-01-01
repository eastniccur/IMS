@extends('layouts.app')

@section('title', 'Create Subcategory')

@section('content')

    <h2>Create Subcategory</h2>

    <form action="{{ route('subcategories.store') }}" method="POST" class="form">

        @csrf

        {{-- Fields are kept in one shared file --}}
        @include('subcategories.form')

        <button type="submit">
            Save Subcategory
        </button>

        <a href="{{ route('subcategories.index') }}" class="button button-secondary">
            Cancel
        </a>

    </form>

@endsection
