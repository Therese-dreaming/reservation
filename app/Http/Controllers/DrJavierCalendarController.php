<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Venue;
use Carbon\Carbon;

class DrJavierCalendarController extends Controller
{
    public function index()
    {
        return view('drjavier.dr_calendar');
    }

    public function getReservations()
    {
        // Get all reservations regardless of status
        $reservations = Reservation::with(['venue', 'user'])
            ->get();

        $events = [];

        foreach ($reservations as $reservation) {
            $venue = $reservation->venue ? $reservation->venue->name : 'Unknown Venue';
            $userName = $reservation->user ? $reservation->user->name : 'Unknown User';
            
            // Format the event for FullCalendar
            $event = [
                'id' => $reservation->id,
                'title' => $reservation->title . ' - ' . $venue,
                'start' => $reservation->start_time,
                'end' => $reservation->end_time,
                'extendedProps' => [
                    'status' => $reservation->status,
                    'venue' => $venue,
                    'contact' => $userName,
                    'description' => $reservation->purpose,
                    'user_id' => $reservation->user_id
                ]
            ];

            // Add color based on status
            switch ($reservation->status) {
                case 'approved':
                    $event['className'] = 'reservation-approved';
                    break;
                case 'rejected':
                    $event['className'] = 'reservation-rejected';
                    break;
                default:
                    $event['className'] = 'reservation-pending';
                    break;
            }

            $events[] = $event;
        }

        return response()->json($events);
    }
}