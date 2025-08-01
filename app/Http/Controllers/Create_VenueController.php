<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Log;

class Create_VenueController extends Controller
{
    /**
     * Display the venue management page.
     */ 
    public function management()
    {
        $venues = Venue::all();
        return view('venue.venue_management', compact('venues'));
    }

    /**
     * Get all venues.
     */
    public function index()
    {
        $venues = Venue::all();
        return response()->json($venues);
    }

    /**
     * Store a newly created venue in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'capacity' => 'required|integer|min:1',
                'description' => 'nullable|string',
                'is_available' => 'nullable|boolean',
            ]);
            
            $venue = Venue::create($validated);
            
            return response()->json([
                'success' => true,
                'message' => 'Venue created successfully',
                'venue' => $venue
            ]);
        } catch (Exception $e) {
            Log::error('Error creating venue: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error creating venue: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified venue.
     */
    public function show($id)
    {
        try {
            $venue = Venue::findOrFail($id);
            return response()->json($venue);
        } catch (Exception $e) {
            Log::error('Error retrieving venue: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving venue: ' . $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified venue in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $venue = Venue::findOrFail($id);

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'capacity' => 'required|integer|min:1',
                'description' => 'nullable|string',
                'is_available' => 'nullable|boolean',
            ]);

            $venue->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Venue updated successfully',
                'venue' => $venue
            ]);
        } catch (Exception $e) {
            Log::error('Error updating venue: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error updating venue: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified venue from storage.
     */
    public function destroy($id)
    {
        try {
            $venue = Venue::findOrFail($id);
            $venue->delete();

            return response()->json([
                'success' => true,
                'message' => 'Venue deleted successfully'
            ]);
        } catch (Exception $e) {
            Log::error('Error deleting venue: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error deleting venue: ' . $e->getMessage()
            ], 500);
        }
    }

    public function calendar()
    {
        $venues = Venue::all();
        return view('venue.venue_calendar', compact('venues'));
    }
}
