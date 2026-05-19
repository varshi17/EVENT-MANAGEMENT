@extends('layouts.app')

@section('content')

<div class="max-w-3xl p-10 mx-auto mt-10 bg-white shadow-2xl dark:bg-gray-900 rounded-3xl">

    <h1 class="mb-8 text-3xl font-bold text-gray-900 dark:text-white">
        Become an Organizer
    </h1>

    <form action="{{ route('become.organizer') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-5">

            <label class="block mb-2 text-sm font-semibold dark:text-white">
                Full Name
            </label>

            <input type="text"
                   name="full_name"
                   class="w-full p-3 border dark:bg-gray-800 dark:text-white rounded-xl"
                   required>

        </div>

        <div class="mb-5">

            <label class="block mb-2 text-sm font-semibold dark:text-white">
                Phone
            </label>

            <input type="text"
                   name="phone"
                   class="w-full p-3 border dark:bg-gray-800 dark:text-white rounded-xl"
                   required>

        </div>

        <div class="mb-5">

            <label class="block mb-2 text-sm font-semibold dark:text-white">
                Organization Name
            </label>

            <input type="text"
                   name="organization_name"
                   class="w-full p-3 border dark:bg-gray-800 dark:text-white rounded-xl"
                   required>

        </div>

        <div class="mb-5">

            <label class="block mb-2 text-sm font-semibold dark:text-white">
                Event Details
            </label>

            <textarea name="event_details"
                      rows="5"
                      class="w-full p-3 border dark:bg-gray-800 dark:text-white rounded-xl"
                      required></textarea>

        </div>

        <div class="mb-5">

            <label class="block mb-2 text-sm font-semibold dark:text-white">
                Upload Valid ID Proof
            </label>

            <input type="file"
                   name="id_proof"
                   class="w-full p-3 border dark:bg-gray-800 dark:text-white rounded-xl"
                   required>

        </div>

        <button type="submit"
                class="px-8 py-3 text-white transition-all bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl hover:scale-105">

            Submit Request

        </button>

    </form>

</div>

@endsection
