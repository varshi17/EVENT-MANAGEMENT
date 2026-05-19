@extends('layouts.app')

@section('content')

<div class="max-w-4xl px-6 py-10 mx-auto">

```
<!-- CARD -->
<div class="overflow-hidden bg-white shadow-2xl dark:bg-gray-900 rounded-3xl">

    <!-- HEADER -->
    <div class="p-10 text-white bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500">

        <h1 class="text-4xl font-black">

            Create New Event 🎉

        </h1>

        <p class="mt-3 text-indigo-100">

            Organize premium experiences for your audience.

        </p>

    </div>

    <!-- FORM -->
    <form action="/events/store"
          method="POST"
          enctype="multipart/form-data"
          class="p-10">

        @csrf

        <!-- EVENT TITLE -->
        <div class="mb-6">

            <label class="block mb-3 text-sm font-bold text-gray-700 dark:text-gray-300">

                Event Title

            </label>

            <input type="text"
                   name="title"
                   placeholder="Enter event title"
                   class="w-full p-4 transition border border-gray-200 rounded-2xl focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white"
                   required>

        </div>

        <!-- DESCRIPTION -->
        <div class="mb-6">

            <label class="block mb-3 text-sm font-bold text-gray-700 dark:text-gray-300">

                Description

            </label>

            <textarea name="description"
                      rows="5"
                      placeholder="Describe your event..."
                      class="w-full p-4 transition border border-gray-200 rounded-2xl focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white"
                      required></textarea>

        </div>

        <!-- GRID -->
        <div class="grid gap-6 md:grid-cols-2">

            <!-- VENUE -->
            <div>

                <label class="block mb-3 text-sm font-bold text-gray-700 dark:text-gray-300">

                    Venue

                </label>

                <input type="text"
                       name="venue"
                       placeholder="Event venue"
                       class="w-full p-4 transition border border-gray-200 rounded-2xl focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white"
                       required>

            </div>

            <!-- EVENT TYPE -->
            <div>

                <label class="block mb-3 text-sm font-bold text-gray-700 dark:text-gray-300">

                    Event Type

                </label>

                <select name="event_type"
                        id="eventType"
                        onchange="toggleSeatField()"
                        class="w-full p-4 transition border border-gray-200 rounded-2xl focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white"
                        required>

                    <option value="standing">

                        🎵 Standing Event

                    </option>

                    <option value="seated">

                        🎟️ Seated Event

                    </option>

                </select>

            </div>

        </div>

        <!-- DATE & TIME -->
        <div class="grid gap-6 mt-6 md:grid-cols-2">

            <!-- DATE -->
            <div>

                <label class="block mb-3 text-sm font-bold text-gray-700 dark:text-gray-300">

                    Event Date

                </label>

                <input type="date"
                       name="date"
                       class="w-full p-4 transition border border-gray-200 rounded-2xl focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white"
                       required>

            </div>

            <!-- TIME -->
            <div>

                <label class="block mb-3 text-sm font-bold text-gray-700 dark:text-gray-300">

                    Event Time

                </label>

                <input type="time"
                       name="time"
                       class="w-full p-4 transition border border-gray-200 rounded-2xl focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white"
                       required>

            </div>

        </div>

        <!-- PRICE + SEATS -->
        <div class="grid gap-6 mt-6 md:grid-cols-2">

            <!-- PRICE -->
            <div>

                <label class="block mb-3 text-sm font-bold text-gray-700 dark:text-gray-300">

                    Ticket Price

                </label>

                <input type="number"
                       name="price"
                       placeholder="₹ Enter price"
                       class="w-full p-4 transition border border-gray-200 rounded-2xl focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white"
                       required>

            </div>

            <!-- SEATS -->
            <div id="seatField" class="hidden">

                <label class="block mb-3 text-sm font-bold text-gray-700 dark:text-gray-300">

                    Total Seats

                </label>

                <input type="number"
                       name="total_seats"
                       placeholder="Enter total seats"
                       class="w-full p-4 transition border border-gray-200 rounded-2xl focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white">

            </div>

        </div>

        <!-- EVENT IMAGE -->
        <div class="mt-6">

            <label class="block mb-3 text-sm font-bold text-gray-700 dark:text-gray-300">

                Event Banner Image

            </label>

            <input type="file"
                   name="image"
                   class="w-full p-4 border border-gray-200 rounded-2xl dark:bg-gray-800 dark:border-gray-700 dark:text-white">

        </div>

        <!-- PAYMENT QR -->
        <div class="mt-6">

            <label class="block mb-3 text-sm font-bold text-gray-700 dark:text-gray-300">

                Payment QR Image

            </label>

            <input type="file"
                   name="payment_qr"
                   class="w-full p-4 border border-gray-200 rounded-2xl dark:bg-gray-800 dark:border-gray-700 dark:text-white">

        </div>

        <!-- ENTRY CODE -->
        <div class="mt-6">

            <label class="block mb-3 text-sm font-bold text-gray-700 dark:text-gray-300">

                Event Entry QR / Code Image

            </label>

            <input type="file"
                   name="entry_code"
                   class="w-full p-4 border border-gray-200 rounded-2xl dark:bg-gray-800 dark:border-gray-700 dark:text-white">

        </div>

        <!-- SUBMIT -->
        <button type="submit"
                class="w-full py-5 mt-10 text-lg font-bold text-white transition-all duration-300 shadow-xl bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl hover:scale-[1.02] hover:shadow-indigo-500/40">

            🚀 Create Event

        </button>

    </form>

</div>
```

</div>

<!-- SCRIPT -->

<script>

function toggleSeatField()
{
    const type =
        document.getElementById('eventType').value;

    const seatField =
        document.getElementById('seatField');

    if(type === 'seated')
    {
        seatField.classList.remove('hidden');
    }
    else
    {
        seatField.classList.add('hidden');
    }
}

</script>

@endsection
