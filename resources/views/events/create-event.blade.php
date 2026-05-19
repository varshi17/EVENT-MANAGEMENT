@extends('layouts.app')

@section('content')

<div class="max-w-4xl p-10 mx-auto bg-white shadow rounded-3xl">

    <!-- Heading -->
    <h1 class="mb-10 text-5xl font-bold">
        Create Event
    </h1>

    <!-- Form -->
    <form action="{{ route('events.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <!-- Title -->
        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Event Title
            </label>

            <input type="text"
                   name="title"
                   required
                   class="w-full p-3 border rounded-xl">

        </div>

        <!-- Description -->
        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Description
            </label>

            <textarea name="description"
                      rows="5"
                      required
                      class="w-full p-3 border rounded-xl"></textarea>

        </div>

        <!-- Venue -->
        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Venue
            </label>

            <input type="text"
                   name="venue"
                   required
                   class="w-full p-3 border rounded-xl">

        </div>

        <!-- Date -->
        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Event Date
            </label>

            <input type="date"
                   name="date"
                   required
                   class="w-full p-3 border rounded-xl">

        </div>

        <!-- Price -->
        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Ticket Price
            </label>

            <input type="number"
                   name="price"
                   required
                   class="w-full p-3 border rounded-xl">

        </div>

        <!-- Event Image -->
        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Event Image
            </label>

            <input type="file"
                   name="image"
                   class="w-full p-3 border rounded-xl">

        </div>

        <!-- =====================================
             EVENT TYPE
        ====================================== -->

        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Event Type
            </label>

            <select name="event_type"
                    id="eventType"
                    onchange="toggleSeatField()"
                    class="w-full p-3 border rounded-xl">

                <option value="standing">
                    Standing Event
                </option>

                <option value="seated">
                    Seated Event
                </option>

            </select>

        </div>

        <!-- =====================================
             TOTAL SEATS
        ====================================== -->

        <div id="seatField" class="hidden mb-5">

            <label class="block mb-2 font-semibold">
                Total Seats
            </label>

            <input type="number"
                   name="total_seats"
                   min="1"
                   class="w-full p-3 border rounded-xl">

        </div>

        <!-- Submit -->
        <button type="submit"
                class="px-8 py-4 text-xl font-bold text-white bg-indigo-600 rounded-2xl">

            Create Event

        </button>

    </form>

</div>

<!-- =====================================
     JAVASCRIPT
===================================== -->

<script>

    function toggleSeatField()
    {
        const eventType =
            document.getElementById('eventType').value;

        const seatField =
            document.getElementById('seatField');

        if(eventType === 'seated')
        {
            seatField.classList.remove('hidden');
        }
        else
        {
            seatField.classList.add('hidden');
        }
    }

    // Run on page load
    toggleSeatField();

</script>

@endsection
