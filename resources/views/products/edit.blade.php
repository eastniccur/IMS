@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')

    <h2>Edit Product</h2>

    <form
        action="{{ route('products.update', $product) }}"
        method="POST"
    >

        @csrf
        @method('PUT')

        @include('products.form')

        <button type="submit">
            Update Product
        </button>

        <a href="{{ route('products.index') }}">
            Cancel
        </a>

    </form>

@endsection