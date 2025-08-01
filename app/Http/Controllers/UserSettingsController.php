<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class UserSettingsController extends Controller
{
    /**
     * Display the user settings page
     */
    public function index()
    {
        $user = Auth::user();
        return view('user.user_settings', compact('user'));
    }

    /**
     * Get current user profile data
     */
    public function getProfile()
    {
        $user = Auth::user();
        
        return response()->json([
            'success' => true,
            'data' => [
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'role' => $user->role,
                'department' => $user->department,
                'last_login' => $user->updated_at ? $user->updated_at->format('M d, Y \a\t g:i A') : 'Never',
                'profile_complete' => $user->hasCompleteProfile()
            ]
        ]);
    }

    /**
     * Update user profile information
     */
    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'department' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = Auth::user();
            
            $user->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'role' => $request->role,
                'department' => $request->department,
            ]);

            // Update session data
            session([
                'user_name' => $user->first_name . ' ' . $user->last_name,
                'user_role' => $user->role
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully!',
                'data' => [
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'role' => $user->role,
                    'department' => $user->department,
                    'profile_complete' => $user->hasCompleteProfile()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating your profile. Please try again.',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update user password
     */
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = Auth::user();

            // Check if current password is correct
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Current password is incorrect.'
                ], 422);
            }

            // Update password
            $user->update([
                'password' => Hash::make($request->new_password)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password updated successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating your password. Please try again.',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check if user profile is complete
     */
    public function checkProfileComplete()
    {
        $user = Auth::user();
        
        return response()->json([
            'success' => true,
            'complete' => $user->hasCompleteProfile(),
            'missing_fields' => $user->getMissingProfileFields()
        ]);
    }
}
