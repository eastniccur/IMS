@extends('layouts.app')

@section('title', 'User Management')

@section('content')

    <h2>User Management</h2>

    @can('create users')
        @can('manage roles')

            <a href="{{ route('users.create') }}">
                Add Employee
            </a>

        @endcan
    @endcan

    <br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Employee Name</th>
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
                        @if ($user->two_factor_confirmed_at)

                            <span style="color: green;">
                                Enabled
                            </span>

                        @else

                            <span style="color: orange;">
                                Pending
                            </span>

                        @endif
                    </td>

                    <td>
                        {{ $user->created_at?->format('d M Y') }}
                    </td>

                    <td>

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
                        No employees available.
                    </td>
                </tr>

            @endforelse

        </tbody>
    </table>

@endsection