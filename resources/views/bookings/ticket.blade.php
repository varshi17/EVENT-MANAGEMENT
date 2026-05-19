@extends('layouts.app')

@section('content')

<div class="min-h-screen p-10 bg-gradient-to-br from-indigo-100 to-purple-100">

    <div class="max-w-4xl mx-auto">

        <!-- Back -->
        <a href="{{ route('my.bookings') }}"
           class="inline-block px-6 py-3 mb-8 font-semibold bg-white shadow rounded-xl">

            ← Back to My Bookings

        </a>

        <!-- Ticket -->
        <div class="bg-white rounded-[40px] shadow-2xl overflow-hidden">

            <!-- Banner -->
            @if($booking->event->image)

                <img src="/events/{{$booking->event->image}}"
                     class="w-full h-[350px] object-cover">

            @else

                <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=1400&auto=format&fit=crop"
                     class="w-full h-[350px] object-cover">

            @endif

            <!-- Content -->
            <div class="p-12">

                <!-- Header -->
                <div class="flex items-center justify-between mb-10">

                    <div>

                        <h1 class="mb-3 text-5xl font-bold">
                            🎟️ Event Ticket
                        </h1>

                        <p class="text-xl text-gray-500">
                            Entry Pass
                        </p>

                    </div>

                    <div class="px-6 py-4 bg-indigo-100 rounded-2xl">

                        <p class="text-xl font-bold text-indigo-700">

                            {{$booking->ticket_number}}

                        </p>

                    </div>

                </div>

                <!-- Grid -->
                <div class="grid gap-12 md:grid-cols-2">

                    <!-- Left -->
                    <div>

                        <h2 class="mb-8 text-4xl font-bold">
                            {{$booking->event->title}}
                        </h2>

                        <div class="space-y-5 text-xl">

                            <p>
                                👤 <strong>Attendee:</strong>
                                {{$booking->user->name}}
                            </p>

                            <p>
                                📍 <strong>Venue:</strong>
                                {{$booking->event->venue}}
                            </p>

                            <p>
                                📅 <strong>Date:</strong>
                                {{$booking->event->date}}
                            </p>

                            <p>
                                ⏰ <strong>Time:</strong>
                                {{$booking->event->time}}
                            </p>

                        </div>

                    </div>

                    <!-- Right -->
                    <div class="flex flex-col items-center justify-center">

                        <!-- Fake QR -->
                        @if($booking->event->entry_code)

    <img src="/entry_codes/{{$booking->event->entry_code}}"
         class="mb-6 shadow rounded-3xl w-72">

@else

    <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?q=80&w=800&auto=format&fit=crop"
         class="mb-6 shadow rounded-3xl w-72">

@endif

                        <p class="text-center text-gray-600">

                            Show this ticket at the event entry.

                        </p>

                    </div>

                </div>

                <!-- Footer -->
                <div class="pt-8 mt-12 border-t">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-gray-500">
                                Powered by EventHub
                            </p>

                        </div>

                        <button onclick="window.print()"
                                class="px-8 py-4 text-xl text-white bg-indigo-600 rounded-2xl">

                            Download Ticket

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
