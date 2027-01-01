@extends('layouts.app')

@section('title', 'Product Details')

@section('content')

    <h2>Product Details</h2>

    <div class="table-wrap">
    <table>
        <tbody>

            <tr>
                <th>Product ID</th>
                <td>{{ $product->id }}</td>
            </tr>

            <tr>
                <th>Product Name</th>
                <td>{{ $product->name }}</td>
            </tr>

            <tr>
                <th>SKU</th>
                <td>{{ $product->sku }}</td>
            </tr>

            <tr>
                <th>Category</th>
                <td>{{ $product->subcategory->category->name }}</td>
            </tr>

            <tr>
                <th>Subcategory</th>
                <td>{{ $product->subcategory->name }}</td>
            </tr>

            <tr>
                <th>Description</th>
                <td>{{ $product->description ?? 'No description' }}</td>
            </tr>

            <tr>
                <th>Buying Price</th>
                <td>{{ config('app.currency') }} {{ number_format($product->buying_price, 2) }}</td>
            </tr>

            <tr>
                <th>Selling Price</th>
                <td>{{ config('app.currency') }} {{ number_format($product->selling_price, 2) }}</td>
            </tr>

            {{-- Stock details as normal table rows --}}
            <tr>
                <th>Available Quantity</th>
                <td>{{ $product->quantity }}</td>
            </tr>

            <tr>
                <th>Stock Status</th>
                <td>
                    @if ($product->quantity > 0)
                        <span class="text-success">In Stock</span>
                    @else
                        <span class="text-danger">Out of Stock</span>
                    @endif
                </td>
            </tr>

            <tr>
                <th>Status</th>
                <td>
                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                </td>
            </tr>

            <tr>
                <th>Created At</th>
                <td>{{ $product->created_at }}</td>
            </tr>

        </tbody>
    </table>
    </div>

    @can('edit products')
    <a href="{{ route('products.edit', $product) }}" class="button">
        Edit Product
    </a>
    @endcan

    <a href="{{ route('products.index') }}" class="button button-secondary">
        Back to Products
    </a>

@endsection
