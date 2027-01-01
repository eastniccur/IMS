@extends('layouts.app')

@section('title', 'Category Details')

@section('content')

    <h2>Category Details</h2>

    <div class="table-wrap">
    <table>
        <tbody>

            <tr>
                <th>Category ID</th>
                <td>{{ $category->id }}</td>
            </tr>

            <tr>
                <th>Category Name</th>
                <td>{{ $category->name }}</td>
            </tr>

            <tr>
                <th>Description</th>
                <td>
                    {{ $category->description ?? 'No description' }}
                </td>
            </tr>

            <tr>
                <th>Status</th>
                <td>
                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                </td>
            </tr>

            <tr>
                <th>Created At</th>
                <td>{{ $category->created_at }}</td>
            </tr>

            <tr>
                <th>Updated At</th>
                <td>{{ $category->updated_at }}</td>
            </tr>

        </tbody>
    </table>
    </div>

    @can('edit categories')
    <a href="{{ route('categories.edit', $category) }}" class="button">
        Edit Category
    </a>
    @endcan

    <a href="{{ route('categories.index') }}" class="button button-secondary">
        Back to Categories
    </a>

@endsection
