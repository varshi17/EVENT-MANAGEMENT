@extends('layouts.app')

@section('content')






<!-- HERO SECTION - Enhanced with animated elements -->
<section class="relative flex items-center min-h-screen overflow-hidden bg-black">

    <!-- Animated Background -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-br from-purple-900/20 via-black to-indigo-900/20"></div>

        <!-- Animated gradient orbs -->
        <div class="absolute bg-purple-600 rounded-full top-20 left-10 w-72 h-72 mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
        <div class="absolute delay-1000 bg-indigo-600 rounded-full bottom-20 right-10 w-96 h-96 mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>

        <!-- Background image with overlay -->
        <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=1400&auto=format&fit=crop"
             class="object-cover w-full h-full opacity-30">
    </div>

    <!-- Content -->
    <div class="relative px-6 py-20 mx-auto max-w-7xl">
        <div class="grid items-center gap-12 md:grid-cols-2">

            <!-- Left Column -->
            <div class="space-y-8">
                <!-- Badge with glow effect -->
                <div class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-indigo-500/10 to-purple-500/10
                            border border-indigo-500/30 rounded-full backdrop-blur-sm">
                    <span class="relative flex w-2 h-2">
                        <span class="absolute inline-flex w-full h-full bg-green-400 rounded-full opacity-75 animate-ping"></span>
                        <span class="relative inline-flex w-2 h-2 bg-green-500 rounded-full"></span>
                    </span>
                    <span class="text-sm font-medium text-transparent bg-gradient-to-r from-indigo-300 to-purple-300 bg-clip-text">
                        ✨ India's Premier Event Platform
                    </span>
                </div>

                <!-- Main Heading with animation -->
                <h1 class="text-5xl font-black leading-tight md:text-7xl">
                    <span class="text-white">Discover</span>
                    <div class="mt-2">
                        <span class="text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text animate-gradient">
                            Amazing Events
                        </span>
                    </div>
                    <span class="text-white">Near You</span>
                </h1>

                <p class="max-w-lg text-xl leading-relaxed text-gray-300">
                    Experience the future of event booking. From concerts to conferences,
                    find and book unforgettable experiences in seconds.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-wrap gap-4 pt-4">
                    <a href="/user/dashboard"
                       class="relative px-8 py-4 overflow-hidden font-bold text-white transition-all duration-300 group rounded-xl hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-600"></div>
                        <div class="absolute inset-0 transition-opacity bg-gradient-to-r from-indigo-600 to-purple-600 blur-xl opacity-70 group-hover:opacity-100"></div>
                        <span class="relative flex items-center gap-2">
                            Explore Events
                            <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </span>
                    </a>

                    @guest
                    <a href="/register"
                       class="px-8 py-4 font-semibold text-white transition-all duration-300 border border-white/20 rounded-xl backdrop-blur-sm hover:bg-white/10">
                        Get Started Free
                    </a>
                    @endguest
                </div>

                <!-- Trust Indicators -->
                <div class="flex items-center gap-8 pt-8 border-t border-white/10">
                    <div class="flex -space-x-2">
                        <div class="flex items-center justify-center w-10 h-10 text-xs font-bold border-2 rounded-full border-white/20 bg-gradient-to-br from-indigo-500 to-purple-500">⭐</div>
                        <div class="flex items-center justify-center w-10 h-10 text-xs font-bold border-2 rounded-full border-white/20 bg-gradient-to-br from-purple-500 to-pink-500">🎯</div>
                        <div class="flex items-center justify-center w-10 h-10 text-xs font-bold border-2 rounded-full border-white/20 bg-gradient-to-br from-pink-500 to-red-500">🚀</div>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400">Trusted by <span class="font-bold text-white">10,000+</span> event seekers</p>
                    </div>
                </div>
            </div>

            <!-- Right Column - Enhanced Card -->
            <div class="relative hidden md:block group">
                <div class="absolute transition duration-1000 opacity-75 -inset-1 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-2xl blur-xl group-hover:opacity-100"></div>
                <div class="relative overflow-hidden bg-gradient-to-br from-white/10 to-white/5 backdrop-blur-xl rounded-2xl">
                    <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?q=80&w=1200&auto=format&fit=crop"
                         class="w-full h-auto rounded-2xl">
                    <div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-black via-black/80 to-transparent">
                        <p class="font-semibold text-white">🎉 Tech Conference 2024</p>
                        <p class="text-sm text-gray-300">Mumbai • 15,000+ attending</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute transform -translate-x-1/2 bottom-8 left-1/2 animate-bounce">
        <div class="flex justify-center w-6 h-10 border-2 rounded-full border-white/30">
            <div class="w-1 h-3 mt-2 rounded-full bg-white/50 animate-pulse"></div>
        </div>
    </div>
</section>

<!-- FEATURES SECTION - Enhanced with icons and hover effects -->
<section class="py-28 bg-gradient-to-b from-[#0B1120] to-black">
    <div class="px-6 mx-auto max-w-7xl">

        <!-- Section Header -->
        <div class="max-w-3xl mx-auto mb-20 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 mb-6 border rounded-full bg-indigo-500/10 border-indigo-500/20">
                <span class="text-indigo-400">✦</span>
                <span class="text-sm font-medium text-indigo-300">Why Choose Us</span>
            </div>
            <h2 class="mb-6 text-4xl font-black text-white md:text-5xl">
                Built for
                <span class="text-transparent bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text">
                    Seamless Experiences
                </span>
            </h2>
            <p class="text-xl text-gray-400">
                Everything you need to discover, book, and manage events in one place
            </p>
        </div>

        <!-- Feature Cards -->
        <div class="grid gap-8 md:grid-cols-3">

            <!-- Card 1 -->
            <div class="relative group">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-2xl blur opacity-0 group-hover:opacity-30 transition duration-500"></div>
                <div class="relative p-8 transition-all duration-500 border bg-gradient-to-br from-white/5 to-white/0 backdrop-blur-sm border-white/10 rounded-2xl hover:border-indigo-500/50 hover:-translate-y-2">
                    <div class="flex items-center justify-center mb-6 text-3xl shadow-lg w-14 h-14 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-500">
                        🎟️
                    </div>
                    <h3 class="mb-3 text-2xl font-bold text-white">Instant Booking</h3>
                    <p class="leading-relaxed text-gray-400">
                        Secure payments, digital QR tickets, and real-time confirmations delivered instantly to your inbox.
                    </p>
                    <div class="flex items-center mt-6 text-indigo-400 transition-opacity opacity-0 group-hover:opacity-100">
                        <span class="text-sm">Learn more</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="relative group">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl blur opacity-0 group-hover:opacity-30 transition duration-500"></div>
                <div class="relative p-8 transition-all duration-500 border bg-gradient-to-br from-white/5 to-white/0 backdrop-blur-sm border-white/10 rounded-2xl hover:border-purple-500/50 hover:-translate-y-2">
                    <div class="flex items-center justify-center mb-6 text-3xl shadow-lg w-14 h-14 rounded-xl bg-gradient-to-br from-purple-500 to-pink-500">
                        📍
                    </div>
                    <h3 class="mb-3 text-2xl font-bold text-white">Nearby Discovery</h3>
                    <p class="leading-relaxed text-gray-400">
                        Find events happening in your city with smart recommendations based on your interests and location.
                    </p>
                    <div class="flex items-center mt-6 text-purple-400 transition-opacity opacity-0 group-hover:opacity-100">
                        <span class="text-sm">Learn more</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <a href="{{ route('user.become.organizer.page') }}" class="relative block group">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-pink-500 to-red-500 rounded-2xl blur opacity-0 group-hover:opacity-30 transition duration-500"></div>
                <div class="relative p-8 transition-all duration-500 border bg-gradient-to-br from-white/5 to-white/0 backdrop-blur-sm border-white/10 rounded-2xl hover:border-pink-500/50 hover:-translate-y-2">
                    <div class="flex items-center justify-center mb-6 text-3xl shadow-lg w-14 h-14 rounded-xl bg-gradient-to-br from-pink-500 to-red-500">
                        🚀
                    </div>
                    <h3 class="mb-3 text-2xl font-bold text-white">Become Organizer</h3>
                    <p class="leading-relaxed text-gray-400">
                        Create and manage your own events, track attendees, and grow your audience with powerful tools.
                    </p>
                    <div class="flex items-center mt-6 text-pink-400 transition-opacity opacity-0 group-hover:opacity-100">
                        <span class="text-sm">Start hosting</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </div>
            </a>
        </div>

        <!-- Statistics -->
        <div class="grid grid-cols-2 gap-8 pt-12 mt-20 border-t md:grid-cols-4 border-white/10">
            <div class="text-center">
                <div class="text-4xl font-black text-transparent bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text">500+</div>
                <p class="mt-2 text-gray-400">Live Events</p>
            </div>
            <div class="text-center">
                <div class="text-4xl font-black text-transparent bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text">20K+</div>
                <p class="mt-2 text-gray-400">Happy Users</p>
            </div>
            <div class="text-center">
                <div class="text-4xl font-black text-transparent bg-gradient-to-r from-pink-400 to-red-400 bg-clip-text">120+</div>
                <p class="mt-2 text-gray-400">Organizers</p>
            </div>
            <div class="text-center">
                <div class="text-4xl font-black text-transparent bg-gradient-to-r from-red-400 to-orange-400 bg-clip-text">50+</div>
                <p class="mt-2 text-gray-400">Cities Covered</p>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIALS SECTION - Static -->
<section class="bg-black py-28">
    <div class="px-6 mx-auto max-w-7xl">

        <!-- Section Header -->
        <div class="max-w-3xl mx-auto mb-16 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 mb-6 border rounded-full bg-indigo-500/10 border-indigo-500/20">
                <span class="text-indigo-400">❤️</span>
                <span class="text-sm font-medium text-indigo-300">Loved by Users</span>
            </div>
            <h2 class="mb-6 text-4xl font-black text-white md:text-5xl">
                What Our
                <span class="text-transparent bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text">
                    Community Says
                </span>
            </h2>
            <p class="text-xl text-gray-400">
                Real experiences from real event enthusiasts
            </p>
        </div>

        <!-- Testimonials Grid -->
        <div class="grid gap-8 md:grid-cols-3">

            <!-- Testimonial 1 -->
            <div class="relative group">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-2xl blur opacity-0 group-hover:opacity-20 transition duration-500"></div>
                <div class="relative p-8 border bg-gradient-to-br from-white/5 to-white/0 backdrop-blur-sm border-white/10 rounded-2xl">
                    <!-- Quote Icon -->
                    <div class="mb-4 text-6xl text-indigo-500/20">"</div>
                    <p class="mb-6 leading-relaxed text-gray-300">
                        EventHub has completely transformed how I discover events. The booking process is seamless, and I've attended some amazing concerts I would have otherwise missed!
                    </p>
                    <div class="flex items-center gap-4">
                        <div class="flex items-center justify-center w-12 h-12 text-xl rounded-full bg-gradient-to-br from-indigo-500 to-purple-500">
                            👩
                        </div>
                        <div>
                            <h4 class="font-semibold text-white">Priya Sharma</h4>
                            <div class="flex items-center gap-1 mt-1">
                                <span class="text-yellow-400">★</span>
                                <span class="text-yellow-400">★</span>
                                <span class="text-yellow-400">★</span>
                                <span class="text-yellow-400">★</span>
                                <span class="text-yellow-400">★</span>
                            </div>
                            <p class="text-sm text-gray-500">Attended 12+ events</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="relative group">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl blur opacity-0 group-hover:opacity-20 transition duration-500"></div>
                <div class="relative p-8 border bg-gradient-to-br from-white/5 to-white/0 backdrop-blur-sm border-white/10 rounded-2xl">
                    <!-- Quote Icon -->
                    <div class="mb-4 text-6xl text-purple-500/20">"</div>
                    <p class="mb-6 leading-relaxed text-gray-300">
                        As an event organizer, the platform provides everything I need. From ticket management to attendee communication - it's a game changer for my business.
                    </p>
                    <div class="flex items-center gap-4">
                        <div class="flex items-center justify-center w-12 h-12 text-xl rounded-full bg-gradient-to-br from-purple-500 to-pink-500">
                            👨
                        </div>
                        <div>
                            <h4 class="font-semibold text-white">Rahul Mehta</h4>
                            <div class="flex items-center gap-1 mt-1">
                                <span class="text-yellow-400">★</span>
                                <span class="text-yellow-400">★</span>
                                <span class="text-yellow-400">★</span>
                                <span class="text-yellow-400">★</span>
                                <span class="text-yellow-400">★</span>
                            </div>
                            <p class="text-sm text-gray-500">Event Organizer</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="relative group">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-pink-500 to-red-500 rounded-2xl blur opacity-0 group-hover:opacity-20 transition duration-500"></div>
                <div class="relative p-8 border bg-gradient-to-br from-white/5 to-white/0 backdrop-blur-sm border-white/10 rounded-2xl">
                    <!-- Quote Icon -->
                    <div class="mb-4 text-6xl text-pink-500/20">"</div>
                    <p class="mb-6 leading-relaxed text-gray-300">
                        The QR ticketing system is brilliant! No more lost tickets or long queues. Just scan and enter. Highly recommended for all event lovers!
                    </p>
                    <div class="flex items-center gap-4">
                        <div class="flex items-center justify-center w-12 h-12 text-xl rounded-full bg-gradient-to-br from-pink-500 to-red-500">
                            🧑
                        </div>
                        <div>
                            <h4 class="font-semibold text-white">Aditya Kumar</h4>
                            <div class="flex items-center gap-1 mt-1">
                                <span class="text-yellow-400">★</span>
                                <span class="text-yellow-400">★</span>
                                <span class="text-yellow-400">★</span>
                                <span class="text-yellow-400">★</span>
                                <span class="text-yellow-400">★</span>
                            </div>
                            <p class="text-sm text-gray-500">Tech Enthusiast</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rating Summary -->
        <div class="mt-16 text-center">
            <div class="inline-flex items-center gap-2 px-6 py-3 border rounded-full bg-white/5 backdrop-blur-sm border-white/10">
                <div class="flex items-center gap-1">
                    <span class="text-yellow-400">★</span>
                    <span class="text-yellow-400">★</span>
                    <span class="text-yellow-400">★</span>
                    <span class="text-yellow-400">★</span>
                    <span class="text-yellow-400">★</span>
                </div>
                <span class="ml-2 font-semibold text-white">4.9</span>
                <span class="text-gray-400">out of 5</span>
                <span class="w-px h-4 mx-3 bg-white/20"></span>
                <span class="text-gray-400">Based on 2,500+ reviews</span>
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS - Static Steps Section -->
<section class="py-28 bg-gradient-to-b from-black to-[#0B1120]">
    <div class="px-6 mx-auto max-w-7xl">

        <!-- Section Header -->
        <div class="max-w-3xl mx-auto mb-16 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 mb-6 border rounded-full bg-indigo-500/10 border-indigo-500/20">
                <span class="text-indigo-400">📋</span>
                <span class="text-sm font-medium text-indigo-300">Simple Process</span>
            </div>
            <h2 class="mb-6 text-4xl font-black text-white md:text-5xl">
                How
                <span class="text-transparent bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text">
                    EventHub Works
                </span>
            </h2>
            <p class="text-xl text-gray-400">
                Book your next experience in four simple steps
            </p>
        </div>

        <!-- Steps -->
        <div class="grid gap-8 md:grid-cols-4">

            <!-- Step 1 -->
            <div class="text-center group">
                <div class="relative mb-6">
                    <div class="flex items-center justify-center w-20 h-20 mx-auto text-3xl transition-transform duration-300 shadow-lg bg-gradient-to-br from-indigo-500 to-purple-500 rounded-2xl group-hover:scale-110">
                        1️⃣
                    </div>
                    <!-- Connector line (hidden on mobile) -->
                    <div class="hidden md:block absolute top-10 left-[60%] w-full h-0.5 bg-gradient-to-r from-indigo-500/50 to-transparent"></div>
                </div>
                <h3 class="mb-3 text-xl font-bold text-white">Discover Events</h3>
                <p class="text-gray-400">
                    Browse through hundreds of events in your city
                </p>
            </div>

            <!-- Step 2 -->
            <div class="text-center group">
                <div class="relative mb-6">
                    <div class="flex items-center justify-center w-20 h-20 mx-auto text-3xl transition-transform duration-300 shadow-lg bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl group-hover:scale-110">
                        2️⃣
                    </div>
                    <div class="hidden md:block absolute top-10 left-[60%] w-full h-0.5 bg-gradient-to-r from-purple-500/50 to-transparent"></div>
                </div>
                <h3 class="mb-3 text-xl font-bold text-white">Choose Your Ticket</h3>
                <p class="text-gray-400">
                    Select your preferred ticket type and quantity
                </p>
            </div>

            <!-- Step 3 -->
            <div class="text-center group">
                <div class="relative mb-6">
                    <div class="flex items-center justify-center w-20 h-20 mx-auto text-3xl transition-transform duration-300 shadow-lg bg-gradient-to-br from-pink-500 to-red-500 rounded-2xl group-hover:scale-110">
                        3️⃣
                    </div>
                    <div class="hidden md:block absolute top-10 left-[60%] w-full h-0.5 bg-gradient-to-r from-pink-500/50 to-transparent"></div>
                </div>
                <h3 class="mb-3 text-xl font-bold text-white">Secure Payment</h3>
                <p class="text-gray-400">
                    Pay safely using your preferred payment method
                </p>
            </div>

            <!-- Step 4 -->
            <div class="text-center group">
                <div class="mb-6">
                    <div class="flex items-center justify-center w-20 h-20 mx-auto text-3xl transition-transform duration-300 shadow-lg bg-gradient-to-br from-red-500 to-orange-500 rounded-2xl group-hover:scale-110">
                        4️⃣
                    </div>
                </div>
                <h3 class="mb-3 text-xl font-bold text-white">Enjoy the Event</h3>
                <p class="text-gray-400">
                    Receive QR ticket and have a great experience!
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION - Enhanced -->
<section class="relative overflow-hidden py-28">
    <!-- Background -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-900/50 via-purple-900/50 to-pink-900/50"></div>
        <div class="absolute top-0 left-0 w-full h-full">
            <div class="absolute w-64 h-64 bg-indigo-600 rounded-full top-10 left-10 mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
            <div class="absolute w-64 h-64 delay-1000 bg-purple-600 rounded-full bottom-10 right-10 mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
        </div>
    </div>

    <div class="relative max-w-5xl px-6 mx-auto text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 mb-8 border rounded-full bg-white/10 backdrop-blur-sm border-white/20">
            <span>🚀</span>
            <span class="text-sm font-medium text-white">Limited Time Offer</span>
        </div>

        <h2 class="mb-6 text-4xl font-black text-white md:text-6xl">
            Ready to Experience the
            <span class="text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text">
                Future of Events?
            </span>
        </h2>

        <p class="max-w-2xl mx-auto mb-10 text-xl text-gray-300">
            Join thousands of users discovering unforgettable experiences.
            Your next great adventure starts here.
        </p>

        <div class="flex flex-wrap justify-center gap-4">
            <a href="/user/dashboard"
               class="px-10 py-5 font-bold text-white transition-all duration-300 shadow-2xl group bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl hover:scale-105 hover:shadow-indigo-500/50">
                Browse All Events
            </a>

            <a href="#"
               class="px-10 py-5 font-semibold text-white transition-all duration-300 border border-white/30 rounded-xl hover:bg-white/10 backdrop-blur-sm">
                Learn More
            </a>
        </div>

        <!-- Trust Badge -->
        <div class="flex items-center justify-center gap-2 mt-12 text-sm text-gray-400">
            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
            </svg>
            <span>No hidden fees • Instant confirmation • 24/7 support</span>
        </div>
    </div>
</section>

<style>
@keyframes gradient {
    0%, 100% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
}
.animate-gradient {
    background-size: 200% auto;
    animation: gradient 3s linear infinite;
}
.delay-1000 {
    animation-delay: 1s;
}
</style>

@endsection
