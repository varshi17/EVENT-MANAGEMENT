<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>EventHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="transition-all duration-300 bg-white dark:bg-gray-950">
    <!-- NAVBAR -->
    <nav class="bg-white shadow-lg dark:bg-gray-900">
        <div class="px-6 mx-auto max-w-7xl">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <a href="/" class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">
                    EventHub
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex md:items-center md:gap-6">
                    @auth
                        <!-- ADMIN -->
                        @if(auth()->user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                                class="px-4 py-2 font-bold text-red-600 transition rounded-xl hover:bg-red-50 dark:hover:bg-red-900/20">
                                👑 Admin Dashboard
                            </a>
                        @endif

                        <!-- ORGANIZER -->
                        @if(auth()->user()->role == 'organizer')
                            <a href="/"
                                class="font-semibold text-gray-700 transition hover:text-indigo-600 dark:text-gray-300 dark:hover:text-indigo-400">
                                Home
                            </a>
                            <a href="{{ route('organizer.dashboard') }}"
                                class="font-semibold text-indigo-600 transition hover:text-indigo-700 dark:text-indigo-400">
                                Organizer Dashboard
                            </a>
                            <span
                                class="px-3 py-1 text-sm font-semibold text-purple-600 bg-purple-100 rounded-full dark:bg-purple-900/30 dark:text-purple-400">
                                {{ auth()->user()->name }}
                            </span>
                        @endif

                        <!-- NORMAL USER -->
                        @if(auth()->user()->role == 'user')
                            <a href="/"
                                class="font-semibold text-gray-700 transition hover:text-indigo-600 dark:text-gray-300 dark:hover:text-indigo-400">
                                Home
                            </a>
                            <a href="{{ route('my.bookings') }}"
                                class="font-semibold text-gray-700 transition hover:text-indigo-600 dark:text-gray-300 dark:hover:text-indigo-400">
                                My Bookings
                            </a>
                            <a href="/user/dashboard"
                                class="font-semibold text-gray-700 transition hover:text-indigo-600 dark:text-gray-300 dark:hover:text-indigo-400">
                                Events
                            </a>
                            <a href="{{ route('search.events') }}"
                                class="font-semibold text-gray-700 transition hover:text-indigo-600 dark:text-gray-300 dark:hover:text-indigo-400">
                                Search
                            </a>
                            <span class="font-semibold text-indigo-600 dark:text-indigo-400">
                                {{ auth()->user()->name }}
                            </span>
                        @endif

                        <!-- USER DROPDOWN (for all authenticated users) -->
                        <div class="relative">
                            <button onclick="toggleProfileMenu()"
                                class="flex items-center gap-3 px-4 py-2 transition-all bg-white border shadow rounded-2xl hover:shadow-lg dark:bg-gray-800 dark:border-gray-700">
                                <div
                                    class="flex items-center justify-center w-10 h-10 font-bold text-white rounded-full bg-gradient-to-r from-indigo-600 to-purple-600">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <div class="hidden text-left lg:block">
                                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                                        {{ auth()->user()->name }}
                                    </h3>
                                    <p class="text-xs text-gray-500 capitalize dark:text-gray-400">
                                        {{ auth()->user()->role }}
                                    </p>
                                </div>
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <!-- DROPDOWN MENU -->
                            <div id="profileMenu"
                                class="absolute right-0 z-50 hidden mt-4 overflow-hidden bg-white border shadow-2xl w-72 rounded-3xl dark:bg-gray-800 dark:border-gray-700">
                                <div class="p-6 text-white bg-gradient-to-r from-indigo-600 to-purple-600">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="flex items-center justify-center w-16 h-16 text-2xl font-bold text-indigo-600 bg-white rounded-full">
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <h2 class="text-xl font-bold">{{ auth()->user()->name }}</h2>
                                            <p class="text-sm text-indigo-100">{{ auth()->user()->email }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-3">
                                    <a href="{{ route('profile.show') }}"
                                        class="flex items-center gap-3 px-4 py-3 transition rounded-2xl hover:bg-gray-100 dark:hover:bg-gray-700">
                                        👤 Profile Settings
                                    </a>
                                    <a href="{{ route('my.bookings') }}"
                                        class="flex items-center gap-3 px-4 py-3 transition rounded-2xl hover:bg-gray-100 dark:hover:bg-gray-700">
                                        🎟️ My Bookings
                                    </a>
                                    <a href="#"
                                        class="flex items-center gap-3 px-4 py-3 transition rounded-2xl hover:bg-gray-100 dark:hover:bg-gray-700">
                                        🔒 Change Password
                                    </a>
                                    <button onclick="toggleDarkMode()"
                                        class="flex items-center w-full gap-3 px-4 py-3 transition rounded-2xl hover:bg-gray-100 dark:hover:bg-gray-700">
                                        🌙 Dark Mode
                                    </button>

                                    @if(auth()->user()->role == 'organizer')
                                        <a href="{{ route('organizer.dashboard') }}"
                                            class="flex items-center gap-3 px-4 py-3 transition rounded-2xl hover:bg-gray-100 dark:hover:bg-gray-700">
                                            📊 Organizer Dashboard
                                        </a>
                                    @endif

                                    @if(auth()->user()->role == 'admin')
                                        <a href="{{ route('admin.dashboard') }}"
                                            class="flex items-center gap-3 px-4 py-3 transition rounded-2xl hover:bg-gray-100 dark:hover:bg-gray-700">
                                            👑 Admin Dashboard
                                        </a>
                                        <a href="/user/dashboard"
                                            class="flex items-center gap-3 px-4 py-3 transition rounded-2xl hover:bg-gray-100 dark:hover:bg-gray-700">
                                            🎉 All Events
                                        </a>
                                    @endif

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button
                                            class="flex items-center w-full gap-3 px-4 py-3 mt-2 text-red-500 transition rounded-2xl hover:bg-red-50 dark:hover:bg-red-900/20">
                                            🚪 Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @else
                        <!-- GUEST MENU -->
                        <a href="/" class="font-semibold text-gray-700 transition hover:text-indigo-600 dark:text-gray-300">
                            Home
                        </a>
                        <a href="{{ route('login') }}"
                            class="font-semibold text-gray-700 transition hover:text-indigo-600 dark:text-gray-300">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                            class="px-5 py-2 text-white transition bg-indigo-600 rounded-xl hover:bg-indigo-700">
                            Register
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <button onclick="toggleMobileMenu()" class="md:hidden">
                    <svg class="w-6 h-6 text-gray-700 dark:text-white" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden pb-4 md:hidden">
                <div class="flex flex-col space-y-3">
                    @auth
                        @if(auth()->user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="font-bold text-red-600">👑 Admin Dashboard</a>
                            <a href="/user/dashboard" class="font-semibold text-indigo-600">All Events</a>
                        @endif
                        @if(auth()->user()->role == 'organizer')
                            <a href="/" class="font-semibold text-gray-700 dark:text-gray-300">Home</a>
                            <a href="{{ route('organizer.dashboard') }}" class="font-semibold text-indigo-600">Organizer Dashboard</a>
                        @endif
                        @if(auth()->user()->role == 'user')
                            <a href="/" class="font-semibold text-gray-700 dark:text-gray-300">Home</a>
                            <a href="{{ route('my.bookings') }}" class="font-semibold text-gray-700 dark:text-gray-300">My Bookings</a>
                            <a href="/user/dashboard" class="font-semibold text-gray-700 dark:text-gray-300">Events</a>
                            <a href="{{ route('search.events') }}" class="font-semibold text-gray-700 dark:text-gray-300">Search</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full px-5 py-2 text-white bg-red-500 rounded-xl">Logout</button>
                        </form>
                    @else
                        <a href="/" class="font-semibold text-gray-700 dark:text-gray-300">Home</a>
                        <a href="{{ route('login') }}" class="font-semibold text-gray-700 dark:text-gray-300">Login</a>
                        <a href="{{ route('register') }}" class="px-5 py-2 text-center text-white bg-indigo-600 rounded-xl">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main>
        @yield('content')
    </main>

    <script>
        function toggleProfileMenu() {
            document.getElementById('profileMenu').classList.toggle('hidden');
        }

        function toggleMobileMenu() {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        }

        window.onclick = function (event) {
            if (!event.target.closest('#profileMenu') && !event.target.closest('button')) {
                const menu = document.getElementById('profileMenu');
                if (menu) {
                    menu.classList.add('hidden');
                }
            }
        }

        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
            if (document.documentElement.classList.contains('dark')) {
                localStorage.setItem('theme', 'dark');
            } else {
                localStorage.setItem('theme', 'light');
            }
        }

        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
</body>
</html>
