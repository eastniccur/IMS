@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <h2>Dashboard</h2>

    <p>
        Welcome back, {{ auth()->user()->name }}.
    </p>

    <h3>Inventory Overview</h3>

    <table border="1" cellpadding="12" cellspacing="0">

        <thead>
            <tr>
                <th>Metric</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>

            <tr>
                <td>Categories</td>
                <td>{{ $totalCategories }}</td>
            </tr>

            <tr>
                <td>Subcategories</td>
                <td>{{ $totalSubcategories }}</td>
            </tr>

            <tr>
                <td>Products</td>
                <td>{{ $totalProducts }}</td>
            </tr>

            <tr>
                <td>Available Units</td>
                <td>{{ number_format($totalQuantity) }}</td>
            </tr>

            <tr>
                <td>Out of Stock</td>
                <td style="color: red;">
                    {{ $outOfStockCount }}
                </td>
            </tr>

            @can('view users')

                <tr>
                    <td>Users</td>
                    <td>{{ $totalUsers }}</td>
                </tr>

            @endcan

        </tbody>

    </table>

    <br>

    @can('view products')

        <h3>Recently Added Products</h3>

        <table border="1" cellpadding="10" cellspacing="0">

            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Created</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($recentProducts as $product)

                    <tr>

                        <td>
                            <a href="{{ route('products.show', $product) }}">
                                {{ $product->name }}
                            </a>
                        </td>

                        <td>{{ $product->sku }}</td>

                        <td>
                            {{ $product->subcategory->category->name }}
                        </td>

                        <td>{{ $product->quantity }}</td>

                        <td>
                            {{ $product->created_at->format('d M Y') }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5">
                            No products available.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <br>

        <h3>Out-of-Stock Products</h3>

        <table border="1" cellpadding="10" cellspacing="0">

            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Quantity</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($outOfStockProducts as $product)

                    <tr>

                        <td>{{ $product->name }}</td>

                        <td>{{ $product->sku }}</td>

                        <td>{{ $product->quantity }}</td>

                        <td style="color: red;">
                            Out of Stock
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" style="color: green;">
                            No out-of-stock products.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    @endcan

@endsection