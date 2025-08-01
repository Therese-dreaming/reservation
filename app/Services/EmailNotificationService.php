<?php

namespace App\Services;

use App\Mail\VenueReservationMail;
use App\Mail\ReservationStatusMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Exception;

class EmailNotificationService
{
    /**
     * Send venue reservation confirmation email
     */
    public function sendReservationConfirmation($reservation, $user, $venue = null)
    {
        try {
            Log::info('Sending reservation confirmation email', [
                'reservation_id' => $reservation->id ?? 'unknown',
                'user_email' => $user->email ?? 'unknown',
                'user_name' => $user->name ?? 'unknown'
            ]);

            Mail::to($user->email)
                ->send(new VenueReservationMail($reservation, $user, $venue));

            Log::info('Reservation confirmation email sent successfully', [
                'reservation_id' => $reservation->id ?? 'unknown',
                'user_email' => $user->email ?? 'unknown'
            ]);

            return true;

        } catch (Exception $e) {
            Log::error('Failed to send reservation confirmation email', [
                'reservation_id' => $reservation->id ?? 'unknown',
                'user_email' => $user->email ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return false;
        }
    }

    /**
     * Send reservation status update email
     */
    public function sendStatusUpdate($reservation, $user, $status, $adminName, $venue = null, $remarks = null)
    {
        try {
            Log::info('Sending reservation status update email', [
                'reservation_id' => $reservation->id ?? 'unknown',
                'user_email' => $user->email ?? 'unknown',
                'status' => $status,
                'admin' => $adminName
            ]);

            Mail::to($user->email)
                ->send(new ReservationStatusMail($reservation, $user, $status, $adminName, $venue, $remarks));

            Log::info('Reservation status update email sent successfully', [
                'reservation_id' => $reservation->id ?? 'unknown',
                'user_email' => $user->email ?? 'unknown',
                'status' => $status
            ]);

            return true;

        } catch (Exception $e) {
            Log::error('Failed to send reservation status update email', [
                'reservation_id' => $reservation->id ?? 'unknown',
                'user_email' => $user->email ?? 'unknown',
                'status' => $status,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return false;
        }
    }

    /**
     * Send email to admin when new reservation is created
     */
    public function sendAdminNotification($reservation, $user, $venue = null)
    {
        try {
            $adminEmails = [
                'iosa@pcc.edu.ph',
                'gsu@pcc.edu.ph',
                'otp@pcc.edu.ph',
                'venues@pcc.edu.ph'
            ];

            Log::info('Sending admin notification email for new reservation', [
                'reservation_id' => $reservation->id ?? 'unknown',
                'user_email' => $user->email ?? 'unknown',
                'admin_emails' => $adminEmails
            ]);

            foreach ($adminEmails as $adminEmail) {
                try {
                    Mail::to($adminEmail)
                        ->send(new VenueReservationMail($reservation, $user, $venue));
                } catch (Exception $e) {
                    Log::warning('Failed to send admin notification to specific email', [
                        'admin_email' => $adminEmail,
                        'error' => $e->getMessage()
                    ]);
                    // Continue with other emails even if one fails
                }
            }

            Log::info('Admin notification emails sent successfully');
            return true;

        } catch (Exception $e) {
            Log::error('Failed to send admin notification emails', [
                'reservation_id' => $reservation->id ?? 'unknown',
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Test email configuration
     */
    public function testEmailConfiguration($testEmail = null)
    {
        try {
            $testEmail = $testEmail ?? 'test@pcc.edu.ph';
            
            Log::info('Testing email configuration', ['test_email' => $testEmail]);

            // Create a dummy reservation and user for testing
            $dummyReservation = (object) [
                'id' => 'TEST-001',
                'event_name' => 'Email Configuration Test',
                'venue' => 'Test Venue',
                'event_date' => now()->addDays(7)->format('Y-m-d'),
                'start_time' => '09:00',
                'end_time' => '17:00',
                'expected_attendees' => 50,
                'status' => 'pending',
                'description' => 'This is a test email to verify email configuration.'
            ];

            $dummyUser = (object) [
                'name' => 'Test User',
                'email' => $testEmail
            ];

            Mail::to($testEmail)
                ->send(new VenueReservationMail($dummyReservation, $dummyUser));

            Log::info('Test email sent successfully', ['test_email' => $testEmail]);
            return true;

        } catch (Exception $e) {
            Log::error('Email configuration test failed', [
                'test_email' => $testEmail ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return false;
        }
    }
}
