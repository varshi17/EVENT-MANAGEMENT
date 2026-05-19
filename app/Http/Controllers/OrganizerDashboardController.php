<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;

class OrganizerDashboardController extends Controller
{
    public function index()
{
    $totalEvents = Event::count();

    $totalBookings = Booking::count();

    $totalRevenue = Booking::sum('total_price');

    $monthlyBookings = Booking::selectRaw(
        'MONTH(created_at) as month,
         COUNT(*) as total'
    )
    ->groupBy('month')
    ->pluck('total')
    ->toArray();

    $monthlyRevenue = Booking::selectRaw(
        'MONTH(created_at) as month,
         SUM(total_price) as total'
    )
    ->groupBy('month')
    ->pluck('total')
    ->toArray();

    $topEvent = Event::withCount('bookings')
        ->orderBy('bookings_count', 'desc')
        ->first();

    $events = Event::latest()->get();

    return view('organizer.dashboard', [
        'totalEvents' => $totalEvents,
        'totalBookings' => $totalBookings,
        'totalRevenue' => $totalRevenue,
        'monthlyBookings' => $monthlyBookings,
        'monthlyRevenue' => $monthlyRevenue,
        'topEvent' => $topEvent,
        'events' => $events,
    ]);
}
}

// namespace App\Http\Controllers;

// use App\Models\Booking;
// use App\Models\Event;

// class OrganizerDashboardController extends Controller
// {
//     public function index()
//     {
//         // Total bookings
//         $totalBookings = Booking::count();

//         // Total revenue
//         $totalRevenue =
//             Booking::sum('total_price');

//         // Monthly bookings
//         $monthlyBookings = Booking::selectRaw(
//             'MONTH(created_at) as month,
//              COUNT(*) as total'
//         )
//         ->groupBy('month')
//         ->pluck('total');

//         // Monthly revenue
//         $monthlyRevenue = Booking::selectRaw(
//             'MONTH(created_at) as month,
//              SUM(total_price) as total'
//         )
//         ->groupBy('month')
//         ->pluck('total');

//         return view('organizer.dashboard',
//             compact(
//                 'totalEvents',
//                 'totalBookings',
//                 'totalRevenue',
//                 'monthlyBookings',
//                 'monthlyRevenue'
//             )
//         );
//     }
// }

