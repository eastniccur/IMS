@extends('layouts.guest')

@section('title', 'Two-Factor Authentication')

@section('content')

    <h2>Two-Factor Authentication</h2>

    <p>
        Enter the six-digit code from your authenticator application.
    </p>

    <form action="{{ route('two-factor.login.store') }}" method="POST">

        @csrf

        <div>
            <label for="code">Authentication Code</label>
            <br>

            <input
                type="text"
                id="code"
                name="code"
                inputmode="numeric"
                autocomplete="one-time-code"
                pattern="[0-9]{6}"
                maxlength="6"
                required
                autofocus
            >
        </div>

        <br>

        <button type="submit">
            Verify Code
        </button>

    </form>

    <hr>

    <h3>Use a Recovery Code</h3>

    <p>
        If you cannot access your authenticator application,
        enter one of your saved recovery codes.
    </p>

    <form action="{{ route('two-factor.login.store') }}" method="POST">

        @csrf

        <div>
            <label for="recovery_code">Recovery Code</label>
            <br>

            <input
                type="text"
                id="recovery_code"
                name="recovery_code"
                autocomplete="off"
                required
            >
        </div>

        <br>

        <button type="submit">
            Verify Recovery Code
        </button>

    </form>

@endsection