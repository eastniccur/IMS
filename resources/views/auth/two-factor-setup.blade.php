@extends('layouts.guest')

@section('title', 'Two-Factor Authentication Setup')

@section('content')

    <h2>Account Security</h2>

    <p>
        Signed in as {{ $user->email }}
    </p>

    @if (session('warning'))
        <p style="color: orange;">
            {{ session('warning') }}
        </p>
    @endif

    {{-- Stage 1: Enable 2FA --}}
    @if (!$user->two_factor_secret)

        <h3>Enable Two-Factor Authentication</h3>

        <p>
            Configure an authenticator application
            to secure your account.
        </p>

        <ol>
            <li>Open your authenticator application.</li>
            <li>Click Enable Two-Factor Authentication.</li>
            <li>Scan the generated QR code.</li>
            <li>Enter the verification code.</li>
        </ol>

        <form
            action="{{ route('two-factor.enable') }}"
            method="POST"
        >
            @csrf

            <button type="submit">
                Enable Two-Factor Authentication
            </button>
        </form>

    {{-- Stage 2: Confirm enrollment --}}
    @elseif (!$user->two_factor_confirmed_at)

        <h3>Scan QR Code</h3>

        <p>
            Scan the QR code below using your
            authenticator application.
        </p>

        <div>
            {!! $user->twoFactorQrCodeSvg() !!}
        </div>

        <br>

        <form
            action="{{ route('two-factor.confirm') }}"
            method="POST"
        >
            @csrf

            <div>
                <label for="code">
                    Six-digit verification code
                </label>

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

                @error('code', 'confirmTwoFactorAuthentication')
                    <p style="color: red;">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <br>

            <button type="submit">
                Confirm Authentication
            </button>

        </form>

    {{-- Stage 3: Enrollment completed --}}
    @else

        <h3 style="color: green;">
            Two-Factor Authentication Enabled
        </h3>

        <p>
            Your account has been successfully configured.
        </p>

        <details>
            <summary>View Recovery Codes</summary>

            <p>
                Save these recovery codes in a secure location.
                Each code can be used once.
            </p>

            <ul>
                @foreach ($user->recoveryCodes() as $code)
                    <li>
                        <code>{{ $code }}</code>
                    </li>
                @endforeach
            </ul>
        </details>

        <br>

        <a href="{{ route('dashboard.index') }}">
            Continue to Dashboard
        </a>

    @endif

    <hr>

    <form action="{{ route('logout') }}" method="POST">

        @csrf

        <button type="submit">
            Logout
        </button>

    </form>

@endsection