<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TasteTown - Food Ordering App</title>
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-fixed bg-center bg-cover"
      style="background-image: url('{{ asset('images/bg.jpg') }}');">

    <!-- Semi-transparent overlay (keeps text readable) -->
    <div class="bg-white/00 min-h-screen">

        <!-- Navbar -->
        <nav class="bg-white/90 shadow-md border-b backdrop-blur">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <!-- Left Section (Logo + Location) -->
                    <div class="flex items-center space-x-4">
                        <a href="{{ url('/foods') }}" class="flex items-center text-xl sm:text-2xl font-extrabold text-green-600">
                            🍔 <span class="ml-2">Taste<span class="text-yellow-500">Town</span></span>
                        </a>
                        <div id="locationBox" class="cursor-pointer hidden md:block">
                            <span id="locationText" class="text-sm text-gray-600 hover:text-green-600">
                                📍 Enter your location
                            </span>
                        </div>
                    </div>

                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center space-x-6">
                        <a href="{{ url('/foods') }}" class="nav-link">Foods</a>
                        @auth
                            <a href="{{ url('/cart') }}" class="nav-link">Cart</a>
                            <a href="{{ url('/orders') }}" class="nav-link">Orders</a>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="nav-link">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('register') }}" class="nav-link text-yellow-500 font-bold">
                                 Register
                            </a>
                        @endauth
                    </div>

                    <!-- Mobile Hamburger -->
                    <div class="md:hidden">
                        <button id="mobile-menu-btn" class="text-gray-700 text-2xl focus:outline-none">☰</button>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden bg-white/95 border-t shadow-md backdrop-blur">
                <a href="{{ url('/foods') }}" class="block px-4 py-2 text-gray-700 hover:bg-green-100">🍽️ Foods</a>
                @auth
                    <a href="{{ url('/cart') }}" class="block px-4 py-2 text-gray-700 hover:bg-green-100">🛒 Cart</a>
                    <a href="{{ url('/orders') }}" class="block px-4 py-2 text-gray-700 hover:bg-green-100">📦 Orders</a>
                    <button onclick="document.getElementById('logout-form').submit();" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-green-100">🚪 Logout</button>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                @else
                    <a href="{{ route('register') }}" class="block px-4 py-2 text-yellow-500 font-bold hover:bg-yellow-100">✨ Register</a>
                @endauth

                <div id="locationBoxMobile" class="px-4 py-3 border-t cursor-pointer">
                    <span id="locationTextMobile" class="text-sm text-gray-600 hover:text-green-600">📍 Enter your location</span>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="max-w-6xl mx-auto py-8 px-4">
            <div class="bg-white/90 p-6 rounded-xl shadow-lg">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Keep your existing JS scripts -->
    <script>
        // Mobile menu + Location JS remains the same
    </script>

    <style>
        .nav-link {
            @apply text-gray-700 font-medium hover:text-green-600 relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 0%;
            height: 2px;
            background-color: #22c55e;
            transition: width 0.3s ease-in-out;
        }
        .nav-link:hover::after {
            width: 100%;
        }
    </style>
</body>
</html>
