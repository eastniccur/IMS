@extends('layouts.app')

@section('title', 'Subcategory Management')

@section('content')

    <h2>Subcategory Management</h2>

    @can('create subcategories')
    <a href="{{ route('subcategories.create') }}">
        Add Subcategory
    </a>
    @endcan

    <br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Subcategory Name</th>
                <th>Parent Category</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($subcategories as $subcategory)

                <tr>
                    <td>{{ $subcategory->id }}</td>

                    <td>{{ $subcategory->name }}</td>

                    <td>{{ $subcategory->category->name }}</td>

                    <td>
                        {{ $subcategory->description ?? 'No description' }}
                    </td>

                    <td>
                        @if ($subcategory->is_active)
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
                        @can('view  subcategories')
                        <a href="{{ route('subcategories.show', $subcategory) }}">
                            View
                        </a>
                        @endcan

                        |
                        @can('edit subcategories')
                        <a href="{{ route('subcategories.edit', $subcategory) }}">
                            Edit
                        </a>
                        @endcan

                        |
                        @can('delete subcategories')
                        <form
                            action="{{ route('subcategories.destroy', $subcategory) }}"
                            method="POST"
                            style="display: inline;"
                            onsubmit="return confirm('Delete this subcategory?');"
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
                    <td colspan="6">
                        No subcategories found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection