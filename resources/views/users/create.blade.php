@extends('layouts.app')

@section('title', 'Create User')

@section('content')

    <h2>Create User</h2>

    <p>
        Register a user and assign an access role.
    </p>

    <form action="{{ route('users.store') }}" method="POST" class="form">

        @csrf

        @include('users.form')

        <button type="submit">
            Create User
        </button>

        <a href="{{ route('users.index') }}" class="button button-secondary">
            Cancel
        </a>

    </form>

@endsection
