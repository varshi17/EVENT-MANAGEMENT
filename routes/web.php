<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\OrganizerDashboardController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\OrganizerRequestController;
use App\Http\Controllers\AdminDashboardController;

Route::get('/', function () {
    return view('home');
});
/*
|--------------------------------------------------------------------------
| Dashboard Redirect
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    if(auth()->user()->role == 'organizer')
    {
        return redirect()->route('organizer.dashboard');
    }

    return redirect()->route('user.dashboard');

})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Organizer Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/organizer/dashboard', [EventController::class, 'organizerDashboard'])
    ->middleware('auth')
    ->name('organizer.dashboard');

/*
|--------------------------------------------------------------------------
| User Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/user/dashboard', [EventController::class, 'userDashboard'])
    ->middleware('auth')
    ->name('user.dashboard');

/*
|--------------------------------------------------------------------------
| Event Routes
|--------------------------------------------------------------------------
*/

Route::get('/events/create', [EventController::class, 'create'])
    ->middleware('auth')
    ->name('events.create');

Route::post('/events/store', [EventController::class, 'store'])
    ->middleware('auth')
    ->name('events.store');

Route::get('/events/{event}', [EventController::class, 'show'])
    ->middleware('auth')
    ->name('events.show');

Route::get('/events/{event}/edit', [EventController::class, 'edit'])
    ->middleware('auth')
    ->name('events.edit');

Route::put('/events/{event}', [EventController::class, 'update'])
    ->middleware('auth')
    ->name('events.update');

Route::delete('/events/{event}', [EventController::class, 'destroy'])
    ->middleware('auth')
    ->name('events.destroy');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::post('/book/{event}', [BookingController::class, 'store'])
    ->middleware('auth')
    ->name('book.event');
Route::get('/my-bookings', [BookingController::class, 'myBookings'])
    ->middleware('auth')
    ->name('my.bookings');

Route::get('/organizer/bookings', [BookingController::class, 'organizerBookings'])
    ->middleware('auth')
    ->name('organizer.bookings');

Route::get('/ticket/{booking}', [BookingController::class, 'ticket'])
    ->middleware('auth')
    ->name('ticket.show');

Route::get('/search-events', [EventController::class, 'searchPage'])
    ->middleware('auth')
    ->name('search.events');

Route::post('/book/{id}',
    [BookingController::class, 'book']
);



// Route::post('/become-organizer',
//     [OrganizerRequestController::class, 'store']
// )->name('become.organizer');

// Route::get('/user/become-organizer', function () {
//     return view('user.become-organizer');
// })->name('user.become.organizer.page');
// Route::get('/user/become-organizer',
//     [OrganizerRequestController::class, 'create']
// )->name('user.become.organizer.page');


Route::get('/user/become-organizer',
    [OrganizerRequestController::class, 'create']
)->name('user.become.organizer.page');

Route::post('/become-organizer',
    [OrganizerRequestController::class, 'store']
)->name('become.organizer');


Route::get('/profile', function () {
    return view('profile.show');
})->name('profile.show');

// Route::get('/organizer/dashboard',
//     [OrganizerDashboardController::class, 'index']
// );


//profile update route
Route::middleware('auth')->group(function () {

    Route::get('/profile',
        [ProfileController::class, 'show']
    )->name('profile.show');

    Route::post('/profile/update',
        [ProfileController::class, 'updateProfile']
    )->name('profile.update');

    Route::post('/profile/password',
        [ProfileController::class, 'updatePassword']
    )->name('password.update');

});

Route::post('/seat/book/{seatId}',
    [BookingController::class, 'bookSeat']
)->name('seat.book');

Route::post('/events/store',
[EventController::class, 'store']);


//admin dashboard route

Route::get('/admin/dashboard',
[AdminDashboardController::class, 'index']
)->name('admin.dashboard');

Route::get('/admin/approve/{id}',
[AdminDashboardController::class, 'approve']);

Route::get('/admin/reject/{id}',
[AdminDashboardController::class, 'reject']);

Route::delete('/admin/users/delete/{id}',
[AdminDashboardController::class, 'deleteUser']
)->name('admin.delete.user');

Route::delete('/admin/events/delete/{id}',
[AdminDashboardController::class, 'deleteEvent']
)->name('admin.delete.event');

Route::get('/admin/events/close/{id}',
[AdminDashboardController::class, 'closeBooking']
)->name('admin.close.booking');

Route::get('/admin/events/open/{id}',
[AdminDashboardController::class, 'openBooking']
)->name('admin.open.booking');


require __DIR__.'/auth.php';
