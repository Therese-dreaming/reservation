<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Venue;

class UserController extends Controller
{
    public function showReservation()
    {
        // Fetch all venues without filtering by status
        $venues = Venue::all();
        
        // Pass venues to the view
        return view('user.user_reservation', compact('venues'));
    }
    
    public function history()
    {
        // Get the currently logged in user
        $user = Auth::user();
        
        // Get all reservations for this user
        $reservations = Reservation::where('user_id', $user->id)
            ->with('venue')  // Eager load the venue relationship
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('user.user_history', compact('reservations'));
    }
}