@extends('layouts.app')

@section('title', 'Category Management')

@section('content')

    <h2>Category Management</h2>

    <p>View and manage all available categories.</p>

    @can('create categories')
    <a href="{{ route('categories.create') }}">
        Add Category
    </a>
    @endcan

    <br><br>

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
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>
                        {{ $category->description ?? 'No description' }}
                    </td>

                    <td>
                        @if ($category->is_active)
                            <span style="color: green;">
                                Active
                            </span>
                        @else
                            <span style="color: red;">
                                Inactive
                            </span>
                        @endif
                    </td>

                    <td>
                        <!-- @can is used to check user eligibility -->
                        @can('view categories')
                        <a href="{{ route('categories.show', $category) }}">
                            View
                        </a>
                        @endcan

                        |
                        @can('edit categories')
                        <a href="{{ route('categories.edit', $category) }}">
                            Edit
                        </a>
                        @endcan

                        |
                        @can('delete categories')
                        <form
                            action="{{ route('categories.destroy', $category) }}"
                            method="POST"
                            style="display: inline;"
                            onsubmit="return confirm('Delete this category?');"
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
                    <td colspan="5">
                        No categories found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection