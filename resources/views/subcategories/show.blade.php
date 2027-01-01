@extends('layouts.app')

@section('title', 'Subcategory Details')

@section('content')

    <h2>Subcategory Details</h2>

    <div class="table-wrap">
    <table>
        <tbody>

            <tr>
                <th>ID</th>
                <td>{{ $subcategory->id }}</td>
            </tr>

            <tr>
                <th>Name</th>
                <td>{{ $subcategory->name }}</td>
            </tr>

            <tr>
                <th>Parent Category</th>
                <td>{{ $subcategory->category->name }}</td>
            </tr>

            <tr>
                <th>Description</th>
                <td>
                    {{ $subcategory->description ?? 'No description' }}
                </td>
            </tr>

            <tr>
                <th>Status</th>
                <td>
                    {{ $subcategory->is_active ? 'Active' : 'Inactive' }}
                </td>
            </tr>

            <tr>
                <th>Created At</th>
                <td>{{ $subcategory->created_at }}</td>
            </tr>

            <tr>
                <th>Updated At</th>
                <td>{{ $subcategory->updated_at }}</td>
            </tr>

        </tbody>
    </table>
    </div>

    @can('edit subcategories')
    <a href="{{ route('subcategories.edit', $subcategory) }}" class="button">
        Edit Subcategory
    </a>
    @endcan

    <a href="{{ route('subcategories.index') }}" class="button button-secondary">
        Back to Subcategories
    </a>

@endsection
