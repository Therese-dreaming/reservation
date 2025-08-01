<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Venue;
use Carbon\Carbon;

class VenueCalendarController extends Controller
{
    public function index()
    {
        // Get all venues for the dropdown
        $venues = Venue::all();
        
        return view('venue.venue_calendar', compact('venues'));
    }
    
    public function getReservations()
    {
        // Get all reservations with venue and user information
        $reservations = Reservation::with(['venue', 'user'])
            ->get()
            ->map(function ($reservation) {
                // Determine class name based on status
                $className = 'reservation-pending';
                if ($reservation->status === 'approved') {
                    $className = 'reservation-approved';
                } elseif ($reservation->status === 'rejected') {
                    $className = 'reservation-rejected';
                }
                
                // Format the reservation for FullCalendar
                return [
                    'id' => $reservation->id,
                    'title' => $reservation->title . ' - ' . ($reservation->venue->name ?? 'No Venue'),
                    'start' => $reservation->start_time,
                    'end' => $reservation->end_time,
                    'description' => $reservation->purpose ?? '',
                    'venue' => $reservation->venue->name ?? 'Unknown',
                    'requester' => $reservation->user->name ?? 'Unknown',
                    'status' => $reservation->status,
                    'className' => $className
                ];
            });
            
        return response()->json($reservations);
    }
    
    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'venue_id' => 'required|exists:venues,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'purpose' => 'nullable|string',
        ]);
        
        // Check for time conflicts before creating
        $conflictingReservation = $this->checkTimeConflict(
            $validated['venue_id'],
            $validated['start_time'],
            $validated['end_time']
        );

        if ($conflictingReservation) {
            return response()->json([
                'success' => false,
                'message' => 'This venue is already reserved for the selected time period. Please choose a different time or venue.',
                'conflict' => [
                    'existing_reservation' => $conflictingReservation->title,
                    'conflicting_time' => date('M d, Y H:i', strtotime($conflictingReservation->start_time)) . ' - ' . date('H:i', strtotime($conflictingReservation->end_time))
                ]
            ], 409);
        }
        
        $validated['status'] = 'pending';
        
        // Create the reservation
        $reservation = Reservation::create($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Reservation created successfully',
            'data' => $reservation
        ]);
    }
    
    public function update(Request $request, $id)
    {
        // Find the reservation
        $reservation = Reservation::findOrFail($id);
        
        // Validate the request
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'venue_id' => 'sometimes|exists:venues,id',
            'start_time' => 'sometimes|date',
            'end_time' => 'sometimes|date|after:start_time',
            'purpose' => 'nullable|string',
            'status' => 'sometimes|in:pending,approved,rejected',
        ]);
        
        // Check for time conflicts if time or venue is being updated
        if (isset($validated['venue_id']) || isset($validated['start_time']) || isset($validated['end_time'])) {
            $venueId = $validated['venue_id'] ?? $reservation->venue_id;
            $startTime = $validated['start_time'] ?? $reservation->start_time;
            $endTime = $validated['end_time'] ?? $reservation->end_time;
            
            $conflictingReservation = $this->checkTimeConflict(
                $venueId,
                $startTime,
                $endTime,
                $id
            );

            if ($conflictingReservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'This venue is already reserved for the selected time period. Please choose a different time or venue.',
                    'conflict' => [
                        'existing_reservation' => $conflictingReservation->title,
                        'conflicting_time' => date('M d, Y H:i', strtotime($conflictingReservation->start_time)) . ' - ' . date('H:i', strtotime($conflictingReservation->end_time))
                    ]
                ], 409);
            }
        }
        
        // Update the reservation
        $reservation->update($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Reservation updated successfully',
            'data' => $reservation
        ]);
    }
    
    public function destroy($id)
    {
        // Find and delete the reservation
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Reservation deleted successfully'
        ]);
    }

    /**
     * Check for time conflicts with existing reservations
     * 
     * @param int $venueId
     * @param string $startTime
     * @param string $endTime
     * @param int|null $excludeReservationId - Reservation ID to exclude from check (for updates)
     * @return Reservation|null Returns conflicting reservation or null if no conflict
     */
    private function checkTimeConflict($venueId, $startTime, $endTime, $excludeReservationId = null)
    {
        $query = Reservation::where('venue_id', $venueId)
            ->whereIn('status', ['pending', 'approved']) // Only check active reservations
            ->where(function ($q) use ($startTime, $endTime) {
                // Check for overlapping time periods
                $q->where(function ($query) use ($startTime, $endTime) {
                    // New reservation starts during existing reservation
                    $query->where('start_time', '<=', $startTime)
                          ->where('end_time', '>', $startTime);
                })
                ->orWhere(function ($query) use ($startTime, $endTime) {
                    // New reservation ends during existing reservation
                    $query->where('start_time', '<', $endTime)
                          ->where('end_time', '>=', $endTime);
                })
                ->orWhere(function ($query) use ($startTime, $endTime) {
                    // New reservation completely contains existing reservation
                    $query->where('start_time', '>=', $startTime)
                          ->where('end_time', '<=', $endTime);
                })
                ->orWhere(function ($query) use ($startTime, $endTime) {
                    // Existing reservation completely contains new reservation
                    $query->where('start_time', '<=', $startTime)
                          ->where('end_time', '>=', $endTime);
                });
            });

        // Exclude current reservation if updating
        if ($excludeReservationId) {
            $query->where('id', '!=', $excludeReservationId);
        }

        return $query->first();
    }
}
