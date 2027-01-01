@extends('layouts.app')

@section('title', 'Subcategory Management')

@section('content')

    <h2>Subcategory Management</h2>

    @can('create subcategories')
    <a href="{{ route('subcategories.create') }}" class="button">
        Add Subcategory
    </a>
    @endcan

    <div class="table-wrap">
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
                            <span class="text-success">
                                Active
                            </span>
                        @else
                            <span class="text-danger">
                                Inactive
                            </span>
                        @endif
                    </td>

                    <td class="actions">
                        @can('view subcategories')
                        <a href="{{ route('subcategories.show', $subcategory) }}">
                            View
                        </a>
                        @endcan

                        @can('edit subcategories')
                        <a href="{{ route('subcategories.edit', $subcategory) }}">
                            Edit
                        </a>
                        @endcan

                        @can('delete subcategories')
                        <form
                            action="{{ route('subcategories.destroy', $subcategory) }}"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Delete this subcategory?');"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="button-danger">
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
    </div>

@endsection
