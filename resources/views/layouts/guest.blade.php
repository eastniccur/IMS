<!-- Authentication Interface -->
 <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Authentication') - IMS
    </title>
</head>

<body>

    <header>
        <h1>Inventory Management System</h1>
        <p>Account Authentication</p>
    </header>

    <hr>

    <main>

        @if (session('status'))
            <p style="color: green;">
                {{ session('status') }}
            </p>
        @endif

        @if ($errors->any())
            <div style="color: red;" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    <hr>

    <footer>
        <p>
            &copy; {{ date('Y') }}
            Inventory Management System
        </p>
    </footer>

</body>

</html>