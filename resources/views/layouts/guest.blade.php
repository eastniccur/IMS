{{-- Layout for login, 2FA and password confirmation pages --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Authentication') - {{ config('app.name') }}
    </title>

    {{-- Main stylesheet: public/css/style.css --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header class="header">
        <h1>{{ config('app.name') }}</h1>
        <p>Account Authentication</p>
    </header>

    <main class="container container-small">

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    <footer class="footer">
        <p>
            &copy; {{ date('Y') }}
            {{ config('app.name') }}
        </p>
    </footer>

</body>

</html>
