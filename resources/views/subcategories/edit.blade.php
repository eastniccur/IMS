@extends('layouts.app')

@section('title', 'Edit Subcategory')

@section('content')

    <h2>Edit Subcategory</h2>

    <form action="{{ route('subcategories.update', $subcategory) }}" method="POST" class="form">

        @csrf
        @method('PUT')

        {{-- Fields are kept in one shared file --}}
        @include('subcategories.form')

        <button type="submit">
            Update Subcategory
        </button>

        <a href="{{ route('subcategories.index') }}" class="button button-secondary">
            Cancel
        </a>

    </form>

@endsection
