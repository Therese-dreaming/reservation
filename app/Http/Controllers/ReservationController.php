<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use Illuminate\Support\Facades\Validator;

class ReservationController extends Controller
{
    public function create(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'venue_id' => 'required|exists:venues,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'capacity' => 'required|integer|min:1',
            'purpose' => 'required|string',
            'user_id' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        // Create new reservation
        $reservation = new Reservation();
        $reservation->title = $request->title;
        $reservation->venue_id = $request->venue_id;
        $reservation->start_time = $request->start_time;
        $reservation->end_time = $request->end_time;
        $reservation->capacity = $request->capacity;
        $reservation->purpose = $request->purpose;
        $reservation->equipment = json_encode($request->equipment);
        $reservation->user_id = $request->user_id;
        $reservation->status = 'pending';
        $reservation->save();

        return response()->json([
            'success' => true,
            'message' => 'Reservation created successfully',
            'reservation' => $reservation
        ]);
    }
}