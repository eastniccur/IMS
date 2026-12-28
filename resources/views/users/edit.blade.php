@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')

    <h2>Edit Employee</h2>

    <p>
        Update employee information and access privileges.
    </p>

    <form
        action="{{ route('users.update', $user) }}"
        method="POST"
    >

        @csrf
        @method('PUT')

        @include('users.form')

        <button type="submit">
            Update Employee
        </button>

        <a href="{{ route('users.index') }}">
            Cancel
        </a>

    </form>

@endsection