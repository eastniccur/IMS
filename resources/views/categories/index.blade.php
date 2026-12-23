@extends('layouts.app')

@section('title', 'Category Management')

@section('content')

    <h2>Category Management</h2>

    <p>View and manage all available categories.</p>

    <a href="{{ route('categories.create') }}">
        Add Category
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category['id'] }}</td>

                    <td>{{ $category['name'] }}</td>

                    <td>{{ $category['description'] }}</td>

                    <td>
                        @if ($category['is_active'])
                            Active
                        @else
                            Inactive
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('categories.show', ['id' => $category['id']]) }}">
                            View
                        </a>

                        <a href="{{ route('categories.edit', ['id' => $category['id']]) }}">
                            Edit
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        No categories found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection