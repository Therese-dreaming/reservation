<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\IOSAController;
use App\Http\Controllers\Create_VenueController;
use App\Http\Controllers\InquirerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\User_ReservationController;
use App\Http\Controllers\IosaDashboardController;
use App\Http\Controllers\VenueDashboardController;
use App\Http\Controllers\VenueCalendarController;
use App\Http\Middleware\AuthMiddleware;

// ========================================
// AUTHENTICATION ROUTES
// ========================================
Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');

//Upcoming Events
Route::get('/user/events', function () {
    return view('user.user_events');
})->name('user.events');

//User History
Route::get('/user/history', [App\Http\Controllers\UserHistoryController::class, 'index'])->name('user.history');
Route::get('/reservation/history', [App\Http\Controllers\UserHistoryController::class, 'index'])->name('reservation.history'); // Add this route to handle the URL you're accessing

// Route for getting reservation details
Route::get('/user/reservation/{id}/details', [App\Http\Controllers\UserHistoryController::class, 'getReservation']);

// API route for user reservation details
Route::get('/api/user/reservations/{id}', [App\Http\Controllers\UserHistoryController::class, 'getReservation']);

//User Reservation
Route::get('/user/reservation', [App\Http\Controllers\UserController::class, 'showReservation'])->name('user.reservation');

//User Management settings
Route::get('/user/settings', function () {
    return view('user.user_settings');
})->name('user.settings');

// IOSA Routes
//IOSA Dashboard
Route::get('/iosa/dashboard', [App\Http\Controllers\IOSAController::class, 'dashboard'])->name('iosa.dashboard');

//IOSA Calendar
Route::get('/iosa/calendar', [App\Http\Controllers\IosaCalendarController::class, 'index'])->name('iosa.calendar');
Route::get('/api/iosa/reservations', [App\Http\Controllers\IosaCalendarController::class, 'getReservations']);
Route::post('/api/iosa/reservations/{id}/status', [App\Http\Controllers\IosaCalendarController::class, 'updateStatus']);

// GSU Routes
//GSU Calendar
Route::get('/gsu/calendar', [App\Http\Controllers\GSUCalendarController::class, 'index'])->name('gsu.calendar');
Route::get('/api/gsu/reservations', [App\Http\Controllers\GSUCalendarController::class, 'getReservations']);
Route::post('/api/gsu/reservations/{id}/status', [App\Http\Controllers\GSUCalendarController::class, 'updateStatus']);

//GSU Dashboard
Route::get('/gsu/dashboard', function () {
    return view('gsu.gsu_dashboard');
})->name('gsu.dashboard');

//DRJavier Routes
// Replace this route
Route::get('/drjavier/approval', function () {
    return view('drjavier.dr_approval');
})->name('drjavier.approval');

// With this route
Route::get('/drjavier/approval', [App\Http\Controllers\DrJavierDashboardController::class, 'approval'])->name('drjavier.approval');

// Add these new routes for Dr. Javier Calendar
Route::get('/drjavier/calendar', [App\Http\Controllers\DrJavierCalendarController::class, 'index'])->name('drjavier.calendar');
Route::get('/drjavier/calendar/events', [App\Http\Controllers\DrJavierCalendarController::class, 'getReservations']);




// Venue Routes
//Venue Dashboard
Route::get('/venue/dashboard', [App\Http\Controllers\VenueDashboardController::class, 'index'])->name('venue.dashboard');


//Venue Calendar
// Replace this route
// Route::get('/venue/calendar', function () {
//     return view('venue.venue_calendar');
// })->name('venue.calendar');

// With this route
Route::get('/venue/calendar', [VenueCalendarController::class, 'index'])->name('venue.calendar');
Route::get('/api/venue/reservations', [VenueCalendarController::class, 'getReservations']);
Route::post('/api/venue/reservations', [VenueCalendarController::class, 'store']);
Route::put('/api/venue/reservations/{id}', [VenueCalendarController::class, 'update']);
Route::delete('/api/venue/reservations/{id}', [VenueCalendarController::class, 'destroy']);

//Venue Management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');

//Venue Request
Route::get('/venue/requests', [App\Http\Controllers\VenueRecentController::class, 'index'])->name('venue.request');
Route::get('/venue/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails'])->name('venue.requester.details');
Route::post('/venue/requests/filter', [App\Http\Controllers\VenueRecentController::class, 'getFilteredRequests'])->name('venue.requests.filter');
Route::post('/venue/requests/{id}/status', [App\Http\Controllers\VenueRecentController::class, 'updateRequestStatus'])->name('venue.requests.status');
Route::delete('/venue/requests/{id}', [App\Http\Controllers\VenueRecentController::class, 'deleteRequest'])->name('venue.requests.delete');

// API route for requester details
Route::get('/api/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails']);

//Venue Settings
// Add these routes to your web.php file if they're not already there
Route::get('/venue/settings', [App\Http\Controllers\Add_InquirerController::class, 'index'])->name('venue.settings');
Route::post('/inquirers', [App\Http\Controllers\Add_InquirerController::class, 'store'])->name('inquirers.store');
Route::get('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'show'])->name('inquirers.show');
Route::put('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'update'])->name('inquirers.update');
Route::delete('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'destroy'])->name('inquirers.destroy');

//Venue Login
// Add these routes for authentication
Route::get('/venue/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('venue.login');
// Change this line
//Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');  // Changed from login.submit to login

// To this
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.submit');
Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

//Venue Signup
Route::get('/venue/signup', function () {
    return view('venue.venue_signup');
})->name('venue.signup');

// Add these routes for venue management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');
Route::get('/venues', [App\Http\Controllers\Create_VenueController::class, 'index']);
Route::post('/venues', [App\Http\Controllers\Create_VenueController::class, 'store']);
Route::get('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'show']);
Route::put('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'update']);
Route::delete('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'destroy']);

// Add this route for reservation creation
Route::post('/reservation/create', [App\Http\Controllers\ReservationController::class, 'create']);

// Temporary debug route - remove after debugging
Route::get('/debug-inquirer/{email}', function($email) {
    $inquirer = \App\Models\Inquirer::where('email', $email)->first();
    if ($inquirer) {
        return [
            'found' => true,
            'first_name' => $inquirer->first_name,
            'last_name' => $inquirer->last_name,
            'email' => $inquirer->email,
            'password_length' => strlen($inquirer->password)
        ];
    }
    return ['found' => false];
});

// User Reservation Routes
Route::get('/reservation', [User_ReservationController::class, 'index'])->name('user.reservation');
Route::post('/reservation/create', [User_ReservationController::class, 'create']);
// This route was removed to avoid conflicts with the UserHistoryController route

// IOSA Dashboard Routes
Route::get('/iosa/dashboard', [IosaDashboardController::class, 'index'])->name('iosa.dashboard');
Route::get('/iosa/calendar', [IosaDashboardController::class, 'calendar'])->name('iosa.calendar');
Route::get('/api/iosa/calendar-events', [ReservationController::class, 'getCalendarEvents']);


// API Routes
Route::get('/api/venues', [Create_VenueController::class, 'index']);
Route::get('/api/reservations', [IosaDashboardController::class, 'getReservations']);
Route::get('/api/reservations/{id}', [IosaDashboardController::class, 'getReservation']);
Route::post('/api/reservations/{id}/status', [IosaDashboardController::class, 'updateStatus']);
// API routes for IOSA
Route::get('/api/iosa/reservations/{id}', [App\Http\Controllers\IosaDashboardController::class, 'getReservation']);
Route::post('/api/iosa/reservations/{id}/status', [App\Http\Controllers\IosaDashboardController::class, 'updateStatus']);

// Add this route for reservation deletion if it's not already there
Route::delete('/api/iosa/reservations/{id}/delete', [App\Http\Controllers\IosaDashboardController::class, 'deleteReservation']);

// API route for user reservation calendar
Route::get('/api/user/reservations', [App\Http\Controllers\User_ReservationController::class, 'getReservations']);
// Remove this closure-based route if it exists:
 // Route::get('/venue/dashboard', function () {
 //     return view('venue.venue_dashboard');
 // })->name('venue.dashboard');

// Keep only this controller-based route:
Route::get('/venue/dashboard', [VenueDashboardController::class, 'index'])->name('venue.dashboard');
Route::post('/venue/request', [VenueDashboardController::class, 'store'])->name('venue.request.store');

// API routes for venue dashboard
Route::get('/venue/reservation/{id}', [VenueDashboardController::class, 'getReservation']);
Route::post('/venue/reservation/{id}/status', [VenueDashboardController::class, 'updateReservationStatus']);

//Venue Signup - Display Form
Route::get('/signup', function () {
    return view('venue.venue_signup');
})->name('signup');

// Venue Signup - Handle Form Submission (Add this route)
Route::post('/signup', [App\Http\Controllers\AuthController::class, 'signup'])->name('signup.submit');


// Venue Routes
//Venue Dashboard
Route::get('/venue/dashboard', [App\Http\Controllers\VenueDashboardController::class, 'index'])->name('venue.dashboard');

//Venue Calendar
// Replace this route
// Route::get('/venue/calendar', function () {
//     return view('venue.venue_calendar');
// })->name('venue.calendar');

// With this route
Route::get('/venue/calendar', [VenueCalendarController::class, 'index'])->name('venue.calendar');
Route::get('/api/venue/reservations', [VenueCalendarController::class, 'getReservations']);
Route::post('/api/venue/reservations', [VenueCalendarController::class, 'store']);
Route::put('/api/venue/reservations/{id}', [VenueCalendarController::class, 'update']);
Route::delete('/api/venue/reservations/{id}', [VenueCalendarController::class, 'destroy']);

//Venue Management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');

//Venue Request
Route::get('/venue/requests', [App\Http\Controllers\VenueRecentController::class, 'index'])->name('venue.request');
Route::get('/venue/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails'])->name('venue.requester.details');
Route::post('/venue/requests/filter', [App\Http\Controllers\VenueRecentController::class, 'getFilteredRequests'])->name('venue.requests.filter');
Route::post('/venue/requests/{id}/status', [App\Http\Controllers\VenueRecentController::class, 'updateRequestStatus'])->name('venue.requests.status');
Route::delete('/venue/requests/{id}', [App\Http\Controllers\VenueRecentController::class, 'deleteRequest'])->name('venue.requests.delete');

// API route for requester details
Route::get('/api/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails']);

//Venue Settings
// Add these routes to your web.php file if they're not already there
Route::get('/venue/settings', [App\Http\Controllers\Add_InquirerController::class, 'index'])->name('venue.settings');
Route::post('/inquirers', [App\Http\Controllers\Add_InquirerController::class, 'store'])->name('inquirers.store');
Route::get('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'show'])->name('inquirers.show');
Route::put('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'update'])->name('inquirers.update');
Route::delete('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'destroy'])->name('inquirers.destroy');

//Venue Login
// Add these routes for authentication
Route::get('/venue/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('venue.login');
// Change this line
//Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');  // Changed from login.submit to login

// To this
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.submit');
Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

//Venue Signup
Route::get('/venue/signup', function () {
    return view('venue.venue_signup');
})->name('venue.signup');

// Add these routes for venue management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');
Route::get('/venues', [App\Http\Controllers\Create_VenueController::class, 'index']);
Route::post('/venues', [App\Http\Controllers\Create_VenueController::class, 'store']);
Route::get('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'show']);
Route::put('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'update']);
Route::delete('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'destroy']);

// Add this route for reservation creation
Route::post('/reservation/create', [App\Http\Controllers\ReservationController::class, 'create']);

// Temporary debug route - remove after debugging
Route::get('/debug-inquirer/{email}', function($email) {
    $inquirer = \App\Models\Inquirer::where('email', $email)->first();
    if ($inquirer) {
        return [
            'found' => true,
            'first_name' => $inquirer->first_name,
            'last_name' => $inquirer->last_name,
            'email' => $inquirer->email,
            'password_length' => strlen($inquirer->password)
        ];
    }
    return ['found' => false];
});

// User Reservation Routes
Route::get('/reservation', [User_ReservationController::class, 'index'])->name('user.reservation');
Route::post('/reservation/create', [User_ReservationController::class, 'create']);
// This route was removed to avoid conflicts with the UserHistoryController route
 
// IOSA Dashboard Routes
Route::get('/iosa/dashboard', [IosaDashboardController::class, 'index'])->name('iosa.dashboard');
Route::get('/iosa/calendar', [IosaDashboardController::class, 'calendar'])->name('iosa.calendar');
Route::get('/api/iosa/calendar-events', [ReservationController::class, 'getCalendarEvents']);


// API Routes
Route::get('/api/venues', [Create_VenueController::class, 'index']);
Route::get('/api/reservations', [IosaDashboardController::class, 'getReservations']);
Route::get('/api/reservations/{id}', [IosaDashboardController::class, 'getReservation']);
Route::post('/api/reservations/{id}/status', [IosaDashboardController::class, 'updateStatus']);
// API routes for IOSA
Route::get('/api/iosa/reservations/{id}', [App\Http\Controllers\IosaDashboardController::class, 'getReservation']);
Route::post('/api/iosa/reservations/{id}/status', [App\Http\Controllers\IosaDashboardController::class, 'updateStatus']);

// Add this route for reservation deletion if it's not already there
Route::delete('/api/iosa/reservations/{id}/delete', [App\Http\Controllers\IosaDashboardController::class, 'deleteReservation']);

// API route for user reservation calendar
Route::get('/api/user/reservations', [App\Http\Controllers\User_ReservationController::class, 'getReservations']);
// Remove this closure-based route if it exists:
 // Route::get('/venue/dashboard', function () {
 //     return view('venue.venue_dashboard');
 // })->name('venue.dashboard');

// Keep only this controller-based route:
Route::get('/venue/dashboard', [VenueDashboardController::class, 'index'])->name('venue.dashboard');
Route::post('/venue/request', [VenueDashboardController::class, 'store'])->name('venue.request.store');

// API routes for venue dashboard
Route::get('/venue/reservation/{id}', [VenueDashboardController::class, 'getReservation']);
Route::post('/venue/reservation/{id}/status', [VenueDashboardController::class, 'updateReservationStatus']);

//Venue Signup - Display Form
Route::get('/signup', function () {
    return view('venue.venue_signup');
})->name('signup');

// Venue Signup - Handle Form Submission (Add this route)
Route::post('/signup', [App\Http\Controllers\AuthController::class, 'signup'])->name('signup.submit');


// Venue Routes
//Venue Dashboard
Route::get('/venue/dashboard', [App\Http\Controllers\VenueDashboardController::class, 'index'])->name('venue.dashboard');

//Venue Calendar
// Replace this route
// Route::get('/venue/calendar', function () {
//     return view('venue.venue_calendar');
// })->name('venue.calendar');

// With this route
Route::get('/venue/calendar', [VenueCalendarController::class, 'index'])->name('venue.calendar');
Route::get('/api/venue/reservations', [VenueCalendarController::class, 'getReservations']);
Route::post('/api/venue/reservations', [VenueCalendarController::class, 'store']);
Route::put('/api/venue/reservations/{id}', [VenueCalendarController::class, 'update']);
Route::delete('/api/venue/reservations/{id}', [VenueCalendarController::class, 'destroy']);

//Venue Management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');

//Venue Request
Route::get('/venue/requests', [App\Http\Controllers\VenueRecentController::class, 'index'])->name('venue.request');
Route::get('/venue/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails'])->name('venue.requester.details');
Route::post('/venue/requests/filter', [App\Http\Controllers\VenueRecentController::class, 'getFilteredRequests'])->name('venue.requests.filter');
Route::post('/venue/requests/{id}/status', [App\Http\Controllers\VenueRecentController::class, 'updateRequestStatus'])->name('venue.requests.status');
Route::delete('/venue/requests/{id}', [App\Http\Controllers\VenueRecentController::class, 'deleteRequest'])->name('venue.requests.delete');

// API route for requester details
Route::get('/api/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails']);

//Venue Settings
// Add these routes to your web.php file if they're not already there
Route::get('/venue/settings', [App\Http\Controllers\Add_InquirerController::class, 'index'])->name('venue.settings');
Route::post('/inquirers', [App\Http\Controllers\Add_InquirerController::class, 'store'])->name('inquirers.store');
Route::get('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'show'])->name('inquirers.show');
Route::put('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'update'])->name('inquirers.update');
Route::delete('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'destroy'])->name('inquirers.destroy');

Route::put('/reservation/update/{id}', [App\Http\Controllers\User_ReservationController::class, 'update'])->name('reservation.update');

//Venue Login
// Add these routes for authentication
Route::get('/venue/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('venue.login');
// Change this line
//Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');  // Changed from login.submit to login

// To this
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.submit');
Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

//Venue Signup
Route::get('/venue/signup', function () {
    return view('venue.venue_signup');
})->name('venue.signup');

// Add these routes for venue management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');
Route::get('/venues', [App\Http\Controllers\Create_VenueController::class, 'index']);
Route::post('/venues', [App\Http\Controllers\Create_VenueController::class, 'store']);
Route::get('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'show']);
Route::put('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'update']);
Route::delete('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'destroy']);

// Add this route for reservation creation
Route::post('/reservation/create', [App\Http\Controllers\ReservationController::class, 'create']);

// Temporary debug route - remove after debugging
Route::get('/debug-inquirer/{email}', function($email) {
    $inquirer = \App\Models\Inquirer::where('email', $email)->first();
    if ($inquirer) {
        return [
            'found' => true,
            'first_name' => $inquirer->first_name,
            'last_name' => $inquirer->last_name,
            'email' => $inquirer->email,
            'password_length' => strlen($inquirer->password)
        ];
    }
    return ['found' => false];
});

// User Reservation Routes
Route::get('/reservation', [User_ReservationController::class, 'index'])->name('user.reservation');
Route::post('/reservation/create', [User_ReservationController::class, 'create']);
// This route was removed to avoid conflicts with the UserHistoryController route

// IOSA Dashboard Routes
Route::get('/iosa/dashboard', [IosaDashboardController::class, 'index'])->name('iosa.dashboard');
Route::get('/iosa/calendar', [IosaDashboardController::class, 'calendar'])->name('iosa.calendar');
Route::get('/api/iosa/calendar-events', [ReservationController::class, 'getCalendarEvents']);


// API Routes
Route::get('/api/venues', [Create_VenueController::class, 'index']);
Route::get('/api/reservations', [IosaDashboardController::class, 'getReservations']);
Route::get('/api/reservations/{id}', [IosaDashboardController::class, 'getReservation']);
Route::post('/api/reservations/{id}/status', [IosaDashboardController::class, 'updateStatus']);
// API routes for IOSA
Route::get('/api/iosa/reservations/{id}', [App\Http\Controllers\IosaDashboardController::class, 'getReservation']);
Route::post('/api/iosa/reservations/{id}/status', [App\Http\Controllers\IosaDashboardController::class, 'updateStatus']);

// Add this route for reservation deletion if it's not already there
Route::delete('/api/iosa/reservations/{id}/delete', [App\Http\Controllers\IosaDashboardController::class, 'deleteReservation']);

// API route for user reservation calendar
Route::get('/api/user/reservations', [App\Http\Controllers\User_ReservationController::class, 'getReservations']);
// Remove this closure-based route if it exists:
 // Route::get('/venue/dashboard', function () {
 //     return view('venue.venue_dashboard');
 // })->name('venue.dashboard');

// Keep only this controller-based route:
Route::get('/venue/dashboard', [VenueDashboardController::class, 'index'])->name('venue.dashboard');
Route::post('/venue/request', [VenueDashboardController::class, 'store'])->name('venue.request.store');

// API routes for venue dashboard
Route::get('/venue/reservation/{id}', [VenueDashboardController::class, 'getReservation']);
Route::post('/venue/reservation/{id}/status', [VenueDashboardController::class, 'updateReservationStatus']);

//Venue Signup - Display Form
Route::get('/signup', function () {
    return view('venue.venue_signup');
})->name('signup');

// Venue Signup - Handle Form Submission (Add this route)
Route::post('/signup', [App\Http\Controllers\AuthController::class, 'signup'])->name('signup.submit');


// Venue Routes
//Venue Dashboard
Route::get('/venue/dashboard', [App\Http\Controllers\VenueDashboardController::class, 'index'])->name('venue.dashboard');

//Venue Calendar
// Replace this route
// Route::get('/venue/calendar', function () {
//     return view('venue.venue_calendar');
// })->name('venue.calendar');

// With this route
Route::get('/venue/calendar', [VenueCalendarController::class, 'index'])->name('venue.calendar');
Route::get('/api/venue/reservations', [VenueCalendarController::class, 'getReservations']);
Route::post('/api/venue/reservations', [VenueCalendarController::class, 'store']);
Route::put('/api/venue/reservations/{id}', [VenueCalendarController::class, 'update']);
Route::delete('/api/venue/reservations/{id}', [VenueCalendarController::class, 'destroy']);

//Venue Management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');

//Venue Request
Route::get('/venue/requests', [App\Http\Controllers\VenueRecentController::class, 'index'])->name('venue.request');
Route::get('/venue/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails'])->name('venue.requester.details');
Route::post('/venue/requests/filter', [App\Http\Controllers\VenueRecentController::class, 'getFilteredRequests'])->name('venue.requests.filter');
Route::post('/venue/requests/{id}/status', [App\Http\Controllers\VenueRecentController::class, 'updateRequestStatus'])->name('venue.requests.status');
Route::delete('/venue/requests/{id}', [App\Http\Controllers\VenueRecentController::class, 'deleteRequest'])->name('venue.requests.delete');

// API route for requester details
Route::get('/api/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails']);

//Venue Settings
// Add these routes to your web.php file if they're not already there
Route::get('/venue/settings', [App\Http\Controllers\Add_InquirerController::class, 'index'])->name('venue.settings');
Route::post('/inquirers', [App\Http\Controllers\Add_InquirerController::class, 'store'])->name('inquirers.store');
Route::get('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'show'])->name('inquirers.show');
Route::put('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'update'])->name('inquirers.update');
Route::delete('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'destroy'])->name('inquirers.destroy');

//Venue Login
// Add these routes for authentication
Route::get('/venue/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('venue.login');
// Change this line
//Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');  // Changed from login.submit to login

// To this
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.submit');
Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

//Venue Signup
Route::get('/venue/signup', function () {
    return view('venue.venue_signup');
})->name('venue.signup');

// Add these routes for venue management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');
Route::get('/venues', [App\Http\Controllers\Create_VenueController::class, 'index']);
Route::post('/venues', [App\Http\Controllers\Create_VenueController::class, 'store']);
Route::get('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'show']);
Route::put('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'update']);
Route::delete('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'destroy']);

// Add this route for reservation creation
Route::post('/reservation/create', [App\Http\Controllers\ReservationController::class, 'create']);

// Temporary debug route - remove after debugging
Route::get('/debug-inquirer/{email}', function($email) {
    $inquirer = \App\Models\Inquirer::where('email', $email)->first();
    if ($inquirer) {
        return [
            'found' => true,
            'first_name' => $inquirer->first_name,
            'last_name' => $inquirer->last_name,
            'email' => $inquirer->email,
            'password_length' => strlen($inquirer->password)
        ];
    }
    return ['found' => false];
});

// User Reservation Routes
Route::get('/reservation', [User_ReservationController::class, 'index'])->name('user.reservation');
Route::post('/reservation/create', [User_ReservationController::class, 'create']);
// This route was removed to avoid conflicts with the UserHistoryController route

// IOSA Dashboard Routes
Route::get('/iosa/dashboard', [IosaDashboardController::class, 'index'])->name('iosa.dashboard');
Route::get('/iosa/calendar', [IosaDashboardController::class, 'calendar'])->name('iosa.calendar');
Route::get('/api/iosa/calendar-events', [ReservationController::class, 'getCalendarEvents']);


// API Routes
Route::get('/api/venues', [Create_VenueController::class, 'index']);
Route::get('/api/reservations', [IosaDashboardController::class, 'getReservations']);
Route::get('/api/reservations/{id}', [IosaDashboardController::class, 'getReservation']);
Route::post('/api/reservations/{id}/status', [IosaDashboardController::class, 'updateStatus']);
// API routes for IOSA
Route::get('/api/iosa/reservations/{id}', [App\Http\Controllers\IosaDashboardController::class, 'getReservation']);
Route::post('/api/iosa/reservations/{id}/status', [App\Http\Controllers\IosaDashboardController::class, 'updateStatus']);

// Add this route for reservation deletion if it's not already there
Route::delete('/api/iosa/reservations/{id}/delete', [App\Http\Controllers\IosaDashboardController::class, 'deleteReservation']);

// API route for user reservation calendar
Route::get('/api/user/reservations', [App\Http\Controllers\User_ReservationController::class, 'getReservations']);
// Remove this closure-based route if it exists:
 // Route::get('/venue/dashboard', function () {
 //     return view('venue.venue_dashboard');
 // })->name('venue.dashboard');

// Keep only this controller-based route:
Route::get('/venue/dashboard', [VenueDashboardController::class, 'index'])->name('venue.dashboard');
Route::post('/venue/request', [VenueDashboardController::class, 'store'])->name('venue.request.store');

// API routes for venue dashboard
Route::get('/venue/reservation/{id}', [VenueDashboardController::class, 'getReservation']);
Route::post('/venue/reservation/{id}/status', [VenueDashboardController::class, 'updateReservationStatus']);

//Venue Signup - Display Form
Route::get('/signup', function () {
    return view('venue.venue_signup');
})->name('signup');

// Venue Signup - Handle Form Submission (Add this route)
Route::post('/signup', [App\Http\Controllers\AuthController::class, 'signup'])->name('signup.submit');


// Venue Routes
//Venue Dashboard
Route::get('/venue/dashboard', [App\Http\Controllers\VenueDashboardController::class, 'index'])->name('venue.dashboard');

//Venue Calendar
// Replace this route
// Route::get('/venue/calendar', function () {
//     return view('venue.venue_calendar');
// })->name('venue.calendar');

// With this route
Route::get('/venue/calendar', [VenueCalendarController::class, 'index'])->name('venue.calendar');
Route::get('/api/venue/reservations', [VenueCalendarController::class, 'getReservations']);
Route::post('/api/venue/reservations', [VenueCalendarController::class, 'store']);
Route::put('/api/venue/reservations/{id}', [VenueCalendarController::class, 'update']);
Route::delete('/api/venue/reservations/{id}', [VenueCalendarController::class, 'destroy']);

//Venue Management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');

//Venue Request
Route::get('/venue/requests', [App\Http\Controllers\VenueRecentController::class, 'index'])->name('venue.request');
Route::get('/venue/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails'])->name('venue.requester.details');
Route::post('/venue/requests/filter', [App\Http\Controllers\VenueRecentController::class, 'getFilteredRequests'])->name('venue.requests.filter');
Route::post('/venue/requests/{id}/status', [App\Http\Controllers\VenueRecentController::class, 'updateRequestStatus'])->name('venue.requests.status');
Route::delete('/venue/requests/{id}', [App\Http\Controllers\VenueRecentController::class, 'deleteRequest'])->name('venue.requests.delete');

// API route for requester details
Route::get('/api/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails']);

//Venue Settings
// Add these routes to your web.php file if they're not already there
Route::get('/venue/settings', [App\Http\Controllers\Add_InquirerController::class, 'index'])->name('venue.settings');
Route::post('/inquirers', [App\Http\Controllers\Add_InquirerController::class, 'store'])->name('inquirers.store');
Route::get('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'show'])->name('inquirers.show');
Route::put('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'update'])->name('inquirers.update');
Route::delete('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'destroy'])->name('inquirers.destroy');

//Venue Login
// Add these routes for authentication
Route::get('/venue/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('venue.login');
// Change this line
//Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');  // Changed from login.submit to login

// To this
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.submit');
Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

//Venue Signup
Route::get('/venue/signup', function () {
    return view('venue.venue_signup');
})->name('venue.signup');

// Add these routes for venue management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');
Route::get('/venues', [App\Http\Controllers\Create_VenueController::class, 'index']);
Route::post('/venues', [App\Http\Controllers\Create_VenueController::class, 'store']);
Route::get('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'show']);
Route::put('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'update']);
Route::delete('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'destroy']);

// Add this route for reservation creation
Route::post('/reservation/create', [App\Http\Controllers\ReservationController::class, 'create']);

// Temporary debug route - remove after debugging
Route::get('/debug-inquirer/{email}', function($email) {
    $inquirer = \App\Models\Inquirer::where('email', $email)->first();
    if ($inquirer) {
        return [
            'found' => true,
            'first_name' => $inquirer->first_name,
            'last_name' => $inquirer->last_name,
            'email' => $inquirer->email,
            'password_length' => strlen($inquirer->password)
        ];
    }
    return ['found' => false];
});

// User Reservation Routes
Route::get('/reservation', [User_ReservationController::class, 'index'])->name('user.reservation');
Route::post('/reservation/create', [User_ReservationController::class, 'create']);
// This route was removed to avoid conflicts with the UserHistoryController route

// IOSA Dashboard Routes
Route::get('/iosa/dashboard', [IosaDashboardController::class, 'index'])->name('iosa.dashboard');
Route::get('/iosa/calendar', [IosaDashboardController::class, 'calendar'])->name('iosa.calendar');
Route::get('/api/iosa/calendar-events', [ReservationController::class, 'getCalendarEvents']);


// API Routes
Route::get('/api/venues', [Create_VenueController::class, 'index']);
Route::get('/api/reservations', [IosaDashboardController::class, 'getReservations']);
Route::get('/api/reservations/{id}', [IosaDashboardController::class, 'getReservation']);
Route::post('/api/reservations/{id}/status', [IosaDashboardController::class, 'updateStatus']);
// API routes for IOSA
Route::get('/api/iosa/reservations/{id}', [App\Http\Controllers\IosaDashboardController::class, 'getReservation']);
Route::post('/api/iosa/reservations/{id}/status', [App\Http\Controllers\IosaDashboardController::class, 'updateStatus']);

// Add this route for reservation deletion if it's not already there
Route::delete('/api/iosa/reservations/{id}/delete', [App\Http\Controllers\IosaDashboardController::class, 'deleteReservation']);

// API route for user reservation calendar
Route::get('/api/user/reservations', [App\Http\Controllers\User_ReservationController::class, 'getReservations']);
// Remove this closure-based route if it exists:
 // Route::get('/venue/dashboard', function () {
 //     return view('venue.venue_dashboard');
 // })->name('venue.dashboard');

// Keep only this controller-based route:
Route::get('/venue/dashboard', [VenueDashboardController::class, 'index'])->name('venue.dashboard');
Route::post('/venue/request', [VenueDashboardController::class, 'store'])->name('venue.request.store');

// API routes for venue dashboard
Route::get('/venue/reservation/{id}', [VenueDashboardController::class, 'getReservation']);
Route::post('/venue/reservation/{id}/status', [VenueDashboardController::class, 'updateReservationStatus']);

//Venue Signup - Display Form
Route::get('/signup', function () {
    return view('venue.venue_signup');
})->name('signup');

// Venue Signup - Handle Form Submission (Add this route)
Route::post('/signup', [App\Http\Controllers\AuthController::class, 'signup'])->name('signup.submit');


// Venue Routes
//Venue Dashboard
Route::get('/venue/dashboard', [App\Http\Controllers\VenueDashboardController::class, 'index'])->name('venue.dashboard');

//Venue Calendar
// Replace this route
// Route::get('/venue/calendar', function () {
//     return view('venue.venue_calendar');
// })->name('venue.calendar');

// With this route
Route::get('/venue/calendar', [VenueCalendarController::class, 'index'])->name('venue.calendar');
Route::get('/api/venue/reservations', [VenueCalendarController::class, 'getReservations']);
Route::post('/api/venue/reservations', [VenueCalendarController::class, 'store']);
Route::put('/api/venue/reservations/{id}', [VenueCalendarController::class, 'update']);
Route::delete('/api/venue/reservations/{id}', [VenueCalendarController::class, 'destroy']);

//Venue Management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');

//Venue Request
Route::get('/venue/requests', [App\Http\Controllers\VenueRecentController::class, 'index'])->name('venue.request');
Route::get('/venue/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails'])->name('venue.requester.details');
Route::post('/venue/requests/filter', [App\Http\Controllers\VenueRecentController::class, 'getFilteredRequests'])->name('venue.requests.filter');
Route::post('/venue/requests/{id}/status', [App\Http\Controllers\VenueRecentController::class, 'updateRequestStatus'])->name('venue.requests.status');
Route::delete('/venue/requests/{id}', [App\Http\Controllers\VenueRecentController::class, 'deleteRequest'])->name('venue.requests.delete');

// API route for requester details
Route::get('/api/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails']);

//Venue Settings
// Add these routes to your web.php file if they're not already there
Route::get('/venue/settings', [App\Http\Controllers\Add_InquirerController::class, 'index'])->name('venue.settings');
Route::post('/inquirers', [App\Http\Controllers\Add_InquirerController::class, 'store'])->name('inquirers.store');
Route::get('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'show'])->name('inquirers.show');
Route::put('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'update'])->name('inquirers.update');
Route::delete('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'destroy'])->name('inquirers.destroy');

//Venue Login
// Add these routes for authentication
Route::get('/venue/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('venue.login');
// Change this line
//Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');  // Changed from login.submit to login

// To this
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.submit');
Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

//Venue Signup
Route::get('/venue/signup', function () {
    return view('venue.venue_signup');
})->name('venue.signup');

// Add these routes for venue management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');
Route::get('/venues', [App\Http\Controllers\Create_VenueController::class, 'index']);
Route::post('/venues', [App\Http\Controllers\Create_VenueController::class, 'store']);
Route::get('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'show']);
Route::put('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'update']);
Route::delete('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'destroy']);

// Add this route for reservation creation
Route::post('/reservation/create', [App\Http\Controllers\ReservationController::class, 'create']);

// Temporary debug route - remove after debugging
Route::get('/debug-inquirer/{email}', function($email) {
    $inquirer = \App\Models\Inquirer::where('email', $email)->first();
    if ($inquirer) {
        return [
            'found' => true,
            'first_name' => $inquirer->first_name,
            'last_name' => $inquirer->last_name,
            'email' => $inquirer->email,
            'password_length' => strlen($inquirer->password)
        ];
    }
    return ['found' => false];
});

// User Reservation Routes
Route::get('/reservation', [User_ReservationController::class, 'index'])->name('user.reservation');
Route::post('/reservation/create', [User_ReservationController::class, 'create']);
// This route was removed to avoid conflicts with the UserHistoryController route

// IOSA Dashboard Routes
Route::get('/iosa/dashboard', [IosaDashboardController::class, 'index'])->name('iosa.dashboard');
Route::get('/iosa/calendar', [IosaDashboardController::class, 'calendar'])->name('iosa.calendar');
Route::get('/api/iosa/calendar-events', [ReservationController::class, 'getCalendarEvents']);


// API Routes
Route::get('/api/venues', [Create_VenueController::class, 'index']);
Route::get('/api/reservations', [IosaDashboardController::class, 'getReservations']);
Route::get('/api/reservations/{id}', [IosaDashboardController::class, 'getReservation']);
Route::post('/api/reservations/{id}/status', [IosaDashboardController::class, 'updateStatus']);
// API routes for IOSA
Route::get('/api/iosa/reservations/{id}', [App\Http\Controllers\IosaDashboardController::class, 'getReservation']);
Route::post('/api/iosa/reservations/{id}/status', [App\Http\Controllers\IosaDashboardController::class, 'updateStatus']);

// Add this route for reservation deletion if it's not already there
Route::delete('/api/iosa/reservations/{id}/delete', [App\Http\Controllers\IosaDashboardController::class, 'deleteReservation']);

// API route for user reservation calendar
Route::get('/api/user/reservations', [App\Http\Controllers\User_ReservationController::class, 'getReservations']);
// Remove this closure-based route if it exists:
 // Route::get('/venue/dashboard', function () {
 //     return view('venue.venue_dashboard');
 // })->name('venue.dashboard');

// Keep only this controller-based route:
Route::get('/venue/dashboard', [VenueDashboardController::class, 'index'])->name('venue.dashboard');
Route::post('/venue/request', [VenueDashboardController::class, 'store'])->name('venue.request.store');

// API routes for venue dashboard
Route::get('/venue/reservation/{id}', [VenueDashboardController::class, 'getReservation']);
Route::post('/venue/reservation/{id}/status', [VenueDashboardController::class, 'updateReservationStatus']);

//Venue Signup - Display Form
Route::get('/signup', function () {
    return view('venue.venue_signup');
})->name('signup');

// Venue Signup - Handle Form Submission (Add this route)
Route::post('/signup', [App\Http\Controllers\AuthController::class, 'signup'])->name('signup.submit');


// Venue Routes
//Venue Dashboard
Route::get('/venue/dashboard', [App\Http\Controllers\VenueDashboardController::class, 'index'])->name('venue.dashboard');

//Venue Calendar
// Replace this route
// Route::get('/venue/calendar', function () {
//     return view('venue.venue_calendar');
// })->name('venue.calendar');

// With this route
Route::get('/venue/calendar', [VenueCalendarController::class, 'index'])->name('venue.calendar');
Route::get('/api/venue/reservations', [VenueCalendarController::class, 'getReservations']);
Route::post('/api/venue/reservations', [VenueCalendarController::class, 'store']);
Route::put('/api/venue/reservations/{id}', [VenueCalendarController::class, 'update']);
Route::delete('/api/venue/reservations/{id}', [VenueCalendarController::class, 'destroy']);

//Venue Management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');

//Venue Request
Route::get('/venue/requests', [App\Http\Controllers\VenueRecentController::class, 'index'])->name('venue.request');
Route::get('/venue/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails'])->name('venue.requester.details');
Route::post('/venue/requests/filter', [App\Http\Controllers\VenueRecentController::class, 'getFilteredRequests'])->name('venue.requests.filter');
Route::post('/venue/requests/{id}/status', [App\Http\Controllers\VenueRecentController::class, 'updateRequestStatus'])->name('venue.requests.status');
Route::delete('/venue/requests/{id}', [App\Http\Controllers\VenueRecentController::class, 'deleteRequest'])->name('venue.requests.delete');

// API route for requester details
Route::get('/api/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails']);

//Venue Settings
// Add these routes to your web.php file if they're not already there
Route::get('/venue/settings', [App\Http\Controllers\Add_InquirerController::class, 'index'])->name('venue.settings');
Route::post('/inquirers', [App\Http\Controllers\Add_InquirerController::class, 'store'])->name('inquirers.store');
Route::get('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'show'])->name('inquirers.show');
Route::put('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'update'])->name('inquirers.update');
Route::delete('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'destroy'])->name('inquirers.destroy');

//Venue Login
// Add these routes for authentication
Route::get('/venue/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('venue.login');
// Change this line
//Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');  // Changed from login.submit to login

// To this
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.submit');
Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

//Venue Signup
Route::get('/venue/signup', function () {
    return view('venue.venue_signup');
})->name('venue.signup');

// Add these routes for venue management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');
Route::get('/venues', [App\Http\Controllers\Create_VenueController::class, 'index']);
Route::post('/venues', [App\Http\Controllers\Create_VenueController::class, 'store']);
Route::get('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'show']);
Route::put('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'update']);
Route::delete('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'destroy']);

// Add this route for reservation creation
Route::post('/reservation/create', [App\Http\Controllers\ReservationController::class, 'create']);

// Temporary debug route - remove after debugging
Route::get('/debug-inquirer/{email}', function($email) {
    $inquirer = \App\Models\Inquirer::where('email', $email)->first();
    if ($inquirer) {
        return [
            'found' => true,
            'first_name' => $inquirer->first_name,
            'last_name' => $inquirer->last_name,
            'email' => $inquirer->email,
            'password_length' => strlen($inquirer->password)
        ];
    }
    return ['found' => false];
});

// User Reservation Routes
Route::get('/reservation', [User_ReservationController::class, 'index'])->name('user.reservation');
Route::post('/reservation/create', [User_ReservationController::class, 'create']);
// This route was removed to avoid conflicts with the UserHistoryController route

// IOSA Dashboard Routes
Route::get('/iosa/dashboard', [IosaDashboardController::class, 'index'])->name('iosa.dashboard');
Route::get('/iosa/calendar', [IosaDashboardController::class, 'calendar'])->name('iosa.calendar');
Route::get('/api/iosa/calendar-events', [ReservationController::class, 'getCalendarEvents']);


// API Routes
Route::get('/api/venues', [Create_VenueController::class, 'index']);
Route::get('/api/reservations', [IosaDashboardController::class, 'getReservations']);
Route::get('/api/reservations/{id}', [IosaDashboardController::class, 'getReservation']);
Route::post('/api/reservations/{id}/status', [IosaDashboardController::class, 'updateStatus']);
// API routes for IOSA
Route::get('/api/iosa/reservations/{id}', [App\Http\Controllers\IosaDashboardController::class, 'getReservation']);
Route::post('/api/iosa/reservations/{id}/status', [App\Http\Controllers\IosaDashboardController::class, 'updateStatus']);

// Add this route for reservation deletion if it's not already there
Route::delete('/api/iosa/reservations/{id}/delete', [App\Http\Controllers\IosaDashboardController::class, 'deleteReservation']);

// API route for user reservation calendar
Route::get('/api/user/reservations', [App\Http\Controllers\User_ReservationController::class, 'getReservations']);
// Remove this closure-based route if it exists:
 // Route::get('/venue/dashboard', function () {
 //     return view('venue.venue_dashboard');
 // })->name('venue.dashboard');

// Keep only this controller-based route:
Route::get('/venue/dashboard', [VenueDashboardController::class, 'index'])->name('venue.dashboard');
Route::post('/venue/request', [VenueDashboardController::class, 'store'])->name('venue.request.store');

// API routes for venue dashboard
Route::get('/venue/reservation/{id}', [VenueDashboardController::class, 'getReservation']);
Route::post('/venue/reservation/{id}/status', [VenueDashboardController::class, 'updateReservationStatus']);

//Venue Signup - Display Form
Route::get('/signup', function () {
    return view('venue.venue_signup');
})->name('signup');

// Venue Signup - Handle Form Submission (Add this route)
Route::post('/signup', [App\Http\Controllers\AuthController::class, 'signup'])->name('signup.submit');


// Venue Routes
//Venue Dashboard
Route::get('/venue/dashboard', [App\Http\Controllers\VenueDashboardController::class, 'index'])->name('venue.dashboard');

//Venue Calendar
// Replace this route
// Route::get('/venue/calendar', function () {
//     return view('venue.venue_calendar');
// })->name('venue.calendar');

// With this route
Route::get('/venue/calendar', [VenueCalendarController::class, 'index'])->name('venue.calendar');
Route::get('/api/venue/reservations', [VenueCalendarController::class, 'getReservations']);
Route::post('/api/venue/reservations', [VenueCalendarController::class, 'store']);
Route::put('/api/venue/reservations/{id}', [VenueCalendarController::class, 'update']);
Route::delete('/api/venue/reservations/{id}', [VenueCalendarController::class, 'destroy']);

//Venue Management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');

//Venue Request
Route::get('/venue/requests', [App\Http\Controllers\VenueRecentController::class, 'index'])->name('venue.request');
Route::get('/venue/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails'])->name('venue.requester.details');
Route::post('/venue/requests/filter', [App\Http\Controllers\VenueRecentController::class, 'getFilteredRequests'])->name('venue.requests.filter');
Route::post('/venue/requests/{id}/status', [App\Http\Controllers\VenueRecentController::class, 'updateRequestStatus'])->name('venue.requests.status');
Route::delete('/venue/requests/{id}', [App\Http\Controllers\VenueRecentController::class, 'deleteRequest'])->name('venue.requests.delete');

// API route for requester details
Route::get('/api/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails']);

//Venue Settings
// Add these routes to your web.php file if they're not already there
Route::get('/venue/settings', [App\Http\Controllers\Add_InquirerController::class, 'index'])->name('venue.settings');
Route::post('/inquirers', [App\Http\Controllers\Add_InquirerController::class, 'store'])->name('inquirers.store');
Route::get('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'show'])->name('inquirers.show');
Route::put('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'update'])->name('inquirers.update');
Route::delete('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'destroy'])->name('inquirers.destroy');

//Venue Login
// Add these routes for authentication
Route::get('/venue/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('venue.login');
// Change this line
//Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');  // Changed from login.submit to login

// To this
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.submit');
Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

//Venue Signup
Route::get('/venue/signup', function () {
    return view('venue.venue_signup');
})->name('venue.signup');

// Add these routes for venue management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');
Route::get('/venues', [App\Http\Controllers\Create_VenueController::class, 'index']);
Route::post('/venues', [App\Http\Controllers\Create_VenueController::class, 'store']);
Route::get('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'show']);
Route::put('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'update']);
Route::delete('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'destroy']);

// Add this route for reservation creation
Route::post('/reservation/create', [App\Http\Controllers\ReservationController::class, 'create']);

// Temporary debug route - remove after debugging
Route::get('/debug-inquirer/{email}', function($email) {
    $inquirer = \App\Models\Inquirer::where('email', $email)->first();
    if ($inquirer) {
        return [
            'found' => true,
            'first_name' => $inquirer->first_name,
            'last_name' => $inquirer->last_name,
            'email' => $inquirer->email,
            'password_length' => strlen($inquirer->password)
        ];
    }
    return ['found' => false];
});

// User Reservation Routes
Route::get('/reservation', [User_ReservationController::class, 'index'])->name('user.reservation');
Route::post('/reservation/create', [User_ReservationController::class, 'create']);
// This route was removed to avoid conflicts with the UserHistoryController route

// IOSA Dashboard Routes
Route::get('/iosa/dashboard', [IosaDashboardController::class, 'index'])->name('iosa.dashboard');
Route::get('/iosa/calendar', [IosaDashboardController::class, 'calendar'])->name('iosa.calendar');
Route::get('/api/iosa/calendar-events', [ReservationController::class, 'getCalendarEvents']);


// API Routes
Route::get('/api/venues', [Create_VenueController::class, 'index']);
Route::get('/api/reservations', [IosaDashboardController::class, 'getReservations']);
Route::get('/api/reservations/{id}', [IosaDashboardController::class, 'getReservation']);
Route::post('/api/reservations/{id}/status', [IosaDashboardController::class, 'updateStatus']);
// API routes for IOSA
Route::get('/api/iosa/reservations/{id}', [App\Http\Controllers\IosaDashboardController::class, 'getReservation']);
Route::post('/api/iosa/reservations/{id}/status', [App\Http\Controllers\IosaDashboardController::class, 'updateStatus']);

// Add this route for reservation deletion if it's not already there
Route::delete('/api/iosa/reservations/{id}/delete', [App\Http\Controllers\IosaDashboardController::class, 'deleteReservation']);

// API route for user reservation calendar
Route::get('/api/user/reservations', [App\Http\Controllers\User_ReservationController::class, 'getReservations']);
// Remove this closure-based route if it exists:
 // Route::get('/venue/dashboard', function () {
 //     return view('venue.venue_dashboard');
 // })->name('venue.dashboard');

// Keep only this controller-based route:
Route::get('/venue/dashboard', [VenueDashboardController::class, 'index'])->name('venue.dashboard');
Route::post('/venue/request', [VenueDashboardController::class, 'store'])->name('venue.request.store');

// API routes for venue dashboard
Route::get('/venue/reservation/{id}', [VenueDashboardController::class, 'getReservation']);
Route::post('/venue/reservation/{id}/status', [VenueDashboardController::class, 'updateReservationStatus']);

//Venue Signup - Display Form
Route::get('/signup', function () {
    return view('venue.venue_signup');
})->name('signup');

// Venue Signup - Handle Form Submission (Add this route)
Route::post('/signup', [App\Http\Controllers\AuthController::class, 'signup'])->name('signup.submit');


// Venue Routes
//Venue Dashboard
Route::get('/venue/dashboard', [App\Http\Controllers\VenueDashboardController::class, 'index'])->name('venue.dashboard');

//Venue Calendar
// Replace this route
// Route::get('/venue/calendar', function () {
//     return view('venue.venue_calendar');
// })->name('venue.calendar');

// With this route
Route::get('/venue/calendar', [VenueCalendarController::class, 'index'])->name('venue.calendar');
Route::get('/api/venue/reservations', [VenueCalendarController::class, 'getReservations']);
Route::post('/api/venue/reservations', [VenueCalendarController::class, 'store']);
Route::put('/api/venue/reservations/{id}', [VenueCalendarController::class, 'update']);
Route::delete('/api/venue/reservations/{id}', [VenueCalendarController::class, 'destroy']);

//Venue Management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');

//Venue Request
Route::get('/venue/requests', [App\Http\Controllers\VenueRecentController::class, 'index'])->name('venue.request');
Route::get('/venue/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails'])->name('venue.requester.details');
Route::post('/venue/requests/filter', [App\Http\Controllers\VenueRecentController::class, 'getFilteredRequests'])->name('venue.requests.filter');
Route::post('/venue/requests/{id}/status', [App\Http\Controllers\VenueRecentController::class, 'updateRequestStatus'])->name('venue.requests.status');
Route::delete('/venue/requests/{id}', [App\Http\Controllers\VenueRecentController::class, 'deleteRequest'])->name('venue.requests.delete');

// API route for requester details
Route::get('/api/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails']);

//Venue Settings
// Add these routes to your web.php file if they're not already there
Route::get('/venue/settings', [App\Http\Controllers\Add_InquirerController::class, 'index'])->name('venue.settings');
Route::post('/inquirers', [App\Http\Controllers\Add_InquirerController::class, 'store'])->name('inquirers.store');
Route::get('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'show'])->name('inquirers.show');
Route::put('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'update'])->name('inquirers.update');
Route::delete('/inquirers/{id}', [App\Http\Controllers\Add_InquirerController::class, 'destroy'])->name('inquirers.destroy');

//Venue Login
// Add these routes for authentication
Route::get('/venue/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('venue.login');
// Change this line
//Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');  // Changed from login.submit to login

// To this
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.submit');
Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

//Venue Signup
Route::get('/venue/signup', function () {
    return view('venue.venue_signup');
})->name('venue.signup');

// Add these routes for venue management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');
Route::get('/venues', [App\Http\Controllers\Create_VenueController::class, 'index']);
Route::post('/venues', [App\Http\Controllers\Create_VenueController::class, 'store']);
Route::get('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'show']);
Route::put('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'update']);
Route::delete('/venues/{id}', [App\Http\Controllers\Create_VenueController::class, 'destroy']);

// Add this route for reservation creation
Route::post('/reservation/create', [App\Http\Controllers\ReservationController::class, 'create']);

// Temporary debug route - remove after debugging
Route::get('/debug-inquirer/{email}', function($email) {
    $inquirer = \App\Models\Inquirer::where('email', $email)->first();
    if ($inquirer) {
        return [
            'found' => true,
            'first_name' => $inquirer->first_name,
            'last_name' => $inquirer->last_name,
            'email' => $inquirer->email,
            'password_length' => strlen($inquirer->password)
        ];
    }
    return ['found' => false];
});

// User Reservation Routes
Route::get('/reservation', [User_ReservationController::class, 'index'])->name('user.reservation');
Route::post('/reservation/create', [User_ReservationController::class, 'create']);
// This route was removed to avoid conflicts with the UserHistoryController route

// IOSA Dashboard Routes
Route::get('/iosa/dashboard', [IosaDashboardController::class, 'index'])->name('iosa.dashboard');
Route::get('/iosa/calendar', [IosaDashboardController::class, 'calendar'])->name('iosa.calendar');
Route::get('/api/iosa/calendar-events', [ReservationController::class, 'getCalendarEvents']);


// API Routes
Route::get('/api/venues', [Create_VenueController::class, 'index']);
Route::get('/api/reservations', [IosaDashboardController::class, 'getReservations']);
Route::get('/api/reservations/{id}', [IosaDashboardController::class, 'getReservation']);
Route::post('/api/reservations/{id}/status', [IosaDashboardController::class, 'updateStatus']);
// API routes for IOSA
Route::get('/api/iosa/reservations/{id}', [App\Http\Controllers\IosaDashboardController::class, 'getReservation']);
Route::post('/api/iosa/reservations/{id}/status', [App\Http\Controllers\IosaDashboardController::class, 'updateStatus']);

// Add this route for reservation deletion if it's not already there
Route::delete('/api/iosa/reservations/{id}/delete', [App\Http\Controllers\IosaDashboardController::class, 'deleteReservation']);

// API route for user reservation calendar
Route::get('/api/user/reservations', [App\Http\Controllers\User_ReservationController::class, 'getReservations']);
// Remove this closure-based route if it exists:
 // Route::get('/venue/dashboard', function () {
 //     return view('venue.venue_dashboard');
 // })->name('venue.dashboard');

// Keep only this controller-based route:
Route::get('/venue/dashboard', [VenueDashboardController::class, 'index'])->name('venue.dashboard');
Route::post('/venue/request', [VenueDashboardController::class, 'store'])->name('venue.request.store');

// API routes for venue dashboard
Route::get('/venue/reservation/{id}', [VenueDashboardController::class, 'getReservation']);
Route::post('/venue/reservation/{id}/status', [VenueDashboardController::class, 'updateReservationStatus']);

//Venue Signup - Display Form
Route::get('/signup', function () {
    return view('venue.venue_signup');
})->name('signup');

// Venue Signup - Handle Form Submission (Add this route)
Route::post('/signup', [App\Http\Controllers\AuthController::class, 'signup'])->name('signup.submit');


// Venue Routes
//Venue Dashboard
Route::get('/venue/dashboard', [App\Http\Controllers\VenueDashboardController::class, 'index'])->name('venue.dashboard');

//Venue Calendar
// Replace this route
// Route::get('/venue/calendar', function () {
//     return view('venue.venue_calendar');
// })->name('venue.calendar');

// With this route
Route::get('/venue/calendar', [VenueCalendarController::class, 'index'])->name('venue.calendar');
Route::get('/api/venue/reservations', [VenueCalendarController::class, 'getReservations']);
Route::post('/api/venue/reservations', [VenueCalendarController::class, 'store']);
Route::put('/api/venue/reservations/{id}', [VenueCalendarController::class, 'update']);
Route::delete('/api/venue/reservations/{id}', [VenueCalendarController::class, 'destroy']);

//Venue Management
Route::get('/venue/management', [App\Http\Controllers\Create_VenueController::class, 'management'])->name('venue.management');

//Venue Request
Route::get('/venue/requests', [App\Http\Controllers\VenueRecentController::class, 'index'])->name('venue.request');
Route::get('/venue/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails'])->name('venue.requester.details');
Route::post('/venue/requests/filter', [App\Http\Controllers\VenueRecentController::class, 'getFilteredRequests'])->name('venue.requests.filter');
Route::post('/venue/requests/{id}/status', [App\Http\Controllers\VenueRecentController::class, 'updateRequestStatus'])->name('venue.requests.status');
Route::delete('/venue/requests/{id}', [App\Http\Controllers\VenueRecentController::class, 'deleteRequest'])->name('venue.requests.delete');

// API route for requester details
Route::get('/api/requester/{id}', [App\Http\Controllers\VenueRecentController::class, 'getRequesterDetails']);

//Venue Settings
// Add these routes to your web.php file if they're not already there

