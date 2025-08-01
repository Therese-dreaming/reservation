<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Venue;
use App\Models\User;
use App\Services\EmailNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class User_ReservationController extends Controller
{
    public function index()
    {
        $venues = Venue::all();
        return view('user.user_reservation', compact('venues'));
    }

    public function create(Request $request)
    {
        // Check if user profile is complete before allowing reservation
        $user = Auth::user();
        if (!$user || !$user->hasCompleteProfile()) {
            return response()->json([
                'success' => false,
                'message' => 'Please complete your profile information before making a reservation.',
                'missing_fields' => $user ? $user->getMissingProfileFields() : ['profile_incomplete'],
                'redirect_to_settings' => true
            ], 422);
        }

        // Validate the request
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'venue_id' => 'required|exists:venues,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'capacity' => 'required|integer|min:1',
            'purpose' => 'required|string',
            'equipment' => 'nullable|string', // Changed from array to string since we send JSON
            'files.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240', // 10MB max
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        // Check for time conflicts before creating
        $conflictingReservation = $this->checkTimeConflict(
            $request->venue_id,
            $request->start_time,
            $request->end_time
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

        try {
            // Parse equipment data from FormData
            $equipment = [];
            if ($request->has('equipment')) {
                $equipment = json_decode($request->equipment, true) ?? [];
            }
            
            Log::info('Reservation creation request', [
                'equipment' => $equipment,
                'request_data' => $request->except(['equipment'])
            ]);
            
            // Create the reservation
            $reservation = Reservation::create([
                'title' => $request->title,
                'venue_id' => $request->venue_id,
                'user_id' => Auth::id(),
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'capacity' => $request->capacity,
                'purpose' => $request->purpose,
                'status' => 'pending'
            ]);
            
            // Attach equipment to the reservation through pivot table
            if (!empty($equipment)) {
                foreach ($equipment as $equipmentItem) {
                    // Get the equipment
                    $equipmentModel = \App\Models\Equipment::find($equipmentItem['equipment_id']);
                    
                    if (!$equipmentModel) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Equipment not found.'
                        ], 400);
                    }
                    
                    // Check if requested quantity is available
                    $availableQuantity = $equipmentModel->getAvailableQuantityForDateRange($request->start_time, $request->end_time);
                    
                    if ($equipmentItem['quantity'] > $availableQuantity) {
                        return response()->json([
                            'success' => false,
                            'message' => "Equipment '{$equipmentModel->name}' is not available in the requested quantity. Available: {$availableQuantity}, Requested: {$equipmentItem['quantity']}."
                        ], 400);
                    }
                    
                    $reservation->equipments()->attach($equipmentItem['equipment_id'], [
                        'quantity_requested' => $equipmentItem['quantity']
                    ]);
                }
            }
            
            // Handle file uploads
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $filePath = $file->storeAs('reservation_files', $fileName, 'public');
                    
                    $reservation->files()->create([
                        'original_name' => $file->getClientOriginalName(),
                        'file_name' => $fileName,
                        'file_path' => $filePath,
                        'file_type' => $file->getClientMimeType(),
                        'file_size' => $file->getSize()
                    ]);
                }
            }
            
            Log::info('Reservation created successfully', [
                'reservation_id' => $reservation->id,
                'attached_equipment' => $reservation->equipments()->withPivot('quantity_requested')->get()
            ]);

            // Load the venue and user for email
            $venue = Venue::find($request->venue_id);
            $user = Auth::user();

            // Send confirmation email to user
            if ($user && $user->email) {
                $emailService = new EmailNotificationService();
                
                // Convert reservation to email-friendly format
                $emailReservation = (object) [
                    'id' => $reservation->id,
                    'event_name' => $reservation->title,
                    'venue' => $venue->name ?? 'Unknown Venue',
                    'event_date' => date('Y-m-d', strtotime($reservation->start_time)),
                    'start_time' => date('H:i', strtotime($reservation->start_time)),
                    'end_time' => date('H:i', strtotime($reservation->end_time)),
                    'expected_attendees' => $reservation->capacity,
                    'status' => $reservation->status,
                    'description' => $reservation->purpose
                ];

                // Send confirmation email
                $emailSent = $emailService->sendReservationConfirmation($emailReservation, $user, $venue);
                
                if ($emailSent) {
                    Log::info('Reservation confirmation email sent', [
                        'reservation_id' => $reservation->id,
                        'user_email' => $user->email
                    ]);
                } else {
                    Log::warning('Failed to send reservation confirmation email', [
                        'reservation_id' => $reservation->id,
                        'user_email' => $user->email
                    ]);
                }

                // Send notification to admins
                $adminEmailSent = $emailService->sendAdminNotification($emailReservation, $user, $venue);
                
                if ($adminEmailSent) {
                    Log::info('Admin notification emails sent for new reservation', [
                        'reservation_id' => $reservation->id
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Reservation request submitted successfully! A confirmation email has been sent.',
                'data' => $reservation
            ]);
        } catch (\Exception $e) {
            Log::error('Error creating reservation', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating your reservation. Please try again.',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    public function history()
    {
        $reservations = Reservation::where('user_id', Auth::id())
            ->with('venue')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('user.user_history', compact('reservations'));
    }


    /**
     * Get all reservations for calendar display
     */
    public function getReservations()
    {
        $reservations = Reservation::with(['venue', 'equipments'])->get();
        
        $events = [];
        foreach ($reservations as $reservation) {
            // Parse dates and ensure they're in the correct timezone
            $startTime = \Carbon\Carbon::parse($reservation->start_time, 'Asia/Manila');
            $endTime = \Carbon\Carbon::parse($reservation->end_time, 'Asia/Manila');
            
            // If the end time is 00:00:00, it means it's the start of the next day
            // We should set it to 23:59:59 of the previous day for proper calendar display
            if ($endTime->format('H:i:s') === '00:00:00') {
                $endTime = $endTime->subDay()->setTime(23, 59, 59);
            }
            
            // Format equipment data for display
            $equipmentList = $reservation->equipments->map(function($equipment) {
                return $equipment->name . ' (Qty: ' . $equipment->pivot->quantity_requested . ')';
            })->join(', ');
            
            $events[] = [
                'id' => $reservation->id,
                'title' => $reservation->title . ' - ' . ($reservation->venue ? $reservation->venue->name : 'Unknown Venue'),
                'start' => $startTime->toISOString(),
                'end' => $endTime->toISOString(),
                'description' => $reservation->purpose,
                'venue' => $reservation->venue ? $reservation->venue->name : 'Unknown Venue',
                'capacity' => $reservation->capacity,
                'status' => $reservation->status,
                'equipment' => $equipmentList ?: 'No equipment requested',
                'className' => 'reservation-' . $reservation->status,
                'editable' => false
            ];
        }
        
        return response()->json($events);
    }

    public function update(Request $request, $id)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'venue_id' => 'required|exists:venues,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'capacity' => 'required|integer|min:1',
            'purpose' => 'required|string',
            'equipment' => 'nullable|string', // Changed from array to string since we send JSON
            'files.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240', // 10MB max
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }
    
        try {
            // Find the reservation
            $reservation = Reservation::findOrFail($id);
            
            // Check if the reservation belongs to the current user
            if ($reservation->user_id != Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not authorized to update this reservation'
                ], 403);
            }
            
            // Check if the reservation is still pending
            if ($reservation->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only pending reservations can be updated'
                ], 400);
            }
            
            // Check for time conflicts (excluding current reservation)
            $conflictingReservation = $this->checkTimeConflict(
                $request->venue_id,
                $request->start_time,
                $request->end_time,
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
            
            // Update the reservation
            $reservation->update([
                'title' => $request->title,
                'venue_id' => $request->venue_id,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'capacity' => $request->capacity,
                'purpose' => $request->purpose,
            ]);
            
            // Update equipment through pivot table
            $equipment = [];
            if ($request->has('equipment')) {
                $equipment = json_decode($request->equipment, true) ?? [];
            }
            
            // Detach all existing equipment
            $reservation->equipments()->detach();
            
            // Attach new equipment
            if (!empty($equipment)) {
                foreach ($equipment as $equipmentItem) {
                    // Get the equipment
                    $equipmentModel = \App\Models\Equipment::find($equipmentItem['equipment_id']);
                    
                    if (!$equipmentModel) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Equipment not found.'
                        ], 400);
                    }
                    
                    // Check if requested quantity is available (excluding current reservation)
                    $availableQuantity = $equipmentModel->getAvailableQuantityForDateRange($request->start_time, $request->end_time);
                    
                    // Add back the quantity from current reservation if it's the same equipment
                    $currentQuantity = $reservation->equipments()
                        ->where('equipment_id', $equipmentItem['equipment_id'])
                        ->first();
                    
                    if ($currentQuantity) {
                        $availableQuantity += $currentQuantity->pivot->quantity_requested;
                    }
                    
                    if ($equipmentItem['quantity'] > $availableQuantity) {
                        return response()->json([
                            'success' => false,
                            'message' => "Equipment '{$equipmentModel->name}' is not available in the requested quantity. Available: {$availableQuantity}, Requested: {$equipmentItem['quantity']}."
                        ], 400);
                    }
                    
                    $reservation->equipments()->attach($equipmentItem['equipment_id'], [
                        'quantity_requested' => $equipmentItem['quantity']
                    ]);
                }
            }
    
            return response()->json([
                'success' => true,
                'message' => 'Reservation updated successfully!',
                'data' => $reservation
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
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
