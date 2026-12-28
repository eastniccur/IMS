@extends('layouts.guest')

@section('title', 'Login')

@section('content')

    <h2>Sign In</h2>

    <p>Enter your account credentials to continue.</p>

    <form action="{{ route('login.store') }}" method="POST">

        @csrf

        <div>
            <label for="email">Email Address</label>
            <br>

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

        <br>

        <div>
            <label for="password">Password</label>
            <br>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                autocomplete="current-password"
                required
            >
        </div>

        <br>

        <button type="submit">
            Sign In
        </button>

    </form>

@endsection