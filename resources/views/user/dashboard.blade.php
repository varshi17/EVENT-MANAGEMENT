@extends('layouts.app')

@section('content')

<div class="min-h-screen p-6 mx-auto transition-all duration-300 bg-gray-50 dark:bg-gray-950 max-w-7xl">

```
<!-- HEADER -->
<div class="flex flex-col items-start justify-between gap-6 mb-12 md:flex-row md:items-center">

    <div>

        <h1 class="text-5xl font-black text-gray-900 dark:text-white">

            Explore Events 🎉

        </h1>

        <p class="mt-3 text-lg text-gray-600 dark:text-gray-400">

            Discover concerts, workshops, festivals and premium experiences.

        </p>

    </div>

    <div class="flex items-center gap-3">

        <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>

        <span class="font-semibold text-green-600">

            Live Events Active

        </span>

    </div>

</div>

<!-- AI RECOMMENDATIONS -->
@if($recommendedEvents->count() > 0)

    <div class="mb-20">

        <div class="flex items-center gap-4 mb-8">

            <h2 class="text-4xl font-bold dark:text-white">

                🤖 Recommended For You

            </h2>

            <span class="px-4 py-2 text-sm font-bold text-purple-700 bg-purple-100 rounded-full">

                AI Powered

            </span>

        </div>

        <div class="grid gap-10 md:grid-cols-3">

            @foreach($recommendedEvents as $event)

                <div class="overflow-hidden transition-all duration-300 bg-white shadow-lg dark:bg-gray-900 rounded-3xl hover:-translate-y-2 hover:shadow-2xl">

                    <!-- IMAGE -->
                    @if($event->image)

                        <img src="/events/{{$event->image}}"
                             class="object-cover w-full h-64">

                    @else

                        <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=1400&auto=format&fit=crop"
                             class="object-cover w-full h-64">

                    @endif

                    <!-- CONTENT -->
                    <div class="p-6">

                        <!-- TYPE -->
                        @if($event->event_type == 'seated')

                            <span class="inline-block px-3 py-1 mb-4 text-xs font-bold text-purple-700 bg-purple-100 rounded-full">

                                🎟️ Seated Event

                            </span>

                        @else

                            <span class="inline-block px-3 py-1 mb-4 text-xs font-bold text-orange-700 bg-orange-100 rounded-full">

                                🎵 Standing Event

                            </span>

                        @endif

                        <h2 class="mb-3 text-3xl font-bold dark:text-white">

                            {{$event->title}}

                        </h2>

                        <p class="mb-2 text-gray-600 dark:text-gray-400">

                            📍 {{$event->venue}}

                        </p>

                        <p class="mb-2 text-gray-600 dark:text-gray-400">

                            📅 {{$event->date}}

                        </p>

                        <p class="mb-5 text-3xl font-black text-purple-600">

                            ₹{{$event->price}}

                        </p>

                        <!-- SEATS -->
                        @if($event->event_type == 'seated')

                            <div class="mb-5">

                                <p class="mb-2 text-sm font-bold text-red-500">

                                    Only {{ $event->remaining_seats }}
                                    seats left!

                                </p>

                                @php

                                    $booked =
                                        $event->total_seats
                                        - $event->remaining_seats;

                                    $percentage =
                                        ($booked / $event->total_seats) * 100;

                                @endphp

                                <div class="w-full h-3 bg-gray-200 rounded-full">

                                    <div class="h-3 rounded-full bg-gradient-to-r from-indigo-600 to-purple-600"
                                         style="width: {{ $percentage }}%">

                                    </div>

                                </div>

                            </div>

                        @endif

                        <!-- BUTTON -->
                        <a href="{{ route('events.show', $event->id) }}"
                           class="block py-4 text-lg font-bold text-center text-white transition-all duration-300 shadow-lg bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl hover:scale-105">

                            🎟️ Book Recommended Event

                        </a>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

@endif

<!-- ALL EVENTS -->
<div>

    <div class="flex items-center justify-between mb-10">

        <h2 class="text-4xl font-bold dark:text-white">

            🎉 All Events

        </h2>

        <div class="relative">

            <input
                type="text"
                id="searchInput"
                placeholder="Search events..."
                class="px-5 py-3 border border-gray-200 rounded-2xl dark:bg-gray-900 dark:border-gray-700 dark:text-white"
            >

        </div>

    </div>

    <!-- EVENTS GRID -->
    <div id="eventsGrid"
         class="grid gap-10 md:grid-cols-3">

        @forelse($events as $event)

            <div class="overflow-hidden transition-all duration-300 bg-white shadow-lg event-card dark:bg-gray-900 rounded-3xl hover:-translate-y-2 hover:shadow-2xl">

                <!-- IMAGE -->
                @if($event->image)

                    <img src="/events/{{$event->image}}"
                         class="object-cover w-full h-64">

                @else

                    <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=1400&auto=format&fit=crop"
                         class="object-cover w-full h-64">

                @endif

                <!-- CONTENT -->
                <div class="p-6">

                    <!-- EVENT TYPE -->
                    @if($event->event_type == 'seated')

                        <span class="inline-block px-3 py-1 mb-4 text-xs font-bold text-purple-700 bg-purple-100 rounded-full">

                            🎟️ Seated Event

                        </span>

                    @else

                        <span class="inline-block px-3 py-1 mb-4 text-xs font-bold text-orange-700 bg-orange-100 rounded-full">

                            🎵 Standing Event

                        </span>

                    @endif

                    <h2 class="mb-3 text-3xl font-bold dark:text-white">

                        {{$event->title}}

                    </h2>

                    <p class="mb-2 text-gray-600 dark:text-gray-400">

                        📍 {{$event->venue}}

                    </p>

                    <p class="mb-2 text-gray-600 dark:text-gray-400">

                        📅 {{$event->date}}

                    </p>

                    <p class="mb-5 text-3xl font-black text-indigo-600">

                        ₹{{$event->price}}

                    </p>

                    <!-- SEATS -->
                    @if($event->event_type == 'seated')

                        <div class="mb-5">

                            <div class="flex items-center justify-between mb-2">

                                <p class="text-sm font-bold text-red-500">

                                    {{ $event->remaining_seats }}
                                    seats left

                                </p>

                                <p class="text-xs text-gray-500">

                                    {{ $event->total_seats - $event->remaining_seats }}
                                    booked

                                </p>

                            </div>

                            @php

                                $booked =
                                    $event->total_seats
                                    - $event->remaining_seats;

                                $percentage =
                                    ($booked / $event->total_seats) * 100;

                            @endphp

                            <div class="w-full h-3 bg-gray-200 rounded-full">

                                <div class="h-3 rounded-full bg-gradient-to-r from-indigo-600 to-purple-600"
                                     style="width: {{ $percentage }}%">

                                </div>

                            </div>

                        </div>

                    @endif

                    <!-- BUTTON -->
                    <a href="{{ route('events.show', $event->id) }}"
                       class="block py-4 text-lg font-bold text-center text-white transition-all duration-300 shadow-lg bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl hover:scale-105">

                        🎟️ Book Ticket

                    </a>

                </div>

            </div>

        @empty

            <div class="col-span-3">

                <div class="p-16 text-center bg-white shadow-lg dark:bg-gray-900 rounded-3xl">

                    <div class="mb-6 text-7xl">

                        🎪

                    </div>

                    <h2 class="text-3xl font-bold dark:text-white">

                        No Events Available

                    </h2>

                    <p class="mt-4 text-gray-500">

                        Check back later for exciting events.

                    </p>

                </div>

            </div>

        @endforelse

    </div>

</div>
```

</div>

<script>

const searchInput =
    document.getElementById('searchInput');

searchInput.addEventListener('keyup', function () {

    const value =
        this.value.toLowerCase();

    const cards =
        document.querySelectorAll('.event-card');

    cards.forEach(card => {

        card.style.display =
            card.innerText.toLowerCase().includes(value)
            ? ''
            : 'none';

    });

});

</script>

@endsection
