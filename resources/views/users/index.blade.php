@extends('layouts.app')

@section('title', 'User Management')

@section('content')

    <h2>User Management</h2>

    @can('create users')
        @can('manage roles')

            <a href="{{ route('users.create') }}" class="button">
                Add User
            </a>

        @endcan
    @endcan

    <div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Account Status</th>
                <th>2FA Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($users as $user)

                <tr>

                    <td>{{ $user->id }}</td>

                    <td>{{ $user->name }}</td>

                    <td>{{ $user->email }}</td>

                    <td>
                        {{ $user->getRoleNames()->join(', ') ?: 'Unassigned' }}
                    </td>

                    <td>
                        @if ($user->is_active)

                            <span class="text-success">
                                Active
                            </span>

                        @else

                            <span class="text-danger">
                                Inactive
                            </span>

                        @endif
                    </td>

                    <td>
                        @if ($user->two_factor_confirmed_at)

                            <span class="text-success">
                                Enabled
                            </span>

                        @else

                            <span class="text-warning">
                                Pending
                            </span>

                        @endif
                    </td>

                    <td>
                        {{ $user->created_at?->format('d M Y') }}
                    </td>

                    <td class="actions">

                        @if (auth()->id() === $user->id)

                            Current Account

                        @else

                            @can('edit users')
                                @can('manage roles')

                                    <a href="{{ route('users.edit', $user) }}">
                                        Edit
                                    </a>

                                @endcan
                            @endcan

                        @endif

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="8">
                        No users available.
                    </td>
                </tr>

            @endforelse

        </tbody>
    </table>
    </div>

@endsection
