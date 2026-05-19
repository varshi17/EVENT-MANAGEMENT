@extends('layouts.app')

@section('content')
<div class="min-h-screen p-8 bg-gray-100 dark:bg-gray-950">
    <!-- HEADER -->
    <div class="flex items-center justify-between mb-10">
        <div>
            <h1 class="text-5xl font-black text-gray-900 dark:text-white">
                Admin Dashboard
            </h1>
            <p class="mt-3 text-lg text-gray-600 dark:text-gray-400">
                Manage EventHub platform activities, users, and organizer requests.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>
            <span class="font-semibold text-green-600 dark:text-green-400">
                System Active
            </span>
        </div>
    </div>

    <!-- STATS CARDS -->
    <div class="grid gap-6 mb-12 md:grid-cols-2 lg:grid-cols-5">
        <div class="p-6 transition-all duration-200 bg-white shadow-lg rounded-3xl hover:shadow-xl dark:bg-gray-900">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Users</h2>
                <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <p class="mt-4 text-4xl font-black text-indigo-600 dark:text-indigo-400">{{ $totalUsers }}</p>
        </div>

        <div class="p-6 transition-all duration-200 bg-white shadow-lg rounded-3xl hover:shadow-xl dark:bg-gray-900">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-medium text-gray-500 dark:text-gray-400">Organizers</h2>
                <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <p class="mt-4 text-4xl font-black text-purple-600 dark:text-purple-400">{{ $totalOrganizers }}</p>
        </div>

        <div class="p-6 transition-all duration-200 bg-white shadow-lg rounded-3xl hover:shadow-xl dark:bg-gray-900">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Events</h2>
                <svg class="w-6 h-6 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <p class="mt-4 text-4xl font-black text-pink-600 dark:text-pink-400">{{ $totalEvents }}</p>
        </div>

        <div class="p-6 transition-all duration-200 bg-white shadow-lg rounded-3xl hover:shadow-xl dark:bg-gray-900">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Bookings</h2>
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 4v12l-4-2-4 2V4M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <p class="mt-4 text-4xl font-black text-green-600 dark:text-green-400">{{ $totalBookings }}</p>
        </div>

        <div class="p-6 transition-all duration-200 bg-white shadow-lg rounded-3xl hover:shadow-xl dark:bg-gray-900">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Revenue</h2>
                <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <p class="mt-4 text-4xl font-black text-orange-600 dark:text-orange-400">₹{{ number_format($totalRevenue, 2) }}</p>
        </div>
    </div>

    <!-- ORGANIZER REQUESTS SECTION -->
    <div class="p-8 mb-10 bg-white shadow-lg rounded-3xl dark:bg-gray-900">
        <div class="flex flex-col justify-between mb-8 sm:flex-row sm:items-center">
            <h2 class="text-3xl font-bold dark:text-white">Organizer Verification Requests</h2>
            <span class="inline-flex px-4 py-2 text-sm font-bold text-white bg-indigo-600 rounded-full">
                {{ $organizerRequests->count() }} Pending
            </span>
        </div>

        @if($organizerRequests->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-100 dark:bg-gray-800">
                        <tr>
                            <th class="px-6 py-4 text-sm font-semibold text-left text-gray-600 dark:text-gray-300">Full Name</th>
                            <th class="px-6 py-4 text-sm font-semibold text-left text-gray-600 dark:text-gray-300">Organization</th>
                            <th class="px-6 py-4 text-sm font-semibold text-left text-gray-600 dark:text-gray-300">Phone</th>
                            <th class="px-6 py-4 text-sm font-semibold text-left text-gray-600 dark:text-gray-300">Status</th>
                            <th class="px-6 py-4 text-sm font-semibold text-left text-gray-600 dark:text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($organizerRequests as $request)
                        <tr class="border-b dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                            <td class="px-6 py-5 font-medium dark:text-white">{{ $request->full_name }}</td>
                            <td class="px-6 py-5 dark:text-gray-300">{{ $request->organization_name }}</td>
                            <td class="px-6 py-5 dark:text-gray-300">{{ $request->phone }}</td>
                            <td class="px-6 py-5">
                                <span class="px-3 py-1 text-xs font-bold text-yellow-700 bg-yellow-100 rounded-full">
                                    {{ ucfirst($request->status ?? 'pending') }}
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex gap-3">
                                    <a href="/admin/approve/{{ $request->id }}"
                                       onclick="return confirm('Approve this organizer request?')"
                                       class="px-4 py-2 text-sm font-semibold text-white transition bg-green-600 rounded-xl hover:bg-green-700">
                                        Approve
                                    </a>
                                    <a href="/admin/reject/{{ $request->id }}"
                                       onclick="return confirm('Reject this organizer request?')"
                                       class="px-4 py-2 text-sm font-semibold text-white transition bg-red-600 rounded-xl hover:bg-red-700">
                                        Reject
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="py-16 text-center">
                <div class="mb-4 text-6xl">📭</div>
                <h3 class="text-2xl font-bold dark:text-white">No Pending Requests</h3>
                <p class="mt-2 text-gray-500 dark:text-gray-400">All organizer requests have been processed.</p>
            </div>
        @endif
    </div>

    <!-- USER MANAGEMENT SECTION -->
    <div class="p-8 mt-10 bg-white shadow-lg rounded-3xl dark:bg-gray-900">
        <div class="flex flex-col justify-between mb-8 sm:flex-row sm:items-center">
            <h2 class="text-3xl font-bold dark:text-white">User Management</h2>
            <span class="inline-flex px-4 py-2 text-sm font-bold text-white bg-red-600 rounded-full">
                {{ $allUsers->count() }} Total Users
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-100 dark:bg-gray-800">
                    <tr>
                        <th class="px-6 py-4 text-sm font-semibold text-left text-gray-600 dark:text-gray-300">Name</th>
                        <th class="px-6 py-4 text-sm font-semibold text-left text-gray-600 dark:text-gray-300">Email</th>
                        <th class="px-6 py-4 text-sm font-semibold text-left text-gray-600 dark:text-gray-300">Role</th>
                        <th class="px-6 py-4 text-sm font-semibold text-left text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allUsers as $user)
                    <tr class="border-b dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                        <td class="px-6 py-5 font-medium dark:text-white">{{ $user->name }}</td>
                        <td class="px-6 py-5 dark:text-gray-300">{{ $user->email }}</td>
                        <td class="px-6 py-5">
                            @if($user->role == 'admin')
                                <span class="inline-flex items-center px-3 py-1 text-xs font-bold text-red-700 bg-red-100 rounded-full">
                                    👑 Admin
                                </span>
                            @elseif($user->role == 'organizer')
                                <span class="inline-flex items-center px-3 py-1 text-xs font-bold text-purple-700 bg-purple-100 rounded-full">
                                    🚀 Organizer
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 text-xs font-bold text-blue-700 bg-blue-100 rounded-full">
                                    👤 User
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-5">
                            @if($user->role != 'admin')
                                <form action="{{ route('admin.delete.user', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')"
                                        class="px-4 py-2 text-sm font-semibold text-white transition bg-red-600 rounded-xl hover:bg-red-700">
                                        Delete
                                    </button>
                                </form>
                            @else
                                <span class="px-4 py-2 text-sm font-semibold text-gray-400 bg-gray-100 rounded-xl">Protected</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- EVENT MANAGEMENT -->

<div class="p-8 mt-10 bg-white shadow-lg rounded-3xl dark:bg-gray-900">


<div class="flex items-center justify-between mb-8">

    <h2 class="text-3xl font-bold dark:text-white">

        Event Management

    </h2>

    <span class="px-4 py-2 text-sm font-bold text-white bg-pink-600 rounded-full">

        {{ $allEvents->count() }} Events

    </span>

</div>

<div class="overflow-x-auto">

    <table class="min-w-full">

        <thead class="bg-gray-100 dark:bg-gray-800">

            <tr>

                <th class="px-6 py-4 text-left">
                    Event
                </th>

                <th class="px-6 py-4 text-left">
                    Type
                </th>

                <th class="px-6 py-4 text-left">
                    Price
                </th>

                <th class="px-6 py-4 text-left">
                    Status
                </th>

                <th class="px-6 py-4 text-left">
                    Actions
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($allEvents as $event)

            <tr class="border-b dark:border-gray-800">

                <!-- TITLE -->
                <td class="px-6 py-5 dark:text-white">

                    {{ $event->title }}

                </td>

                <!-- TYPE -->
                <td class="px-6 py-5">

                    @if($event->event_type == 'seated')

                        <span class="px-3 py-1 text-xs font-bold text-purple-700 bg-purple-100 rounded-full">

                            🎟️ Seated

                        </span>

                    @else

                        <span class="px-3 py-1 text-xs font-bold text-orange-700 bg-orange-100 rounded-full">

                            🎵 Standing

                        </span>

                    @endif

                </td>

                <!-- PRICE -->
                <td class="px-6 py-5 dark:text-white">

                    ₹{{ $event->price }}

                </td>

                <!-- STATUS -->
                <td class="px-6 py-5">

                    @if($event->status == 'closed')

                        <span class="px-3 py-1 text-xs font-bold text-red-700 bg-red-100 rounded-full">

                            🔒 Closed

                        </span>

                    @else

                        <span class="px-3 py-1 text-xs font-bold text-green-700 bg-green-100 rounded-full">

                            ✅ Active

                        </span>

                    @endif

                </td>

                <!-- ACTIONS -->
                <td class="px-6 py-5">

                    <div class="flex flex-wrap gap-3">

                        <!-- CLOSE -->
                        @if($event->status != 'closed')

                            <a href="{{ route('admin.close.booking', $event->id) }}"
                               onclick="return confirm('Close bookings for this event?')"
                               class="px-4 py-2 text-sm font-bold text-white bg-yellow-500 rounded-xl hover:bg-yellow-600">

                                Close Booking

                            </a>

                        @else

                            <a href="{{ route('admin.open.booking', $event->id) }}"
                               onclick="return confirm('Reopen bookings?')"
                               class="px-4 py-2 text-sm font-bold text-white bg-green-500 rounded-xl hover:bg-green-600">

                                Reopen

                            </a>

                        @endif

                        <!-- DELETE -->
                        <form action="{{ route('admin.delete.event', $event->id) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                onclick="return confirm('Delete this event permanently?')"
                                class="px-4 py-2 text-sm font-bold text-white bg-red-600 rounded-xl hover:bg-red-700">

                                Delete

                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>


</div>


    <!-- RECENT ACTIVITY SECTION -->

</div>
@endsection
