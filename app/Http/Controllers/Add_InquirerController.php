<?php

namespace App\Http\Controllers;

use App\Models\Inquirer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema; // Add this import
use Illuminate\Validation\Rule;
use Exception;
use Illuminate\Support\Facades\Log;

class Add_InquirerController extends Controller
{
    /**
     * Display a listing of the inquirers.
     */
    public function index()
    {
        $inquirers = Inquirer::paginate(10); // Change 10 to your desired number of items per page
        return view('venue.venue_settings', compact('inquirers'));
    }

    /**
     * Store a newly created inquirer in storage.
     */
    public function store(Request $request)
    {
        try {
            // Check if the inquirers table has the email column
            $hasEmailColumn = Schema::hasColumn('inquirers', 'email'); // Remove the backslash
            
            $validationRules = [
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'role' => 'required|string',
                'status' => 'required|in:active,inactive',
            ];
            
            // Only add email validation if the column exists
            if ($hasEmailColumn) {
                $validationRules['email'] = 'required|string|email|max:255|unique:inquirers';
            }
            
            $validationRules['password'] = 'required|string|min:8';
            
            $validated = $request->validate($validationRules);
            
            $validated['password'] = Hash::make($validated['password']);
            
            $inquirer = Inquirer::create($validated);
            
            return response()->json([
                'success' => true,
                'message' => 'Inquirer created successfully',
                'inquirer' => $inquirer
            ]);
        } catch (Exception $e) {
            Log::error('Error creating inquirer: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error creating inquirer: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified inquirer.
     */
    public function show($id)
    {
        try {
            $inquirer = Inquirer::findOrFail($id);
            return response()->json($inquirer);
        } catch (Exception $e) {
            Log::error('Error retrieving inquirer: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving inquirer: ' . $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified inquirer in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $inquirer = Inquirer::findOrFail($id);

            $validated = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    Rule::unique('inquirers')->ignore($id),
                ],
                'role' => 'required|string',
                'status' => 'required|in:active,inactive',
            ]);

            if ($request->filled('password')) {
                $validated['password'] = Hash::make($request->password);
            }

            $inquirer->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Inquirer updated successfully',
                'inquirer' => $inquirer
            ]);
        } catch (Exception $e) {
            Log::error('Error updating inquirer: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error updating inquirer: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified inquirer from storage.
     */
    public function destroy($id)
    {
        try {
            $inquirer = Inquirer::findOrFail($id);
            $inquirer->delete();

            return response()->json([
                'success' => true,
                'message' => 'Inquirer deleted successfully'
            ]);
        } catch (Exception $e) {
            Log::error('Error deleting inquirer: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error deleting inquirer: ' . $e->getMessage()
            ], 500);
        }
    }
}