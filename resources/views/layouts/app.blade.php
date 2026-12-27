<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Dashboard') - Inventory Management System
    </title>
</head>

<body>

    <header>
        <h1>Inventory Management System</h1>

        <nav>
            <a href="{{ route('dashboard.index') }}">Dashboard</a>
            |
            <a href="{{ route('categories.index') }}">Categories</a>
            |
            <a href="{{ route('categories.create') }}">Add Category</a>
            |
            <a href="{{ route('subcategories.index') }}">Subcategories</a>
            |
            <a href="{{ route('subcategories.create') }}">Add Subcategory</a>
            |
            <a href="{{ route('products.index') }}">Products</a>
            
        </nav>
    </header>

    <hr>

    <main>
        @yield('content')
        @if (session('success'))

        <p style="color: green;">
        {{ session('success') }}
        </p>
        @endif
    </main>

    <hr>

    <footer>
        <p>
            &copy; {{ date('Y') }} Inventory Management System.
            All rights reserved.
        </p>
    </footer>

</body>

</html>