<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Support\Facades\Log;

class MhadelController extends Controller
{
    /**
     * Display Ms. Mhadel's dashboard
     */
    public function dashboard()
    {
        // Get reservations that have been approved by IOSA and are pending Ms. Mhadel's approval
        $pendingReservations = Reservation::with(['user', 'venue'])
            ->where('status', 'pending_mhadel')
            ->where('iosa_approved', true)
            ->orderBy('iosa_approved_at', 'desc')
            ->get();
            
        // Get counts for dashboard stats
        $pendingCount = Reservation::where('status', 'pending_mhadel')->where('iosa_approved', true)->count();
        $approvedCount = Reservation::where('status', 'approved')->count();
        $rejectedCount = Reservation::where('status', 'rejected')->count();
        $totalCount = Reservation::count();
        
        return view('mhadel.dashboard', compact(
            'pendingReservations',
            'pendingCount',
            'approvedCount',
            'rejectedCount',
            'totalCount'
        ));
    }
    
    /**
     * Display Ms. Mhadel's calendar view
     */
    public function calendar()
    {
        return view('mhadel.calendar');
    }
    
    /**
     * Display Ms. Mhadel's reservation history table
     */
    public function history()
    {
        $reservations = Reservation::with(['user', 'venue'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('mhadel.history', compact('reservations'));
    }
    
    /**
     * Display Ms. Mhadel's pending reservations table
     */
    public function pending()
    {
        $pendingReservations = Reservation::with(['user', 'venue'])
            ->where('status', 'pending_mhadel')
            ->where('iosa_approved', true)
            ->orderBy('iosa_approved_at', 'desc')
            ->get();
            
        return view('mhadel.pending', compact('pendingReservations'));
    }
    
    /**
     * Get reservations for calendar display
     */
    public function getReservations()
    {
        // Fetch all reservations from the database with relationships
        $reservations = Reservation::with(['user', 'venue', 'equipments', 'files'])->get();
        
        // Format reservations for FullCalendar
        $events = $reservations->map(function($reservation) {
            // Determine class based on status
            $className = 'reservation-pending';
            if ($reservation->status === 'approved') {
                $className = 'reservation-approved';
            } elseif ($reservation->status === 'rejected') {
                $className = 'reservation-rejected';
            } elseif ($reservation->status === 'pending_mhadel') {
                $className = 'reservation-pending_mhadel';
            }
            
            // Format equipment with quantities
            $equipment = [];
            if ($reservation->equipments) {
                $equipment = $reservation->equipments->map(function($equipment) {
                    return [
                        'id' => $equipment->id,
                        'name' => $equipment->name,
                        'quantity' => $equipment->pivot->quantity_requested,
                        'description' => $equipment->description
                    ];
                })->toArray();
            }
            
            // Format files
            $files = [];
            if ($reservation->files) {
                $files = $reservation->files->map(function($file) {
                    return [
                        'id' => $file->id,
                        'original_name' => $file->original_name,
                        'file_name' => $file->file_name,
                        'file_type' => $file->file_type,
                        'file_size' => $file->file_size,
                        'download_url' => route('mhadel.file.download', $file->id)
                    ];
                })->toArray();
            }
            
            // Return formatted event
            return [
                'id' => $reservation->id,
                'title' => $reservation->title . ' - ' . ($reservation->venue ? $reservation->venue->name : 'Unknown Venue'),
                'start' => $reservation->start_time,
                'end' => $reservation->end_time,
                'description' => $reservation->purpose,
                'venue' => $reservation->venue ? $reservation->venue->name : 'Unknown Venue',
                'contact' => $reservation->user ? $reservation->user->name : 'Unknown User',
                'capacity' => $reservation->capacity,
                'equipment' => $equipment,
                'files' => $files,
                'status' => $reservation->status,
                'className' => $className,
                'editable' => false
            ];
        });
        
        return response()->json($events);
    }
    
    /**
     * Get a specific reservation details
     */
    public function getReservation($id)
    {
        $reservation = Reservation::with(['venue', 'user'])->findOrFail($id);
        return response()->json($reservation);
    }
    
    /**
     * Update reservation status
     */
    public function updateStatus(Request $request, $id)
    {
        // Validate the request
        $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);
        
        try {
            $reservation = Reservation::findOrFail($id);
            
            // Check if the reservation is in the correct state for Ms. Mhadel approval
            if ($reservation->status !== 'pending_mhadel' || !$reservation->iosa_approved) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reservation is not ready for final approval.'
                ], 400);
            }
            
            // Update the status
            $reservation->status = $request->status;
            $reservation->save();
            
            // Log the action
            Log::info('Ms. Mhadel updated reservation status', [
                'reservation_id' => $reservation->id,
                'old_status' => $reservation->getOriginal('status'),
                'new_status' => $reservation->status,
                'updated_by' => 'Ms. Mhadel'
            ]);
            
            return response()->json([
                'success' => true, 
                'message' => 'Reservation ' . $request->status . ' successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Error updating reservation status in Ms. Mhadel', [
                'reservation_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update reservation status: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Download a reservation file (Ms. Mhadel access)
     */
    public function downloadFile($id)
    {
        try {
            $file = \App\Models\ReservationFile::findOrFail($id);
            
            // Check if file exists
            $filePath = $file->full_path;
            if (!file_exists($filePath)) {
                abort(404, 'File not found');
            }
            
            // Return file download response
            return response()->download($filePath, $file->original_name);
            
        } catch (\Exception $e) {
            abort(404, 'File not found');
        }
    }
}
