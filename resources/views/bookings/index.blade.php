@extends('layouts.app')

@section('content')

<div class="p-8 mx-auto max-w-7xl">

    <!-- Header -->
    <div class="flex flex-col mb-12 md:flex-row md:items-center md:justify-between">

        <div>
            <h1 class="mb-3 text-5xl font-bold">
                🎟️ My Bookings
            </h1>

            <p class="text-xl text-gray-600">
                View all your booked event tickets.
            </p>
        </div>

        <a href="{{ route('user.dashboard') }}"
           class="px-6 py-3 mt-5 font-semibold transition bg-gray-200 md:mt-0 hover:bg-gray-300 rounded-2xl">

            ← Back

        </a>

    </div>

    <!-- Booking Cards -->
    <div class="grid gap-10 md:grid-cols-2">

        @forelse($bookings as $booking)

            <div class="overflow-hidden bg-white shadow rounded-3xl">

                <!-- Event Image -->
                @if($booking->event->image)

                    <img src="/events/{{$booking->event->image}}"
                         class="object-cover w-full h-72">

                @else

                    <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=1400&auto=format&fit=crop"
                         class="object-cover w-full h-72">

                @endif

                <!-- Card Content -->
                <div class="p-8">

                    <!-- Event Title -->
                    <h2 class="mb-4 text-3xl font-bold">
                        {{$booking->event->title}}
                    </h2>

                    <!-- Event Info -->
                    <div class="mb-6 space-y-3 text-lg text-gray-600">

                        <p>
                            📍 {{$booking->event->venue}}
                        </p>

                        <p>
                            📅 {{$booking->event->date}}
                        </p>

                    </div>

                    <!-- Ticket Number -->
                    <div class="p-5 mb-6 bg-indigo-100 rounded-2xl">

                        <p class="text-xl font-bold text-indigo-700">
                            🎫 Ticket Number:
                            {{$booking->ticket_number}}
                        </p>

                    </div>

                    <!-- Payment Screenshot -->
                    <div class="mb-6">

                        <h3 class="mb-4 text-2xl font-bold">
                            Payment Screenshot
                        </h3>

                        <img src="/payments/{{$booking->payment_screenshot}}"
                             class="w-full border shadow rounded-2xl">

                    </div>

                    <!-- Status -->
                    <div class="p-5 mb-6 bg-green-100 rounded-2xl">

                        <p class="text-lg font-bold text-green-700">
                            ✅ Booking Submitted Successfully
                        </p>

                    </div>

                    <!-- View Ticket Button -->
                    <a href="{{ route('ticket.show', $booking->id) }}"
   class="block py-4 mt-6 text-xl text-center text-white bg-indigo-600 rounded-2xl">

    🎟️ View Ticket

</a>

                </div>

            </div>

        @empty

            <div class="col-span-2 p-10 text-center bg-white shadow rounded-3xl">

                <h2 class="mb-3 text-3xl font-bold">
                    No bookings yet
                </h2>

                <p class="mb-6 text-lg text-gray-600">
                    You haven't booked any events.
                </p>

                <a href="{{ route('user.dashboard') }}"
                   class="inline-block px-6 py-3 font-semibold text-white transition bg-indigo-600 hover:bg-indigo-700 rounded-2xl">

                    Browse Events

                </a>

            </div>

        @endforelse

    </div>

</div>

@endsection
