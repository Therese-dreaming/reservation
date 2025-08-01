<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Venue;

class VenueRecentController extends Controller
{
    public function index()
    {
        // Get all reservations with their related user and venue
        $recentRequests = Reservation::with(['user', 'venue'])
                            ->orderBy('created_at', 'desc')
                            ->get();
        
        // Count statistics
        $totalRequests = $recentRequests->count();
        $approvedCount = $recentRequests->where('status', 'approved')->count();
        $pendingCount = $recentRequests->where('status', 'pending')->count();
        $rejectedCount = $recentRequests->where('status', 'rejected')->count();
        
        return view('venue.venue_request', compact(
            'recentRequests', 
            'totalRequests', 
            'approvedCount', 
            'pendingCount', 
            'rejectedCount'
        ));
    }
    
    public function updateStatus(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->status = $request->status;
        $reservation->save();
        
        return response()->json(['success' => true]);
    }
    
    public function getRequesterDetails($id)
    {
        $user = User::findOrFail($id);
        $requests = Reservation::where('user_id', $id)
                    ->with('venue')
                    ->orderBy('created_at', 'desc')
                    ->get();
                    
        $totalRequests = $requests->count();
        $approvedCount = $requests->where('status', 'approved')->count();
        $rejectedCount = $requests->where('status', 'rejected')->count();
        
        return response()->json([
            'user' => $user,
            'requests' => $requests,
            'stats' => [
                'total' => $totalRequests,
                'approved' => $approvedCount,
                'rejected' => $rejectedCount
            ]
        ]);
    }
}