@extends('layouts.app')

@section('content')

<!-- Hero -->
<div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-3xl p-16 text-white">

    <h1 class="text-5xl font-bold mb-4">
        Discover Amazing Events
    </h1>

    <p class="text-lg mb-6">
        Concerts, Tech Events, Workshops and More
    </p>

    <a href="/events"
       class="bg-white text-purple-600 px-6 py-3 rounded-xl font-semibold">
        Explore Events
    </a>

</div>

<!-- Featured Events -->
<div class="mt-16">

    <div class="flex justify-between items-center mb-8">

        <h2 class="text-3xl font-bold">
            Featured Events
        </h2>

        <a href="/events" class="text-purple-600">
            View All
        </a>

    </div>

    <div class="grid md:grid-cols-3 gap-8">

        @foreach($events as $event)

        <div class="bg-white rounded-3xl shadow overflow-hidden hover:scale-105 transition">

            @if($event->image)

                <img src="/events/{{$event->image}}"
                     class="w-full h-52 object-cover">

            @else

                <img src="https://picsum.photos/400/200"
                     class="w-full h-52 object-cover">

            @endif

            <div class="p-6">

                <h3 class="text-2xl font-bold mb-2">
                    {{$event->title}}
                </h3>

                <p class="text-gray-500 mb-2">
                    📍 {{$event->venue}}
                </p>

                <p class="text-gray-500 mb-4">
                    📅 {{$event->date}}
                </p>

                <div class="flex justify-between items-center">

                    <span class="text-purple-600 font-bold text-xl">
                        ₹{{$event->price}}
                    </span>

                    <a href="/events/{{$event->id}}"
                       class="bg-indigo-600 text-white px-4 py-2 rounded-xl">
                        Book Now
                    </a>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection
