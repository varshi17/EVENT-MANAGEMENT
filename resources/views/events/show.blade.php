@extends('layouts.app')

@section('content')

<style>
    /* Custom Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fadeInUp 0.5s ease-out;
    }

    /* Seat Grid Styles */
    .seat-grid {
        display: grid;
        gap: 0.75rem;
        grid-template-columns: repeat(auto-fill, minmax(70px, 1fr));
    }

    @media (min-width: 768px) {
        .seat-grid {
            grid-template-columns: repeat(10, 1fr);
        }
    }

    .seat-btn {
        transition: all 0.2s ease;
        position: relative;
        overflow: hidden;
    }

    .seat-btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.3s, height 0.3s;
    }

    .seat-btn:hover::before {
        width: 100%;
        height: 100%;
    }

    /* Ticket Card */
    .ticket-card {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(168, 85, 247, 0.1));
        backdrop-filter: blur(10px);
    }

    /* Info Card */
    .info-card {
        transition: all 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
    }
</style>

<div class="px-4 py-8 mx-auto max-w-7xl sm:px-6 lg:px-8 animate-fade-in">

    <!-- Back Button - Enhanced -->
    <a href="{{ auth()->user()->role == 'organizer' ? route('organizer.dashboard') : route('user.dashboard') }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 mb-6 font-semibold text-gray-700 transition-all bg-gray-100 rounded-xl hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 group">
        <svg class="w-5 h-5 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Back to Dashboard
    </a>

    <!-- Main Event Card -->
    <div class="overflow-hidden bg-white shadow-xl dark:bg-gray-800 rounded-3xl">

        <!-- Event Image - Reduced Size -->
        <div class="relative h-64 overflow-hidden md:h-80 lg:h-96">
            @if($event->image)
                <img src="/events/{{$event->image}}"
                     class="object-cover w-full h-full transition-transform duration-700 hover:scale-105"
                     alt="{{$event->title}}">
            @else
                <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=1400&auto=format&fit=crop"
                     class="object-cover w-full h-full transition-transform duration-700 hover:scale-105"
                     alt="Event placeholder">
            @endif

            <!-- Status Badge Overlay -->
            <div class="absolute top-4 right-4">
                @php
                    $eventDate = \Carbon\Carbon::parse($event->date);
                    $now = \Carbon\Carbon::now();
                    if ($eventDate->isPast()) {
                        $status = 'Completed';
                        $statusColor = 'bg-gray-600';
                    } elseif ($eventDate->isToday()) {
                        $status = 'Live Now';
                        $statusColor = 'bg-green-600';
                    } else {
                        $status = 'Upcoming';
                        $statusColor = 'bg-blue-600';
                    }
                @endphp
                <span class="px-4 py-2 text-sm font-semibold text-white rounded-full {{ $statusColor }}">
                    {{ $status }}
                </span>
            </div>
        </div>

        <!-- Event Content -->
        <div class="p-6 md:p-8 lg:p-10">

            <!-- Title -->
            <h1 class="mb-4 text-3xl font-bold text-gray-900 md:text-4xl lg:text-5xl dark:text-white">
                {{$event->title}}
            </h1>

            <!-- Description -->
            <div class="mb-8">
                <p class="text-base leading-relaxed text-gray-600 md:text-lg dark:text-gray-300">
                    {{$event->description}}
                </p>
            </div>

            <!-- Two Column Layout -->
            <div class="grid gap-8 lg:gap-12 lg:grid-cols-2">

                <!-- LEFT COLUMN - Event Details -->
                <div>
                    <div class="p-6 rounded-2xl bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-950/30 dark:to-purple-950/30">
                        <h2 class="mb-6 text-2xl font-bold text-gray-900 md:text-3xl dark:text-white">
                            Event Details
                        </h2>

                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 bg-indigo-100 rounded-lg dark:bg-indigo-900/50">
                                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Venue</p>
                                    <p class="text-lg font-semibold text-gray-900 dark:text-white">{{$event->venue}}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 bg-indigo-100 rounded-lg dark:bg-indigo-900/50">
                                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Date</p>
                                    <p class="text-lg font-semibold text-gray-900 dark:text-white">
                                        {{\Carbon\Carbon::parse($event->date)->format('l, F j, Y')}}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 bg-indigo-100 rounded-lg dark:bg-indigo-900/50">
                                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Time</p>
                                    <p class="text-lg font-semibold text-gray-900 dark:text-white">
                                        {{\Carbon\Carbon::parse($event->time)->format('h:i A')}}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Price Section -->
                        <div class="pt-6 mt-8 border-t border-indigo-200 dark:border-indigo-800">
                            <div class="flex items-baseline justify-between">
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Ticket Price</p>
                                    <p class="text-4xl font-bold text-purple-600 dark:text-purple-400">
                                        ₹{{ number_format($event->price, 2) }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Available Seats</p>
                                    <p class="text-2xl font-bold text-green-600 dark:text-green-400">
                                        {{ $event->remaining_seats }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN - Booking Section -->
                <div>
                    <div class="p-6 bg-white border border-gray-200 shadow-lg rounded-2xl dark:bg-gray-900 dark:border-gray-700">
                        <h2 class="mb-4 text-2xl font-bold text-gray-900 dark:text-white">
                            Book Your Ticket
                        </h2>

                        @if($event->status == 'closed' || $event->remaining_seats <= 0)
                            <!-- Sold Out State -->
                            <div class="p-6 text-center bg-red-50 rounded-xl dark:bg-red-900/20">
                                <svg class="w-16 h-16 mx-auto mb-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <h3 class="mb-2 text-xl font-bold text-red-600 dark:text-red-400">Sold Out!</h3>
                                <p class="text-gray-600 dark:text-gray-400">No seats available for this event.</p>
                            </div>
                        @else
                            <!-- Booking Form -->
                            <div class="space-y-6">
                                <!-- QR Code Section -->
                                @if($event->payment_qr)
                                    <div class="p-4 text-center bg-gray-50 rounded-xl dark:bg-gray-800">
                                        <p class="mb-3 text-sm font-medium text-gray-600 dark:text-gray-400">Scan to Pay</p>
                                        <img src="/payment_qr/{{$event->payment_qr}}"
                                             class="w-48 mx-auto shadow-lg rounded-2xl"
                                             alt="Payment QR Code">
                                    </div>
                                @endif

                                <!-- Warning Notice -->
                                <div class="flex gap-3 p-4 border-l-4 border-yellow-500 bg-yellow-50 rounded-r-xl dark:bg-yellow-900/20">
                                    <svg class="flex-shrink-0 w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-sm font-semibold text-yellow-800 dark:text-yellow-300">
                                            Important Note
                                        </p>
                                        <p class="text-xs text-yellow-700 dark:text-yellow-400">
                                            Please upload a valid payment screenshot. Organizers will verify payments during event entry.
                                        </p>
                                    </div>
                                </div>

                                @if(auth()->user()->role == 'user')
                                    <form action="{{ route('book.event', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                        @csrf

                                        <!-- Number of Tickets -->
                                        <div>
                                            <label class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">
                                                Number of Tickets
                                            </label>
                                            <input type="number"
                                                   name="tickets"
                                                   min="1"
                                                   max="{{ $event->remaining_seats }}"
                                                   value="1"
                                                   class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-800 dark:border-gray-700"
                                                   required>
                                            <p class="mt-1 text-xs text-gray-500">Max: {{ $event->remaining_seats }} tickets</p>
                                        </div>

                                        <!-- Payment Screenshot -->
                                        <div>
                                            <label class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">
                                                Upload Payment Screenshot
                                            </label>
                                            <div class="relative">
                                                <input type="file"
                                                       name="payment_screenshot"
                                                       class="w-full px-4 py-3 border rounded-xl file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:bg-gray-800 dark:border-gray-700"
                                                       accept="image/*"
                                                       required>
                                            </div>
                                            <p class="mt-1 text-xs text-gray-500">Accepted formats: JPG, PNG (Max 5MB)</p>
                                        </div>

                                        <!-- Price Summary -->
                                        <div class="p-4 rounded-xl bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-950/30 dark:to-purple-950/30">
                                            <div class="flex justify-between mb-2">
                                                <span class="text-gray-600 dark:text-gray-400">Ticket Price:</span>
                                                <span class="font-semibold text-gray-900 dark:text-white">₹{{ number_format($event->price, 2) }}</span>
                                            </div>
                                            <div class="flex justify-between pt-2 border-t border-indigo-200 dark:border-indigo-800">
                                                <span class="font-bold text-gray-900 dark:text-white">Total Amount:</span>
                                                <span class="text-xl font-bold text-purple-600 dark:text-purple-400">
                                                    ₹<span id="totalAmount">{{ number_format($event->price, 2) }}</span>
                                                </span>
                                            </div>
                                        </div>

                                        <button type="submit"
                                                class="w-full py-4 font-bold text-white transition-all bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl hover:from-indigo-700 hover:to-purple-700 hover:scale-105">
                                            🎟️ Confirm Booking
                                        </button>
                                    </form>

                                    <script>
                                        // Update total amount when ticket count changes
                                        const ticketInput = document.querySelector('input[name="tickets"]');
                                        if (ticketInput) {
                                            ticketInput.addEventListener('change', function() {
                                                const tickets = parseInt(this.value) || 1;
                                                const price = {{ $event->price }};
                                                const total = tickets * price;
                                                document.getElementById('totalAmount').textContent = total.toLocaleString('en-IN', {
                                                    minimumFractionDigits: 2,
                                                    maximumFractionDigits: 2
                                                });
                                            });
                                        }
                                    </script>
                                @else
                                    <div class="p-6 text-center bg-gray-50 rounded-xl dark:bg-gray-800">
                                        <p class="text-gray-600 dark:text-gray-400">Please login as a user to book tickets.</p>
                                        <a href="{{ route('login') }}" class="inline-block mt-3 text-indigo-600 hover:text-indigo-700">
                                            Login here →
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Organizer Actions -->
            @if(auth()->user()->role == 'organizer' && auth()->id() == $event->organizer_id)
                <div class="flex flex-wrap gap-4 pt-8 mt-8 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('events.edit', $event->id) }}"
                       class="inline-flex items-center gap-2 px-6 py-3 font-semibold text-white transition-all bg-yellow-500 rounded-xl hover:bg-yellow-600 hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit Event
                    </a>

                    <button onclick="confirmDelete()"
                            class="inline-flex items-center gap-2 px-6 py-3 font-semibold text-white transition-all bg-red-500 rounded-xl hover:bg-red-600 hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Delete Event
                    </button>

                    <a href="{{ route('organizer.bookings') }}?event={{ $event->id }}"
                       class="inline-flex items-center gap-2 px-6 py-3 font-semibold text-white transition-all bg-green-500 rounded-xl hover:bg-green-600 hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        View Bookings
                    </a>
                </div>

                <!-- Delete Confirmation Modal -->
                <div id="deleteModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
                    <div class="flex items-center justify-center min-h-screen px-4">
                        <div class="fixed inset-0 bg-black bg-opacity-50" onclick="closeDeleteModal()"></div>
                        <div class="relative w-full max-w-md p-6 mx-auto bg-white dark:bg-gray-800 rounded-2xl">
                            <div class="text-center">
                                <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full dark:bg-red-900/30">
                                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    </svg>
                                </div>
                                <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">Delete Event</h3>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                    Are you sure you want to delete "{{ $event->title }}"? This action cannot be undone.
                                </p>
                                <div class="flex gap-3 mt-6">
                                    <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2 text-gray-700 border rounded-lg dark:border-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        Cancel
                                    </button>
                                    <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full px-4 py-2 text-white bg-red-600 rounded-lg hover:bg-red-700">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    function confirmDelete() {
                        document.getElementById('deleteModal').classList.remove('hidden');
                    }
                    function closeDeleteModal() {
                        document.getElementById('deleteModal').classList.add('hidden');
                    }
                </script>
            @endif
        </div>
    </div>

    <!-- Seated Event Section -->
    @if($event->event_type == 'seated' && isset($event->seats) && count($event->seats) > 0)
        <div class="mt-12 overflow-hidden bg-white shadow-xl dark:bg-gray-800 rounded-3xl">
            <div class="p-6 md:p-8">
                <div class="flex flex-col gap-4 mb-8 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-2xl font-bold md:text-3xl dark:text-white">
                            🎟️ Select Your Seat
                        </h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Choose your preferred seat from the layout below
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-4">
                        <div class="flex items-center gap-2">
                            <div class="w-5 h-5 bg-green-500 rounded-lg"></div>
                            <span class="text-sm font-semibold dark:text-gray-300">Available</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-5 h-5 bg-red-500 rounded-lg"></div>
                            <span class="text-sm font-semibold dark:text-gray-300">Booked</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-5 h-5 bg-indigo-600 rounded-lg"></div>
                            <span class="text-sm font-semibold dark:text-gray-300">Your Selection</span>
                        </div>
                    </div>
                </div>

                <!-- Screen -->
                <div class="mb-10">
                    <div class="relative">
                        <div class="w-64 h-2 mx-auto rounded-full bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 md:w-96"></div>
                        <div class="absolute transform -translate-x-1/2 -top-6 left-1/2">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-3 text-sm text-center text-gray-500 dark:text-gray-400">
                        STAGE / SCREEN
                    </p>
                </div>

                <!-- Seat Grid -->
                <div class="seat-grid">
                    @foreach($event->seats as $seat)
                        <form action="{{ route('seat.book', $seat->id) }}" method="POST" class="seat-form">
                            @csrf
                            <button type="submit"
                                    class="seat-btn w-full py-3 rounded-xl font-bold text-sm transition-all duration-300
                                    {{ $seat->is_booked
                                        ? 'bg-red-500 cursor-not-allowed opacity-60'
                                        : 'bg-green-500 hover:bg-green-600 hover:scale-105 hover:shadow-lg' }}"
                                    {{ $seat->is_booked ? 'disabled' : '' }}>
                                {{ $seat->seat_number }}
                            </button>
                        </form>
                    @endforeach
                </div>

                <div class="p-4 mt-8 bg-blue-50 dark:bg-blue-900/20 rounded-xl">
                    <p class="text-sm text-center text-blue-800 dark:text-blue-300">
                        💡 Tip: Click on any available (green) seat to book it instantly
                    </p>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
    .seat-btn {
        transition: all 0.2s ease;
        position: relative;
        overflow: hidden;
    }

    .seat-btn:active {
        transform: scale(0.95);
    }

    /* Dark mode adjustments */
    .dark input,
    .dark select,
    .dark textarea {
        background-color: rgb(31, 41, 55);
        border-color: rgb(55, 65, 81);
        color: rgb(243, 244, 246);
    }

    /* File input styling */
    input[type="file"]::file-selector-button {
        transition: all 0.2s ease;
        cursor: pointer;
    }

    input[type="file"]::file-selector-button:hover {
        background-color: rgb(224, 231, 255);
    }
</style>

@endsection
