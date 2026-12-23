@extends('layouts.app')

@section('title', 'Product Details')

@section('content')

    <h2>Product Details</h2>

    <table>
        <tbody>
            <tr>
                <th>Product ID</th>
                <td>{{ $product['id'] }}</td>
            </tr>

            <tr>
                <th>Product Name</th>
                <td>{{ $product['name'] }}</td>
            </tr>

            <tr>
                <th>Category</th>
                <td>{{ $product['category'] }}</td>
            </tr>

            <tr>
                <th>Price</th>
                <td>KSh {{ number_format($product['price']) }}</td>
            </tr>

            <tr>
                <th>Available Quantity</th>
                <td>{{ $product['quantity'] }}</td>
            </tr>
        </tbody>
    </table>

    <br>

    <a href="{{ route('products.index') }}">
        Back to Products
    </a>

@endsection