<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VenueRequest;
use App\Models\Reservation;
use App\Models\Venue;
use Illuminate\Support\Facades\Log;

class VenueDashboardController extends Controller
{
    public function index()
    {
        // Get counts for dashboard
        $totalRequests = VenueRequest::count();
        $approvedRequests = VenueRequest::where('status', 'approved')->count();
        $pendingRequests = VenueRequest::where('status', 'pending')->count();
        $rejectedRequests = VenueRequest::where('status', 'rejected')->count();
        
        // Get total venues count
        $totalVenues = Venue::count();
        
        // Get recent reservations for the table
        $reservations = Reservation::with(['venue', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        return view('venue.venue_dashboard', compact(
            'totalRequests', 
            'approvedRequests', 
            'pendingRequests', 
            'rejectedRequests',
            'totalVenues',
            'reservations'
        ));
    }
    
    public function store(Request $request)
    {
        // Log the request data for debugging
        Log::info('Venue request data:', $request->all());
        
        // Validate the request
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'purpose' => 'required|string',
            'venue_id' => 'required|exists:venues,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'user_id' => 'required|exists:users,id',
        ]);
        
        // Add default status if not provided
        $validated['status'] = $request->status ?? 'pending';
        
        try {
            // Create the venue request
            $venueRequest = VenueRequest::create($validated);
            
            // Log success
            Log::info('Venue request created successfully with ID: ' . $venueRequest->id);
            
            return redirect()->route('venue.dashboard')
                ->with('success', 'Venue request created successfully!');
        } catch (\Exception $e) {
            // Log error
            Log::error('Error creating venue request: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Error creating venue request: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function getReservation($id)
    {
        $reservation = Reservation::with('venue', 'user')
            ->findOrFail($id);
        
        return response()->json($reservation);
    }

    public function updateReservationStatus(Request $request, $id)
    {
        try {
            $reservation = Reservation::findOrFail($id);
            $reservation->status = $request->status;
            $reservation->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Reservation status updated successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error updating reservation status: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error updating reservation status: ' . $e->getMessage()
            ], 500);
        }
    }
}