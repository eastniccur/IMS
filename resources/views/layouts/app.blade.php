<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Dashboard') - Inventory Management System
    </title>
</head>

<body>

    <header>

        <h1>Inventory Management System</h1>

        @auth

            <p>
                Welcome, {{ auth()->user()->name }}
            </p>

            <nav>

                <a href="{{ route('dashboard.index') }}">
                    Dashboard
                </a>

                |

                <a href="{{ route('categories.index') }}">
                    Categories
                </a>

                |

                <a href="{{ route('subcategories.index') }}">
                    Subcategories
                </a>

                |

                <a href="{{ route('products.index') }}">
                    Products
                </a>

                |
                <a href="{{ route('two-factor.setup') }}">
                    Security Settings
                </a>

                |

                <form
                    action="{{ route('logout') }}"
                    method="POST"
                    style="display: inline;"
                >
                    @csrf

                    <button type="submit">
                        Logout
                    </button>

                </form>

                

            </nav>

        @endauth

    </header>

    <hr>

    <main>

        @if (session('success'))
            <p style="color: green;">
                {{ session('success') }}
            </p>
        @endif

        @if (session('error'))
            <p style="color: red;">
                {{ session('error') }}
            </p>
        @endif

        @yield('content')

    </main>

    <hr>

    <footer>
        <p>
            &copy; {{ date('Y') }}
            Inventory Management System.
            All rights reserved.
        </p>
    </footer>

</body>

</html>