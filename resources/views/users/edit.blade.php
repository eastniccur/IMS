@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

    <h2>Edit User</h2>

    <p>
        Update user information and access privileges.
    </p>

    <form
        action="{{ route('users.update', $user) }}"
        method="POST"
        class="form"
    >

        @csrf
        @method('PUT')

        @include('users.form')

        <button type="submit">
            Update User
        </button>

        <a href="{{ route('users.index') }}" class="button button-secondary">
            Cancel
        </a>

    </form>

@endsection
