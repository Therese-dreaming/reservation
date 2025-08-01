<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Venue;
use Carbon\Carbon;

class DrJavierDashboardCalendar extends Controller
{
    public function index()
    {
        return view('drjavier.dr_calendar');
    }
    
    public function getReservations()
    {
        $reservations = Reservation::with(['venue', 'user'])->get();
        
        $events = [];
        
        foreach ($reservations as $reservation) {
            // Define class based on status
            $className = 'reservation-pending';
            if ($reservation->status === 'approved') {
                $className = 'reservation-approved';
            } elseif ($reservation->status === 'rejected') {
                $className = 'reservation-rejected';
            }
            
            $events[] = [
                'id' => $reservation->id,
                'title' => $reservation->title . ' - ' . ($reservation->venue ? $reservation->venue->name : 'No Venue'),
                'start' => $reservation->start_time,
                'end' => $reservation->end_time,
                'description' => $reservation->purpose,
                'venue' => $reservation->venue ? $reservation->venue->name : 'No Venue',
                'contact' => $reservation->user ? $reservation->user->name : 'Unknown',
                'className' => $className
            ];
        }
        
        return response()->json($events);
    }
}