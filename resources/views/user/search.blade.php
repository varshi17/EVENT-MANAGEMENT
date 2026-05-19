@extends('layouts.app')

@section('content')

<div class="p-10 mx-auto max-w-7xl">

    <!-- Header -->
    <div class="mb-12">

        <h1 class="mb-4 text-5xl font-bold">
            🔍 Search Events
        </h1>

        <p class="text-xl text-gray-600">
            Find events based on your interests.
        </p>

    </div>

    <!-- Search Filters -->
    <div class="p-8 mb-16 bg-white shadow rounded-3xl">

        <form method="GET"
              action="{{ route('search.events') }}">

            <div class="grid items-end grid-cols-1 gap-6 md:grid-cols-4">

                <!-- Search -->
                <div>

                    <label class="block mb-2 font-semibold">
                        Search Event
                    </label>

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Concert, Workshop..."
                           class="w-full p-4 border rounded-2xl">

                </div>

                <!-- Venue -->
                <div>

                    <label class="block mb-2 font-semibold">
                        Venue
                    </label>

                    <input type="text"
                           name="venue"
                           value="{{ request('venue') }}"
                           placeholder="Mumbai, Delhi..."
                           class="w-full p-4 border rounded-2xl">

                </div>

                <!-- Price -->
                <div>

                    <label class="block mb-2 font-semibold">
                        Max Price
                    </label>

                    <input type="number"
                           name="price"
                           value="{{ request('price') }}"
                           placeholder="1000"
                           class="w-full p-4 border rounded-2xl">

                </div>

                <!-- Button -->
                <div>

                    <button type="submit"
                            class="w-full py-4 text-lg font-semibold text-white bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl">

                        🔍 Search

                    </button>

                </div>

            </div>

        </form>

    </div>

    <!-- Results -->
    <div class="grid gap-10 md:grid-cols-3">

        @forelse($events as $event)

            <div class="overflow-hidden bg-white shadow rounded-3xl">

                <!-- Image -->
                @if($event->image)

                    <img src="/events/{{$event->image}}"
                         class="object-cover w-full h-64">

                @else

                    <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=1400&auto=format&fit=crop"
                         class="object-cover w-full h-64">

                @endif

                <!-- Content -->
                <div class="p-6">

                    <h2 class="mb-3 text-3xl font-bold">
                        {{$event->title}}
                    </h2>

                    <p class="mb-2 text-gray-600">
                        📍 {{$event->venue}}
                    </p>

                    <p class="mb-6 text-3xl font-bold text-purple-600">
                        ₹{{$event->price}}
                    </p>

                    <a href="{{ route('events.show', $event->id) }}"
                       class="block py-4 text-xl font-semibold text-center text-white bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl">

                        🎟️ Book Ticket

                    </a>

                </div>

            </div>

        @empty

            <div class="p-10 bg-white shadow rounded-3xl">

                <p class="text-2xl">
                    No matching events found.
                </p>

            </div>

        @endforelse

    </div>

</div>

@endsection
