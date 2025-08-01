<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Venue;
use Carbon\Carbon;

class GSUCalendarController extends Controller
{
    public function index()
    {
        return view('gsu.gsu_calendar');
    }

    public function getReservations()
    {
        // Get all reservations
        $reservations = Reservation::with(['user', 'venue'])->get();
        
        $events = [];
        
        foreach ($reservations as $reservation) {
            // Define color based on status
            $color = '#3788d8'; // Default blue
            
            switch ($reservation->status) {
                case 'approved':
                    $color = '#28a745'; // Green
                    break;
                case 'pending':
                    $color = '#ffc107'; // Yellow
                    break;
                case 'rejected':
                    $color = '#dc3545'; // Red
                    break;
            }
            
            $events[] = [
                'id' => $reservation->id,
                'title' => $reservation->title . ' - ' . ($reservation->venue ? $reservation->venue->name : 'Unknown Venue'),
                'start' => $reservation->start_time,
                'end' => $reservation->end_time,
                'description' => $reservation->purpose,
                'venue' => $reservation->venue ? $reservation->venue->name : 'Unknown Venue',
                'contact' => $reservation->user ? $reservation->user->name : 'Unknown User',
                'color' => $color,
                'status' => $reservation->status
            ];
        }
        
        return response()->json($events);
    }
    
    public function updateStatus(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->status = $request->status;
        $reservation->save();
        
        return response()->json(['success' => true]);
    }
}