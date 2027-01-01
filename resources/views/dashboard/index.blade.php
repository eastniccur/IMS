@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <h2>Dashboard</h2>

    <p>
        Welcome back, {{ auth()->user()->name }}.
    </p>

    <h3>Inventory Overview</h3>

    {{-- Summary boxes: one card per total --}}
    <div class="cards">
        <div class="card">
            <p>Categories</p>
            <strong>{{ $totalCategories }}</strong>
        </div>

        <div class="card">
            <p>Subcategories</p>
            <strong>{{ $totalSubcategories }}</strong>
        </div>

        <div class="card">
            <p>Products</p>
            <strong>{{ $totalProducts }}</strong>
        </div>

        <div class="card">
            <p>Available Units</p>
            <strong>{{ number_format($totalQuantity) }}</strong>
        </div>

        <div class="card">
            <p>Out of Stock</p>
            <strong class="text-danger">{{ $outOfStockCount }}</strong>
        </div>

        @can('view users')
        <div class="card">
            <p>Users</p>
            <strong>{{ $totalUsers }}</strong>
        </div>
        @endcan
    </div>

    @can('view products')

        <h3>Recently Added Products</h3>

        <div class="table-wrap">
        <table>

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
        </div>

        <h3>Out-of-Stock Products</h3>

        <div class="table-wrap">
        <table>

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

                        <td class="text-danger">
                            Out of Stock
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-success">
                            No out-of-stock products.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
        </div>

    @endcan

@endsection
