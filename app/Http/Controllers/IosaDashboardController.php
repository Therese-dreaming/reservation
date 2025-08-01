<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\User;
use App\Models\Venue;
use App\Services\EmailNotificationService;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class IosaDashboardController extends Controller
{
    public function index()
    {
        // Count reservations by status
        $pendingCount = Reservation::where('status', 'pending')->count();
        $approvedCount = Reservation::where('status', 'approved')->count();
        $rejectedCount = Reservation::where('status', 'rejected')->count();
        $totalCount = Reservation::count();
        
        // Count today's events
        $todayCount = Reservation::whereDate('start_time', Carbon::today())
            ->where('status', 'approved')
            ->count();
            
        // Get venue statistics
        $venueStats = DB::table('reservations')
            ->join('venues', 'reservations.venue_id', '=', 'venues.id')
            ->select('venues.name', DB::raw('count(*) as count'))
            ->groupBy('venues.name')
            ->pluck('count', 'name')
            ->toArray();
        
        // Get monthly statistics (last 6 months)
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthName = $month->format('M Y');
            $monthlyStats[$monthName] = Reservation::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
        }
        
        // Get time distribution statistics
        $timeSlots = [
            'Morning (6-9 AM)' => [6, 9],
            'Mid-Morning (9-12 PM)' => [9, 12],
            'Afternoon (12-3 PM)' => [12, 15],
            'Late Afternoon (3-6 PM)' => [15, 18],
            'Evening (6-9 PM)' => [18, 21],
            'Night (9 PM-12 AM)' => [21, 24]
        ];
        
        $timeStats = [];
        foreach ($timeSlots as $slot => $hours) {
            $timeStats[$slot] = Reservation::whereRaw("HOUR(start_time) >= ?", [$hours[0]])
                ->whereRaw("HOUR(start_time) < ?", [$hours[1]])
                ->count();
        }
            
        // Get recent reservations
        $recentReservations = Reservation::with(['user', 'venue'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
            
        return view('iosa.iosa_dashboard', compact(
            'pendingCount', 
            'approvedCount', 
            'rejectedCount', 
            'totalCount', 
            'todayCount', 
            'venueStats', 
            'monthlyStats', 
            'timeStats', 
            'recentReservations'
        ));
    }
    
    public function calendar()
    {
        return view('iosa.iosa_calendar');
    }
    
    public function getReservations()
    {
        $reservations = Reservation::with(['user', 'venue'])->get();
        
        $events = $reservations->map(function($reservation) {
            return [
                'id' => $reservation->id,
                'title' => $reservation->title,
                'start' => $reservation->start_time,
                'end' => $reservation->end_time,
                'venue' => $reservation->venue->name,
                'requester' => $reservation->user->name,
                'status' => $reservation->status,
                'className' => $this->getStatusClass($reservation->status)
            ];
        });
        
        return response()->json($events);
    }
    
    public function updateStatus(Request $request, $id)
    {
        try {
            $reservation = Reservation::with(['user', 'venue'])->findOrFail($id);
            $oldStatus = $reservation->status;
            $newStatus = $request->status;
            $remarks = $request->remarks ?? null;
            
            // Update the status
            $reservation->status = $newStatus;
            $reservation->save();
            
            // Send email notification if status changed and user exists
            if ($oldStatus !== $newStatus && $reservation->user && $reservation->user->email) {
                $emailService = new EmailNotificationService();
                $adminUser = Auth::user();
                $adminName = $adminUser ? $adminUser->name : 'IOSA Administrator';
                
                // Convert reservation to email-friendly format
                $emailReservation = (object) [
                    'id' => $reservation->id,
                    'event_name' => $reservation->title,
                    'venue' => $reservation->venue ? $reservation->venue->name : 'Unknown Venue',
                    'event_date' => date('Y-m-d', strtotime($reservation->start_time)),
                    'start_time' => date('H:i', strtotime($reservation->start_time)),
                    'end_time' => date('H:i', strtotime($reservation->end_time)),
                    'expected_attendees' => $reservation->capacity,
                    'status' => $newStatus,
                    'description' => $reservation->purpose
                ];
                
                // Send status update email
                $emailSent = $emailService->sendStatusUpdate(
                    $emailReservation, 
                    $reservation->user, 
                    $newStatus, 
                    $adminName, 
                    $reservation->venue, 
                    $remarks
                );
                
                if ($emailSent) {
                    Log::info('Status update email sent', [
                        'reservation_id' => $reservation->id,
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus,
                        'user_email' => $reservation->user->email,
                        'admin' => $adminName
                    ]);
                } else {
                    Log::warning('Failed to send status update email', [
                        'reservation_id' => $reservation->id,
                        'user_email' => $reservation->user->email
                    ]);
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Reservation status updated successfully!' . ($reservation->user && $reservation->user->email ? ' Email notification sent.' : '')
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error updating reservation status', [
                'reservation_id' => $id,
                'error' => $e->getMessage(),
                'admin_user' => Auth::id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the reservation status.'
            ], 500);
        }
    }
    
    private function getStatusClass($status)
    {
        switch($status) {
            case 'approved':
                return 'bg-green-100 text-green-800';
            case 'rejected':
                return 'bg-red-100 text-red-800';
            case 'pending':
            default:
                return 'bg-yellow-100 text-yellow-800';
        }
    }
    
    public function getReservation($id)
        {
            try {
                $reservation = Reservation::with(['user', 'venue'])
                    ->findOrFail($id);
                    
                return response()->json($reservation);
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Reservation not found',
                    'message' => $e->getMessage()
                ], 404);
            }
        }
    
    public function deleteReservation($id)
    {
        try {
            $reservation = Reservation::findOrFail($id);
            
            // Only allow deletion of approved or rejected reservations
            if ($reservation->status !== 'approved' && $reservation->status !== 'rejected') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only approved or rejected reservations can be deleted'
                ], 403);
            }
            
            $reservation->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Reservation deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete reservation: ' . $e->getMessage()
            ], 500);
        }
    }
}
