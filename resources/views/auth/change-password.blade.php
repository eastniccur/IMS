@extends('layouts.app')

@section('title', 'Change Password')

@section('content')

    <h2>Change Password</h2>

    {{-- Fortify sends this status after the password is saved --}}
    @if (session('status') === 'password-updated')
        <p class="alert alert-success">
            Password changed successfully.
        </p>
    @endif

    {{-- Fortify handles this form: see app/Actions/Fortify/UpdateUserPassword.php --}}
    {{-- Its errors are stored under the name "updatePassword" --}}
    <form action="{{ route('user-password.update') }}" method="POST" class="form">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="current_password">Current Password</label>

            <input
                type="password"
                id="current_password"
                name="current_password"
                autocomplete="current-password"
                required
            >

            @error('current_password', 'updatePassword')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">New Password (at least 12 characters)</label>

            <input
                type="password"
                id="password"
                name="password"
                minlength="12"
                autocomplete="new-password"
                required
            >

            @error('password', 'updatePassword')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm New Password</label>

            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                minlength="12"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit">
            Change Password
        </button>

    </form>

@endsection
