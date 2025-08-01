<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Support\Facades\Log;

class DrJavierDashboardController extends Controller
{
    public function approval()
    {
        // Get reservations that have been approved by IOSA and are pending Dr. Javier's approval
        $pendingReservations = Reservation::with(['user', 'venue'])
            ->where('status', 'pending_drjavier')
            ->where('iosa_approved', true)
            ->orderBy('iosa_approved_at', 'desc')
            ->get();
            
        // Get counts for dashboard stats
        $pendingCount = Reservation::where('status', 'pending_drjavier')->where('iosa_approved', true)->count();
        $approvedCount = Reservation::where('status', 'approved')->count();
        $rejectedCount = Reservation::where('status', 'rejected')->count();
        $totalCount = Reservation::count();
        
        return view('drjavier.dr_approval', compact(
            'pendingReservations',
            'pendingCount',
            'approvedCount',
            'rejectedCount',
            'totalCount'
        ));
    }
    
    public function getReservation($id)
    {
        $reservation = Reservation::with(['venue', 'user'])->findOrFail($id);
        return response()->json($reservation);
    }
    
    public function updateStatus(Request $request, $id)
    {
        // Validate the request
        $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);
        
        try {
            $reservation = Reservation::findOrFail($id);
            
            // Check if the reservation is in the correct state for Dr. Javier approval
            if ($reservation->status !== 'pending_drjavier' || !$reservation->iosa_approved) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reservation is not ready for final approval.'
                ], 400);
            }
            
            // Update the status
            $reservation->status = $request->status;
            $reservation->save();
            
            // Log the action
            Log::info('Dr. Javier updated reservation status', [
                'reservation_id' => $reservation->id,
                'old_status' => $reservation->getOriginal('status'),
                'new_status' => $reservation->status,
                'updated_by' => 'Dr. Javier'
            ]);
            
            return response()->json([
                'success' => true, 
                'message' => 'Reservation ' . $request->status . ' successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Error updating reservation status in Dr. Javier', [
                'reservation_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update reservation status: ' . $e->getMessage()
            ], 500);
        }
    }
}