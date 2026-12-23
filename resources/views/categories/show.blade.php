@extends('layouts.app')

@section('title', 'Category Details')

@section('content')

    <h2>Category Details</h2>

    <table>
        <tbody>
            <tr>
                <th>Category ID</th>
                <td>{{ $category['id'] }}</td>
            </tr>

            <tr>
                <th>Category Name</th>
                <td>{{ $category['name'] }}</td>
            </tr>

            <tr>
                <th>Description</th>
                <td>{{ $category['description'] }}</td>
            </tr>

            <tr>
                <th>Status</th>
                <td>
                    @if ($category['is_active'])
                        Active
                    @else
                        Inactive
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <br>

    <a href="{{ route('categories.edit', ['id' => $category['id']]) }}">
        Edit Category
    </a>

    |

    <a href="{{ route('categories.index') }}">
        Back to Categories
    </a>

@endsection