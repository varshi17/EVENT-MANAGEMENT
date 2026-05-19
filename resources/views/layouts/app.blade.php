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
    <nav class="bg-white shadow">


        <div class="px-6 mx-auto max-w-7xl">

            <div class="flex items-center justify-between h-20">

                <!-- Logo -->
                <a href="/" class="text-3xl font-bold text-indigo-600">

                    EventHub

                </a>

                <!-- Menu -->
                <div class="flex items-center gap-6">

                    <a href="/" class="font-semibold text-gray-700">

                        Home

                    </a>
                    @auth

                        @if(auth()->user()->role == 'user')

                            <a href="{{ route('my.bookings') }}" class="font-semibold text-gray-700">

                                My Bookings

                            </a>

                        @endif

                    @endauth
                    <a href="/user/dashboard" class="font-semibold text-gray-700">

                        Events

                    </a>

                    <a href="{{ route('search.events') }}" class="font-semibold text-gray-700">

                        Search

                    </a>


                    @auth

                        <!-- USER DROPDOWN -->
<div class="relative">

    <button onclick="toggleProfileMenu()"
            class="flex items-center gap-3 px-4 py-2 transition-all bg-white border shadow rounded-2xl hover:shadow-lg">

        <!-- Avatar -->
        <div class="flex items-center justify-center w-10 h-10 font-bold text-white rounded-full bg-gradient-to-r from-indigo-600 to-purple-600">

            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

        </div>

        <div class="text-left">

            <h3 class="text-sm font-bold text-gray-800">
                {{ auth()->user()->name }}
            </h3>

            <p class="text-xs text-gray-500 capitalize">
                {{ auth()->user()->role }}
            </p>

        </div>

        <svg class="w-4 h-4 text-gray-500"
             fill="none"
             stroke="currentColor"
             viewBox="0 0 24 24">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 9l-7 7-7-7">
            </path>

        </svg>

    </button>

    <!-- DROPDOWN -->
    <div id="profileMenu"
         class="absolute right-0 z-50 hidden mt-4 overflow-hidden bg-white border shadow-2xl w-72 rounded-3xl">

        <!-- Top -->
        <div class="p-6 text-white bg-gradient-to-r from-indigo-600 to-purple-600">

            <div class="flex items-center gap-4">

                <div class="flex items-center justify-center w-16 h-16 text-2xl font-bold text-indigo-600 bg-white rounded-full">

                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                </div>

                <div>

                    <h2 class="text-xl font-bold">
                        {{ auth()->user()->name }}
                    </h2>

                    <p class="text-sm text-indigo-100">
                        {{ auth()->user()->email }}
                    </p>

                </div>

            </div>

        </div>

        <!-- Menu Items -->
        <div class="p-3">

            <a href="{{ route('profile.show') }}"
               class="flex items-center gap-3 px-4 py-3 transition rounded-2xl hover:bg-gray-100">

                👤 Profile Settings

            </a>

            <a href="{{ route('my.bookings') }}"
               class="flex items-center gap-3 px-4 py-3 transition rounded-2xl hover:bg-gray-100">

                🎟️ My Bookings

            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 transition rounded-2xl hover:bg-gray-100">

                🔒 Change Password

            </a>

            <button onclick="toggleDarkMode()"
                    class="flex items-center w-full gap-3 px-4 py-3 transition rounded-2xl hover:bg-gray-100">

                🌙 Dark Mode

            </button>

            @if(auth()->user()->role == 'organizer')

            <a href="{{ route('organizer.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 transition rounded-2xl hover:bg-gray-100">

                📊 Organizer Dashboard

            </a>

            @endif

            <form method="POST"
                  action="{{ route('logout') }}">

                @csrf

                <button class="flex items-center w-full gap-3 px-4 py-3 mt-2 text-red-500 transition rounded-2xl hover:bg-red-50">

                    🚪 Logout

                </button>

            </form>

        </div>

    </div>

</div>

                        <form method="POST" action="{{ route('logout') }}">

    @csrf

    <button class="px-5 py-2 text-white bg-red-500 rounded-xl">

        Logout

    </button>

</form>

<!-- <button
    type="button"
    onclick="toggleDarkMode()"
    class="px-4 py-2 text-sm text-white bg-gray-900 rounded-xl">

    🌙 Mode

</button> -->

                    @else

                        <a href="{{ route('login') }}" class="font-semibold text-gray-700">

                            Login

                        </a>

                        <a href="{{ route('register') }}" class="px-5 py-2 text-white bg-indigo-600 rounded-xl">

                            Register

                        </a>

                    @endauth
                    @auth

                        @if(auth()->user()->role == 'organizer')

                            <a href="{{ route('organizer.dashboard') }}" class="font-semibold text-indigo-600">

                                Organizer Dashboard

                            </a>

                        @endif

                    @endauth

                </div>

            </div>

        </div>

    </nav>

    <!-- CONTENT -->
    <main>

        @yield('content')

    </main>


<script>

function toggleProfileMenu()
{
    document
        .getElementById('profileMenu')
        .classList.toggle('hidden');
}

window.onclick = function(event)
{
    if(!event.target.closest('#profileMenu') &&
       !event.target.closest('button'))
    {
        const menu =
            document.getElementById('profileMenu');

        if(menu)
        {
            menu.classList.add('hidden');
        }
    }
}

function toggleDarkMode()
{
    document.documentElement.classList.toggle('dark');

    if(document.documentElement.classList.contains('dark'))
    {
        localStorage.setItem('theme', 'dark');
    }
    else
    {
        localStorage.setItem('theme', 'light');
    }
}

if(localStorage.getItem('theme') === 'dark')
{
    document.documentElement.classList.add('dark');
}

</script>
</body>

</html>
