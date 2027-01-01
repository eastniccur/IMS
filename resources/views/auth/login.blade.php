@extends('layouts.guest')

@section('title', 'Login')

@section('content')

    <h2>Sign In</h2>

    <p>Enter your account credentials to continue.</p>

    <form action="{{ route('login.store') }}" method="POST">

        @csrf

        <div class="form-group">
            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email"
                autocomplete="username"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                autocomplete="current-password"
                required
            >
        </div>

        <button type="submit">
            Sign In
        </button>

    </form>

@endsection
