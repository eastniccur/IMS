@extends('layouts.app')

@section('title', 'Product Details')

@section('content')

    <h2>Product Details</h2>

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
                <td>KSh {{ number_format($product->buying_price, 2) }}</td>
            </tr>

            <tr>
                <th>Selling Price</th>
                <td>KSh {{ number_format($product->selling_price, 2) }}</td>
            </tr>

            <p>
                <strong>Available Quantity</strong>
                {{ $product->quantity }}
            </p>
            <p>
                <strong>Stock Status</strong>
                @if ($product->quantity > 0)
                    <span style="color: green;">
                        In Stock
                    </span>
                @else
                    <span style="color: red;">
                        Out of Stock
                    </span>
                @endif
            </p>
            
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

    <br>
    @can('edit products')
    <a href="{{ route('products.edit', $product) }}">
        Edit Product
    </a>
    @endcan

    |

    <a href="{{ route('products.index') }}">
        Back to Products
    </a>

@endsection