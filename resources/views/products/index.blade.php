@extends('layouts.app')

@section('title', 'Product Management')

@section('content')

    <h2>Product Management</h2>

    <a href="{{ route('products.create') }}">
        Add Product
    </a>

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
                        @if ($product->is_active)
                            <span style="color: green;">Active</span>
                        @else
                            <span style="color: red;">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('products.show', $product) }}">
                            View
                        </a>

                        |

                        <a href="{{ route('products.edit', $product) }}">
                            Edit
                        </a>

                        |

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