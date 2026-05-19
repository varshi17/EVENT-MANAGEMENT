@extends('layouts.app')

@section('content')

<div class="flex justify-between mb-8">

    <h1 class="text-3xl font-bold">
        Events
    </h1>

    <a href="/events/create"
       class="bg-purple-600 text-white px-5 py-2 rounded-xl">
        Create Event
    </a>

</div>

<div class="grid md:grid-cols-3 gap-8">

@foreach($events as $event)

<div class="bg-white rounded-3xl shadow overflow-hidden">

    <img src="https://picsum.photos/400/200"
         class="w-full h-52 object-cover">

    <div class="p-6">

        <h2 class="text-2xl font-bold mb-2">
            {{ $event->title }}
        </h2>

        <p class="text-gray-600 mb-4">
            {{ $event->venue }}
        </p>

        <div class="flex justify-between items-center">

            <span class="font-bold text-purple-600">
                ₹{{ $event->price }}
            </span>

            <a href="/events/{{$event->id}}"
               class="bg-indigo-600 text-white px-4 py-2 rounded-lg">
                View
            </a>

        </div>

    </div>

</div>

@endforeach

</div>

@endsection
