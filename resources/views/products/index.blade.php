@extends('layouts.app')

@section('title', 'Product Management')

@section('content')

    <h2>Product Management</h2>
    @can('create products')
    <a href="{{ route('products.create') }}">
        Add Product
    </a>
    @endcan

    <br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>SKU</th>
                <th>Product</th>
                <th>Category</th>
                <th>Subcategory</th>
                <th>Buying Price</th>
                <th>Selling Price</th>
                <th>Quantity</th>
                <th>Stock Status</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $product)

                <tr>
                    <td>{{ $product->id }}</td>

                    <td>{{ $product->sku }}</td>

                    <td>{{ $product->name }}</td>

                    <td>
                        {{ $product->subcategory->category->name }}
                    </td>

                    <td>
                        {{ $product->subcategory->name }}
                    </td>

                    <td>
                        KSh {{ number_format($product->buying_price, 2) }}
                    </td>

                    <td>
                        KSh {{ number_format($product->selling_price, 2) }}
                    </td>

                    <td>
                        {{ $product->quantity }}
                    </td>

                    <td>
                        @if ($product->quantity > 0)
                            <strong style="color: green;">
                                In Stock
                            </strong>
                        @else
                            <strong style="color: red;">
                                Out of Stock
                            </strong>
                        @endif
                    </td>
                    
                    <td>
                        @if ($product->is_active)
                            <span style="color: green;">Active</span>
                        @else
                            <span style="color: red;">Inactive</span>
                        @endif
                    </td>

                    <td>
                        @can('view products')
                        <a href="{{ route('products.show', $product) }}">
                            View
                        </a>
                        @endcan

                        |
                        @can('edit products')
                        <a href="{{ route('products.edit', $product) }}">
                            Edit
                        </a>
                        @endcan
                        |

                        @can('delete products')
                        <form
                            action="{{ route('products.destroy', $product) }}"
                            method="POST"
                            style="display: inline;"
                            onsubmit="return confirm('Delete this product?');"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit">
                                Delete
                            </button>
                        </form>
                        @endcan
                        
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="9">
                        No products available.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection