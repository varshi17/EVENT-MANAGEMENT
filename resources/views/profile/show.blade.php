@extends('layouts.app')

@section('content')
@if(session('success'))

<div class="max-w-5xl px-6 py-4 mx-auto mt-6 text-green-800 bg-green-100 border border-green-300 rounded-2xl">

    {{ session('success') }}

</div>

@endif

@if(session('error'))

<div class="max-w-5xl px-6 py-4 mx-auto mt-6 text-red-800 bg-red-100 border border-red-300 rounded-2xl">

    {{ session('error') }}

</div>

@endif
<div class="max-w-5xl px-6 py-12 mx-auto">

    <div class="overflow-hidden bg-white shadow-2xl rounded-3xl">

        <!-- Top -->
        <div class="p-10 text-white bg-gradient-to-r from-indigo-600 to-purple-700">

            <div class="flex items-center gap-6">

                <div class="flex items-center justify-center w-24 h-24 text-4xl font-bold text-indigo-600 bg-white rounded-full">

                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                </div>

                <div>

                    <h1 class="text-4xl font-black">
                        {{ auth()->user()->name }}
                    </h1>

                    <p class="mt-2 text-indigo-100">
                        {{ auth()->user()->email }}
                    </p>

                    <span class="inline-block px-4 py-1 mt-4 text-sm bg-white/20 rounded-xl">

                        {{ auth()->user()->role }}

                    </span>

                </div>

            </div>

        </div>

        <!-- Content -->
        <div class="grid gap-10 p-10 md:grid-cols-2">

            <!-- Update Profile -->
            <div>

                <h2 class="mb-6 text-2xl font-bold">
                    Update Profile
                </h2>

                <form action="{{ route('profile.update') }}"
      method="POST"
      class="space-y-5">

    @csrf

    <div>

        <label class="block mb-2 font-semibold">
            Username
        </label>

        <input type="text"
               name="name"
               value="{{ auth()->user()->name }}"
               class="w-full p-4 border rounded-2xl">

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            Email
        </label>

        <input type="email"
               name="email"
               value="{{ auth()->user()->email }}"
               class="w-full p-4 border rounded-2xl">

    </div>

    <button class="px-6 py-3 text-white bg-indigo-600 rounded-2xl">

        Save Changes

    </button>

</form>

            </div>

            <!-- Change Password -->
            <div>

                <h2 class="mb-6 text-2xl font-bold">
                    Security
                </h2>

                <form action="{{ route('password.update') }}"
      method="POST"
      class="space-y-5">

    @csrf

    <div>

        <label class="block mb-2 font-semibold">
            Current Password
        </label>

        <input type="password"
               name="current_password"
               class="w-full p-4 border rounded-2xl">

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            New Password
        </label>

        <input type="password"
               name="new_password"
               class="w-full p-4 border rounded-2xl">

    </div>

    <div>

        <label class="block mb-2 font-semibold">
            Confirm Password
        </label>

        <input type="password"
               name="new_password_confirmation"
               class="w-full p-4 border rounded-2xl">

    </div>

    <button class="px-6 py-3 text-white bg-purple-600 rounded-2xl">

        Update Password

    </button>

</form>

            </div>

        </div>

    </div>

</div>

@endsection
