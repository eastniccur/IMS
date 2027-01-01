<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    {{-- The system name comes from APP_NAME in the .env file --}}
    <title>
        @yield('title', 'Dashboard') - {{ config('app.name') }}
    </title>

    {{-- Main stylesheet: public/css/style.css --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header class="header">

        <h1>{{ config('app.name') }}</h1>

        @auth
        <p>
            Welcome, {{ auth()->user()->name }}
            ({{ auth()->user()->getRoleNames()->join(', ') }})
        </p>

        {{-- routeIs() marks the link of the page the user is currently on --}}
        <nav class="nav">
            @can('view dashboard')
                <a href="{{ route('dashboard.index') }}" class="{{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
                    Dashboard
                </a>
            @endcan

            @can('view categories')
                <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    Categories
                </a>
            @endcan

            @can('view subcategories')
                <a href="{{ route('subcategories.index') }}" class="{{ request()->routeIs('subcategories.*') ? 'active' : '' }}">
                    Subcategories
                </a>
            @endcan

            @can('view products')
                <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                    Products
                </a>
            @endcan

            @can('view users')
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                    User Management
                </a>
            @endcan

            {{-- Opens the change password page --}}
            <a href="{{ route('password.change') }}" class="{{ request()->routeIs('password.change') ? 'active' : '' }}">
                Change Password
            </a>

            <a href="{{ route('two-factor.setup') }}">
                Security Settings
            </a>

            <form action="{{ route('logout') }}" method="POST" class="inline-form">
                @csrf
                <button type="submit" class="button-secondary">
                    Logout
                </button>
            </form>
        </nav>
        @endauth

    </header>

    <main class="container">

        {{-- Messages sent by the controllers after an action --}}
        @if (session('success'))
            <p class="alert alert-success">
                {{ session('success') }}
            </p>
        @endif

        @if (session('error'))
            <p class="alert alert-error">
                {{ session('error') }}
            </p>
        @endif

        @yield('content')

    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </footer>

</body>

</html>
