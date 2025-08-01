<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\ReservationFile;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class IosaCalendarController extends Controller
{
    public function index()
    {
        // Return the calendar view
        return view('iosa.iosa_calendar');
    }
    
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
            } elseif ($reservation->status === 'pending_drjavier') {
                $className = 'reservation-pending_drjavier';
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
                        'download_url' => route('iosa.file.download', $file->id)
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
    
    public function updateStatus(Request $request, $id)
    {
        // Validate the request
        $request->validate([
            'status' => 'required|in:pending,approved,rejected'
        ]);
        
        try {
            // Find the reservation
            $reservation = Reservation::findOrFail($id);
            
            // Check if the reservation is in a state that can be updated by IOSA
            if ($reservation->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Reservation status cannot be changed. It is no longer pending.'
                ], 400);
            }
            
            // Update the status
            $reservation->status = $request->status;
            
            // If approved by IOSA, set a flag to indicate it needs Ms. Mhadel's approval
            if ($request->status === 'approved') {
                $reservation->iosa_approved = true;
                $reservation->iosa_approved_at = Carbon::now();
                $reservation->status = 'pending_mhadel'; // New status for Ms. Mhadel approval
            }
            
            $reservation->save();
            
            // Log the action
            Log::info('IOSA updated reservation status', [
                'reservation_id' => $reservation->id,
                'old_status' => $reservation->getOriginal('status'),
                'new_status' => $reservation->status,
                'updated_by' => 'IOSA'
            ]);
            
            return response()->json([
                'success' => true,
                'message' => $request->status === 'approved' 
                    ? 'Reservation approved and forwarded to Ms. Mhadel for final approval' 
                    : 'Reservation rejected successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error updating reservation status in IOSA', [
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
     * Download a reservation file (IOSA access)
     *
     * @param int $id
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadFile($id)
    {
        try {
            $file = ReservationFile::findOrFail($id);
            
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
    
    /**
     * Create a new reservation (IOSA access)
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createReservation(Request $request)
    {
        try {
            // Validate the request
            $request->validate([
                'title' => 'required|string|max:255',
                'venue_id' => 'required|exists:venues,id',
                'start_time' => 'required|date|after:now',
                'end_time' => 'required|date|after:start_time',
                'capacity' => 'required|integer|min:1',
                'purpose' => 'required|string',
                'equipment' => 'nullable|string',
                'files.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240'
            ]);
            
            // Check for time conflicts
            $conflictingReservation = Reservation::where('venue_id', $request->venue_id)
                ->where('status', '!=', 'rejected')
                ->where(function($query) use ($request) {
                    $query->where(function($q) use ($request) {
                        $q->where('start_time', '<=', $request->start_time)
                          ->where('end_time', '>', $request->start_time);
                    })->orWhere(function($q) use ($request) {
                        $q->where('start_time', '<', $request->end_time)
                          ->where('end_time', '>=', $request->end_time);
                    })->orWhere(function($q) use ($request) {
                        $q->where('start_time', '>=', $request->start_time)
                          ->where('end_time', '<=', $request->end_time);
                    });
                })
                ->first();
            
            if ($conflictingReservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'There is a conflicting reservation for this venue and time period.'
                ], 400);
            }
            
            // Create the reservation
            $reservation = Reservation::create([
                'title' => $request->title,
                'venue_id' => $request->venue_id,
                'user_id' => auth()->id(), // IOSA user ID
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'capacity' => $request->capacity,
                'purpose' => $request->purpose,
                'status' => 'pending' // IOSA created reservations start as pending
            ]);
            
            // Attach equipment if provided
            if ($request->equipment) {
                $equipment = json_decode($request->equipment, true);
                if (is_array($equipment)) {
                    foreach ($equipment as $equipmentItem) {
                        // Get the equipment
                        $equipmentModel = Equipment::find($equipmentItem['equipment_id']);
                        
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
                        'file_type' => $file->getMimeType(),
                        'file_size' => $file->getSize()
                    ]);
                }
            }
            
            // Log the action
            Log::info('IOSA created reservation', [
                'reservation_id' => $reservation->id,
                'title' => $reservation->title,
                'venue_id' => $reservation->venue_id,
                'created_by' => 'IOSA'
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Reservation created successfully!',
                'data' => $reservation
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error creating reservation in IOSA', [
                'error' => $e->getMessage(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create reservation: ' . $e->getMessage()
            ], 500);
        }
    }
}