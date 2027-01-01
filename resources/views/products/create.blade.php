@extends('layouts.app')

@section('title', 'Create Product')

@section('content')

    <h2>Create Product</h2>

    <form action="{{ route('products.store') }}" method="POST" class="form">

        @csrf

        @include('products.form')

        <button type="submit">
            Save Product
        </button>

        <a href="{{ route('products.index') }}" class="button button-secondary">
            Cancel
        </a>

    </form>

@endsection
