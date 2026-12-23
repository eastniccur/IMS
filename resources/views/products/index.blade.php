@extends('layouts.app')

@section('title', 'Product Management')

@section('content')

    <h2>Product Management</h2>

    <p>View all available products.</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product['id'] }}</td>

                    <td>{{ $product['name'] }}</td>

                    <td>{{ $product['category'] }}</td>

                    <td>KSh {{ number_format($product['price']) }}</td>

                    <td>{{ $product['quantity'] }}</td>

                    <td>
                        <a href="{{ route('products.show', ['id' => $product['id']]) }}">
                            View
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No products available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection