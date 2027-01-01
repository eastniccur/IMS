@extends('layouts.guest')

@section('title', 'Confirm Password')

@section('content')

    <h2>Confirm Your Password</h2>

    <p>
        Please confirm your password before continuing.
    </p>

    <form action="{{ url('/user/confirm-password') }}" method="POST">

        @csrf

        <div class="form-group">
            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required
                autofocus
            >
        </div>

        <button type="submit">
            Confirm Password
        </button>

    </form>

@endsection
