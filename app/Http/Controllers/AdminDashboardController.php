<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Event;
use App\Models\Booking;
use App\Models\OrganizerRequest;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // STATS
        $totalUsers =
            User::where('role', 'user')->count();

        $totalOrganizers =
            User::where('role', 'organizer')->count();

        $totalEvents =
            Event::count();

        $totalBookings =
            Booking::count();

        $totalRevenue =
            Booking::sum('total_price');

        // RECENT USERS
        $recentUsers =
            User::latest()
                ->take(5)
                ->get();

        // RECENT EVENTS
        $recentEvents =
            Event::latest()
                ->take(5)
                ->get();

        // ORGANIZER REQUESTS
        $organizerRequests =
            OrganizerRequest::latest()->get();

        $allUsers =
User::latest()->get();

//events controlling
$allEvents =
Event::latest()->get();

$recentEvents =
    Event::latest()->take(5)->get();



        return view('admin.dashboard', compact(

            'totalUsers',
            'totalOrganizers',
            'totalEvents',
            'totalBookings',
            'totalRevenue',

            'recentUsers',
            'recentEvents',

            'organizerRequests',
            'allUsers',
            'allEvents',

        ));
    }

    public function approve($id)
{
$request =
OrganizerRequest::findOrFail($id);

// UPDATE USER ROLE
$user =
    User::find($request->user_id);

if($user)
{
    $user->role = 'organizer';

    $user->save();
}

// UPDATE REQUEST STATUS
$request->status = 'approved';

$request->save();

return back()->with(
    'success',
    'Organizer approved successfully!'
);


}

public function reject($id)
{
$request =
OrganizerRequest::findOrFail($id);


$request->status = 'rejected';

$request->save();

return back()->with(
    'success',
    'Organizer request rejected.'
);


}


public function deleteUser($id)
{
$user = User::findOrFail($id);

// PREVENT ADMIN DELETE
if($user->role == 'admin')
{
    return back()->with(
        'error',
        'Admin cannot be deleted.'
    );
}

$user->delete();

return back()->with(
    'success',
    'User deleted successfully.'
);


}

public function deleteEvent($id)
{
$event = Event::findOrFail($id);


$event->delete();

return back()->with(
    'success',
    'Event deleted successfully.'
);


}

public function closeBooking($id)
{
$event = Event::findOrFail($id);


$event->status = 'closed';

$event->save();

return back()->with(
    'success',
    'Bookings closed successfully.'
);


}

public function openBooking($id)
{
$event = Event::findOrFail($id);


$event->status = 'active';

$event->save();

return back()->with(
    'success',
    'Bookings reopened successfully.'
);


}



}
