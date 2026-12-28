@extends('layouts.app')

@section('title', 'Create Employee')

@section('content')

    <h2>Create Employee</h2>

    <p>
        Register an employee and assign an access role.
    </p>

    <form action="{{ route('users.store') }}" method="POST">

        @csrf

        @include('users.form')

        <button type="submit">
            Create Employee
        </button>

        <a href="{{ route('users.index') }}">
            Cancel
        </a>

    </form>

@endsection