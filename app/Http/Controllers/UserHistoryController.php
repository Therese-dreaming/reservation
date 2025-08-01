<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\ReservationFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class UserHistoryController extends Controller
{
    /**
     * Display the user's reservation history
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Try multiple ways to get the user ID
        $user_id = session('user_id');
        
        // For debugging
        $debug = [
            'session_user_id' => $user_id,
            'auth_check' => Auth::check(),
            'session_all' => Session::all()
        ];
        
        // If no user_id in session, try to get from Auth
        if (!$user_id && Auth::check()) {
            $user_id = Auth::id();
            $debug['auth_id'] = $user_id;
        }
        
        // Get all reservations for the current user with all statuses
        // If we still don't have a user_id, this will return all reservations (for testing)
        $query = Reservation::with('venue')
            ->orderBy('created_at', 'desc');
            
        if ($user_id) {
            $query->where('user_id', $user_id);
        }
        
        $reservations = $query->get();
        $debug['reservation_count'] = $reservations->count();
        $debug['first_reservation'] = $reservations->first();
            
        return view('user.user_history', compact('reservations', 'debug'));
    }
    
    /**
     * Get a specific reservation details
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getReservation($id)
    {
        try {
            $reservation = Reservation::with(['venue', 'user', 'equipments', 'files'])
                ->findOrFail($id);
            
            // Check if the reservation belongs to the current user
            $user_id = session('user_id') ?? Auth::id();
            if ($user_id && $reservation->user_id != $user_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access to reservation details'
                ], 403);
            }
            
            // Format the response with all necessary details
            $response = [
                'success' => true,
                'id' => $reservation->id,
                'title' => $reservation->title,
                'venue' => $reservation->venue,
                'start_time' => $reservation->start_time,
                'end_time' => $reservation->end_time,
                'capacity' => $reservation->capacity,
                'purpose' => $reservation->purpose,
                'status' => $reservation->status,
                'created_at' => $reservation->created_at,
                'updated_at' => $reservation->updated_at,
                'user' => [
                    'name' => $reservation->user ? ($reservation->user->first_name . ' ' . $reservation->user->last_name) : 'Unknown User',
                    'email' => $reservation->user ? $reservation->user->email : 'Unknown',
                    'role' => $reservation->user ? $reservation->user->role : 'Unknown',
                    'department' => $reservation->user ? $reservation->user->department : 'Unknown'
                ],
                'venue_details' => [
                    'name' => $reservation->venue ? $reservation->venue->name : 'Unknown Venue',
                    'location' => $reservation->venue ? $reservation->venue->location : 'Unknown Location',
                    'capacity' => $reservation->venue ? $reservation->venue->capacity : 'Unknown'
                ],
                'formatted_date' => date('F d, Y', strtotime($reservation->start_time)),
                'formatted_start_time' => date('g:i A', strtotime($reservation->start_time)),
                'formatted_end_time' => date('g:i A', strtotime($reservation->end_time)),
                'formatted_created_at' => date('M d, Y \a\t g:i A', strtotime($reservation->created_at)),
                'duration' => $this->calculateDuration($reservation->start_time, $reservation->end_time),
                'equipment_list' => $reservation->equipments->map(function($equipment) {
                    return $equipment->name . ' (Qty: ' . $equipment->pivot->quantity_requested . ')';
                })->toArray(),
                'files_list' => $reservation->files->map(function($file) {
                    return [
                        'name' => $file->original_name,
                        'size' => $file->file_size,
                        'type' => $file->file_type,
                        'download_url' => $file->download_url
                    ];
                })->toArray()
            ];
            
            return response()->json($response);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving reservation details: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Calculate duration between two times
     *
     * @param string $startTime
     * @param string $endTime
     * @return string
     */
    private function calculateDuration($startTime, $endTime)
    {
        $start = new \DateTime($startTime);
        $end = new \DateTime($endTime);
        $interval = $start->diff($end);
        
        $hours = $interval->h;
        $minutes = $interval->i;
        
        if ($hours > 0 && $minutes > 0) {
            return $hours . ' hours and ' . $minutes . ' minutes';
        } elseif ($hours > 0) {
            return $hours . ' hour' . ($hours > 1 ? 's' : '');
        } elseif ($minutes > 0) {
            return $minutes . ' minute' . ($minutes > 1 ? 's' : '');
        } else {
            return 'Less than a minute';
        }
    }
    
    /**
     * Download a reservation file
     *
     * @param int $id
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadFile($id)
    {
        try {
            $file = ReservationFile::findOrFail($id);
            
            // Get the reservation to check ownership
            $reservation = $file->reservation;
            $user_id = session('user_id') ?? Auth::id();
            
            // Check if the user owns this reservation
            if ($user_id && $reservation->user_id != $user_id) {
                abort(403, 'Unauthorized access to file');
            }
            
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
