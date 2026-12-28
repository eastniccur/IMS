@extends('layouts.guest')

@section('title', 'Confirm Password')

@section('content')

    <h2>Confirm Your Password</h2>

    <p>
        Please confirm your password before continuing.
    </p>

    <form action="{{ url('/user/confirm-password') }}" method="POST">

        @csrf

        <div>
            <label for="password">Password</label>
            <br>

            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required
                autofocus
            >
        </div>

        <br>

        <button type="submit">
            Confirm Password
        </button>

    </form>

@endsection