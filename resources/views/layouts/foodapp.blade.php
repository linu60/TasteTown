<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TasteTown - Food Ordering App</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen bg-fixed bg-center bg-cover"
      style="background-image: url('{{ asset('images/bg.jpg') }}');">

    <div class="bg-white/00 min-h-screen">

        <!-- Navbar -->
        <nav class="bg-white/90 shadow-md border-b backdrop-blur">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">

                    <!-- Left Section -->
                    <div class="flex items-center space-x-4">
                        <a href="{{ url('/foods') }}" class="flex items-center text-xl sm:text-2xl font-extrabold text-green-600">
                            <i data-lucide="utensils-crossed" class="w-6 h-6 mr-2 text-green-600"></i>
                            Taste<span class="text-yellow-500">Town</span>
                        </a>
                        <div id="locationBox" class="cursor-pointer hidden md:block">
                            <span id="locationText" class="text-sm text-gray-600 hover:text-green-600">
                                📍 Enter your location
                            </span>
                        </div>
                    </div>

                    <!-- Desktop Menu -->
                     <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center space-x-6">
    @if (!request()->is('foods'))
        <a href="{{ url('/foods') }}" class="nav-link">
            <i data-lucide="home" class="w-6 h-6"></i>
        </a>
    @endif

    @auth
        <a href="{{ url('/cart') }}" class="nav-link">
            <i data-lucide="shopping-cart" class="w-6 h-6"></i>
        </a>
        <a href="{{ url('/orders') }}" class="nav-link">
            <i data-lucide="package" class="w-6 h-6"></i>
        </a>
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="nav-link">
                <i data-lucide="log-out" class="w-6 h-6"></i>
            </button>
        </form>
    @else
        <a href="{{ route('register') }}" class="nav-link text-yellow-500 font-bold flex items-center">
            <i data-lucide="user-plus" class="w-5 h-5 mr-1"></i> Register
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
    @if (!request()->is('foods'))
        <a href="{{ url('/foods') }}" class="block px-4 py-2 hover:bg-green-100 flex items-center">
            <i data-lucide="home" class="w-5 h-5 mr-2"></i> Home
        </a>
    @endif

    @auth
        <a href="{{ url('/cart') }}" class="block px-4 py-2 hover:bg-green-100 flex items-center">
            <i data-lucide="shopping-cart" class="w-5 h-5 mr-2"></i> Cart
        </a>
        <a href="{{ url('/orders') }}" class="block px-4 py-2 hover:bg-green-100 flex items-center">
            <i data-lucide="package" class="w-5 h-5 mr-2"></i> Orders
        </a>
        <button onclick="document.getElementById('logout-form').submit();"
                class="w-full text-left px-4 py-2 hover:bg-green-100 flex items-center">
            <i data-lucide="log-out" class="w-5 h-5 mr-2"></i> Logout
        </button>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
    @else
        <a href="{{ route('register') }}" class="block px-4 py-2 text-yellow-500 font-bold hover:bg-yellow-100 flex items-center">
            <i data-lucide="user-plus" class="w-5 h-5 mr-2"></i> Register
        </a>
    @endauth
</div>



        <!-- Main Content -->
        <div class="max-w-6xl mx-auto py-8 px-4">
            <div class="bg-white/90 p-6 rounded-xl shadow-lg">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Init Lucide + Location Script -->
    <script>
        lucide.createIcons(); // initialize icons

        document.addEventListener("DOMContentLoaded", function () {
            const btn = document.getElementById("mobile-menu-btn");
            const menu = document.getElementById("mobile-menu");
            btn.addEventListener("click", () => menu.classList.toggle("hidden"));

            function fetchLocation(outputEl) {
                if (navigator.geolocation) {
                    outputEl.innerText = "📍 Locating...";
                    navigator.geolocation.getCurrentPosition(success, error);
                } else {
                    outputEl.innerText = "❌ Not supported";
                }

                function success(position) {
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;
                    fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`)
                        .then(res => res.json())
                        .then(data => {
                            if (data && data.address) {
                                outputEl.innerText = "📍 " + (data.address.city || data.address.town || data.address.village || "My Location");
                            } else {
                                outputEl.innerText = "📍 Location found";
                            }
                        })
                        .catch(() => outputEl.innerText = "⚠ Error fetching");
                }
                function error() {
                    outputEl.innerText = "⚠ Permission denied";
                }
            }

            const locDesktop = document.getElementById("locationBox");
            const locTextDesktop = document.getElementById("locationText");
            if (locDesktop) locDesktop.addEventListener("click", () => fetchLocation(locTextDesktop));

            const locMobile = document.getElementById("locationBoxMobile");
            const locTextMobile = document.getElementById("locationTextMobile");
            if (locMobile) locMobile.addEventListener("click", () => fetchLocation(locTextMobile));
        });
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
