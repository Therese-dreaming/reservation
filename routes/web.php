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
use App\Http\Controllers\UserHistoryController;
use App\Http\Controllers\IosaCalendarController;
use App\Http\Controllers\GSUCalendarController;
use App\Http\Controllers\DrJavierCalendarController;
use App\Http\Controllers\DrJavierDashboardController;
use App\Http\Controllers\VenueRecentController;
use App\Http\Controllers\Add_InquirerController;
use App\Http\Controllers\EmailTestController;
use App\Http\Controllers\UserSettingsController;
use App\Http\Controllers\MhadelController;
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Http\Request;

// ========================================
// AUTHENTICATION ROUTES
// ========================================
Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');

// ========================================
// PROTECTED ROUTES - REQUIRE AUTHENTICATION
// ========================================
Route::middleware([AuthMiddleware::class])->group(function () {
    
    // ========================================
    // USER ROUTES
    // ========================================
    Route::prefix('user')->group(function () {
        Route::get('/events', function () {
            return view('user.user_events');
        })->name('user.events');
        
        Route::get('/history', [UserHistoryController::class, 'index'])->name('user.history');
        Route::get('/reservation/{id}/details', [UserHistoryController::class, 'getReservation']);
        Route::get('/reservation/file/{id}/download', [UserHistoryController::class, 'downloadFile'])->name('reservation.file.download');
        Route::get('/reservation', [UserController::class, 'showReservation'])->name('user.reservation');
        Route::get('/settings', [UserSettingsController::class, 'index'])->name('user.settings');
    });

    // User Reservation Routes
    Route::get('/reservation', [User_ReservationController::class, 'index'])->name('user.reservation');
    Route::post('/reservation/create', [User_ReservationController::class, 'create']);
    Route::put('/reservation/update/{id}', [User_ReservationController::class, 'update'])->name('reservation.update');
    Route::get('/reservation/history', [UserHistoryController::class, 'index'])->name('reservation.history');

    // ========================================
    // IOSA ROUTES
    // ========================================
    Route::middleware([AuthMiddleware::class . ':IOSA'])->prefix('iosa')->group(function () {
        Route::get('/dashboard', [IOSAController::class, 'dashboard'])->name('iosa.dashboard');
        Route::get('/calendar', [IosaCalendarController::class, 'index'])->name('iosa.calendar');
    });

    // ========================================
    // GSU ROUTES
    // ========================================
    Route::middleware([AuthMiddleware::class . ':GSU'])->prefix('gsu')->group(function () {
        Route::get('/dashboard', function () {
            return view('gsu.gsu_dashboard');
        })->name('gsu.dashboard');
        Route::get('/calendar', [GSUCalendarController::class, 'index'])->name('gsu.calendar');
    });

    // ========================================
    // DR. JAVIER / OTP ROUTES
    // ========================================
    Route::middleware([AuthMiddleware::class . ':Office of the President'])->prefix('drjavier')->group(function () {
        Route::get('/approval', [DrJavierDashboardController::class, 'approval'])->name('drjavier.approval');
        Route::get('/calendar', [DrJavierCalendarController::class, 'index'])->name('drjavier.calendar');
        Route::get('/calendar/events', [DrJavierCalendarController::class, 'getReservations']);
    });

    // ========================================
    // MS. MHADEL ROUTES
    // ========================================
    Route::middleware([AuthMiddleware::class . ':Ms. Mhadel'])->prefix('mhadel')->group(function () {
        Route::get('/dashboard', [MhadelController::class, 'dashboard'])->name('mhadel.dashboard');
        Route::get('/calendar', [MhadelController::class, 'calendar'])->name('mhadel.calendar');
        Route::get('/pending', [MhadelController::class, 'pending'])->name('mhadel.pending');
        Route::get('/history', [MhadelController::class, 'history'])->name('mhadel.history');
    });

    // ========================================
    // VENUE ROUTES
    // ========================================
    Route::prefix('venue')->group(function () {
        Route::get('/dashboard', [VenueDashboardController::class, 'index'])->name('venue.dashboard');
        Route::get('/calendar', [VenueCalendarController::class, 'index'])->name('venue.calendar');
        Route::get('/management', [Create_VenueController::class, 'management'])->name('venue.management');
        Route::get('/requests', [VenueRecentController::class, 'index'])->name('venue.request');
        Route::get('/requester/{id}', [VenueRecentController::class, 'getRequesterDetails'])->name('venue.requester.details');
        Route::get('/settings', [Add_InquirerController::class, 'index'])->name('venue.settings');
        Route::get('/signup', function () {
            return view('venue.venue_signup');
        })->name('venue.signup');
        
        // Venue actions
        Route::post('/request', [VenueDashboardController::class, 'store'])->name('venue.request.store');
        Route::post('/requests/filter', [VenueRecentController::class, 'getFilteredRequests'])->name('venue.requests.filter');
        Route::post('/requests/{id}/status', [VenueRecentController::class, 'updateRequestStatus'])->name('venue.requests.status');
        Route::delete('/requests/{id}', [VenueRecentController::class, 'deleteRequest'])->name('venue.requests.delete');
        Route::get('/reservation/{id}', [VenueDashboardController::class, 'getReservation']);
        Route::post('/reservation/{id}/status', [VenueDashboardController::class, 'updateReservationStatus']);
    });

    // ========================================
    // INQUIRER MANAGEMENT ROUTES
    // ========================================
    Route::prefix('inquirers')->group(function () {
        Route::post('/', [Add_InquirerController::class, 'store'])->name('inquirers.store');
        Route::get('/{id}', [Add_InquirerController::class, 'show'])->name('inquirers.show');
        Route::put('/{id}', [Add_InquirerController::class, 'update'])->name('inquirers.update');
        Route::delete('/{id}', [Add_InquirerController::class, 'destroy'])->name('inquirers.destroy');
    });

    // ========================================
    // VENUE MANAGEMENT ROUTES
    // ========================================
    Route::prefix('venues')->group(function () {
        Route::get('/', [Create_VenueController::class, 'index']);
        Route::post('/', [Create_VenueController::class, 'store']);
        Route::get('/{id}', [Create_VenueController::class, 'show']);
        Route::put('/{id}', [Create_VenueController::class, 'update']);
        Route::delete('/{id}', [Create_VenueController::class, 'destroy']);
    });
});

// ========================================
// API ROUTES
// ========================================
Route::prefix('api')->middleware([AuthMiddleware::class])->group(function () {
    
    // User API
    Route::get('/user/reservations', [User_ReservationController::class, 'getReservations']);
    Route::get('/user/reservations/{id}', [UserHistoryController::class, 'getReservation']);
    Route::get('/user/profile', [UserSettingsController::class, 'getProfile']);
    Route::put('/user/profile', [UserSettingsController::class, 'updateProfile']);
    Route::put('/user/password', [UserSettingsController::class, 'updatePassword']);
    Route::get('/user/profile/check', [UserSettingsController::class, 'checkProfileComplete']);
    
    // IOSA API
    Route::prefix('iosa')->group(function () {
        Route::get('/reservations', [IosaCalendarController::class, 'getReservations']);
        Route::post('/reservations/create', [IosaCalendarController::class, 'createReservation']);
        Route::post('/reservations/{id}/status', [IosaCalendarController::class, 'updateStatus']);
        Route::get('/reservations/{id}', [IosaDashboardController::class, 'getReservation']);
        Route::post('/reservations/{id}/status', [IosaDashboardController::class, 'updateStatus']);
        Route::delete('/reservations/{id}/delete', [IosaDashboardController::class, 'deleteReservation']);
        Route::get('/calendar-events', [ReservationController::class, 'getCalendarEvents']);
        Route::get('/file/{id}/download', [IosaCalendarController::class, 'downloadFile'])->name('iosa.file.download');
    });
    
    // Ms. Mhadel API
    Route::prefix('mhadel')->group(function () {
        Route::get('/reservations', [MhadelController::class, 'getReservations']);
        Route::get('/reservations/{id}', [MhadelController::class, 'getReservation']);
        Route::post('/reservations/{id}/status', [MhadelController::class, 'updateStatus']);
        Route::get('/file/{id}/download', [MhadelController::class, 'downloadFile'])->name('mhadel.file.download');
    });
    
    // GSU API
    Route::prefix('gsu')->group(function () {
        Route::get('/reservations', [GSUCalendarController::class, 'getReservations']);
        Route::post('/reservations/{id}/status', [GSUCalendarController::class, 'updateStatus']);
    });
    
    // Venue API
    Route::prefix('venue')->group(function () {
        Route::get('/reservations', [VenueCalendarController::class, 'getReservations']);
        Route::post('/reservations', [VenueCalendarController::class, 'store']);
        Route::put('/reservations/{id}', [VenueCalendarController::class, 'update']);
        Route::delete('/reservations/{id}', [VenueCalendarController::class, 'destroy']);
    });
    
    // General API
    Route::get('/venues', [Create_VenueController::class, 'index']);
    Route::get('/equipments', function() {
        $equipments = \App\Models\Equipment::where('is_active', true)->get();
        return response()->json([
            'success' => true,
            'equipments' => $equipments
        ]);
    });
    Route::post('/equipments/check-availability', function(Request $request) {
        $request->validate([
            'equipment_id' => 'required|exists:equipments,id',
            'quantity' => 'required|integer|min:1',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time'
        ]);
        
        $equipment = \App\Models\Equipment::find($request->equipment_id);
        $availableQuantity = $equipment->getAvailableQuantityForDateRange($request->start_time, $request->end_time);
        $isAvailable = $availableQuantity >= $request->quantity;
        
        return response()->json([
            'success' => true,
            'available' => $isAvailable,
            'available_quantity' => $availableQuantity,
            'requested_quantity' => $request->quantity,
            'total_quantity' => $equipment->total_quantity
        ]);
    });
    Route::get('/reservations', [IosaDashboardController::class, 'getReservations']);
    Route::get('/reservations/{id}', [IosaDashboardController::class, 'getReservation']);
    Route::post('/reservations/{id}/status', [IosaDashboardController::class, 'updateStatus']);
    Route::get('/requester/{id}', [VenueRecentController::class, 'getRequesterDetails']);
});

// ========================================
// SIGNUP ROUTES (PUBLIC)
// ========================================
Route::get('/signup', function () {
    return view('venue.venue_signup');
})->name('signup');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup.submit');

// ========================================
// EMAIL VERIFICATION ROUTES (PUBLIC)
// ========================================
Route::get('/verify-email/{token}', [AuthController::class, 'verifyEmail'])->name('email.verify');
Route::get('/email/verification-notice', function () {
    return view('auth.verify-email');
})->name('verification.notice');

// ========================================  
// LEGACY/COMPATIBILITY ROUTES
// ========================================
// Keep these for backward compatibility
Route::get('/venue/login', [AuthController::class, 'showLogin'])->name('venue.login');

// ========================================
// EMAIL TEST ROUTES (REMOVE IN PRODUCTION)
// ========================================
Route::prefix('test-email')->group(function () {
    Route::post('/basic', [EmailTestController::class, 'testEmail'])->name('test.email.basic');
    Route::post('/reservation', [EmailTestController::class, 'testReservationEmail'])->name('test.email.reservation');
    Route::post('/status', [EmailTestController::class, 'testStatusEmail'])->name('test.email.status');
});

// Debug route (remove in production)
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
