<?php

namespace App\Http\Controllers;

use App\Services\EmailNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EmailTestController extends Controller
{
    public function testEmail(Request $request)
    {
        $testEmail = $request->input('email', 'test@pcc.edu.ph');
        
        $emailService = new EmailNotificationService();
        $result = $emailService->testEmailConfiguration($testEmail);
        
        if ($result) {
            return response()->json([
                'success' => true,
                'message' => "Test email sent successfully to {$testEmail}! Check your inbox."
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => "Failed to send test email to {$testEmail}. Please check your email configuration and logs."
            ], 500);
        }
    }
    
    public function testReservationEmail(Request $request)
    {
        $testEmail = $request->input('email', 'test@pcc.edu.ph');
        
        // Create test reservation data
        $testReservation = (object) [
            'id' => 'TEST-' . rand(100, 999),
            'event_name' => 'Test Venue Reservation',
            'venue' => 'Test Conference Room',
            'event_date' => now()->addDays(7)->format('Y-m-d'),
            'start_time' => '09:00',
            'end_time' => '17:00',
            'expected_attendees' => 25,
            'status' => 'pending',
            'description' => 'This is a test reservation to verify email functionality.'
        ];
        
        $testUser = (object) [
            'name' => 'Test User',
            'email' => $testEmail
        ];
        
        $emailService = new EmailNotificationService();
        $result = $emailService->sendReservationConfirmation($testReservation, $testUser);
        
        if ($result) {
            return response()->json([
                'success' => true,
                'message' => "Test reservation email sent successfully to {$testEmail}!"
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => "Failed to send test reservation email to {$testEmail}."
            ], 500);
        }
    }
    
    public function testStatusEmail(Request $request)
    {
        $testEmail = $request->input('email', 'test@pcc.edu.ph');
        $status = $request->input('status', 'approved');
        
        // Create test reservation data
        $testReservation = (object) [
            'id' => 'TEST-' . rand(100, 999),
            'event_name' => 'Test Status Update',
            'venue' => 'Test Conference Room',
            'event_date' => now()->addDays(7)->format('Y-m-d'),
            'start_time' => '09:00',
            'end_time' => '17:00',
            'expected_attendees' => 25,
            'status' => $status,
            'description' => 'This is a test status update email.'
        ];
        
        $testUser = (object) [
            'name' => 'Test User',
            'email' => $testEmail
        ];
        
        $emailService = new EmailNotificationService();
        $result = $emailService->sendStatusUpdate(
            $testReservation, 
            $testUser, 
            $status, 
            'Test Administrator',
            null,
            'This is a test status update with remarks.'
        );
        
        if ($result) {
            return response()->json([
                'success' => true,
                'message' => "Test status update email ({$status}) sent successfully to {$testEmail}!"
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => "Failed to send test status update email to {$testEmail}."
            ], 500);
        }
    }
}
