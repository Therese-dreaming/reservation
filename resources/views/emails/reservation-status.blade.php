<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation {{ ucfirst($status) }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .email-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #8B1818;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 15px;
            background-color: #8B1818;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }
        .header h1 {
            color: #8B1818;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            color: #666;
            margin: 5px 0 0;
        }
        .status-approved {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
        }
        .status-cancelled {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
        }
        .status-pending {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
        }
        .content {
            margin: 20px 0;
        }
        .reservation-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #8B1818;
        }
        .reservation-details h3 {
            color: #8B1818;
            margin-top: 0;
            font-size: 18px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: bold;
            color: #555;
            width: 40%;
        }
        .detail-value {
            color: #333;
            width: 60%;
            text-align: right;
        }
        .remarks-section {
            background-color: #e9ecef;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .remarks-section h4 {
            color: #8B1818;
            margin-top: 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 14px;
        }
        .contact-info {
            background-color: #8B1818;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
        }
        .icon {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .approved-icon {
            color: #28a745;
        }
        .cancelled-icon {
            color: #dc3545;
        }
        .pending-icon {
            color: #ffc107;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <div class="logo">PCC</div>
            <h1>Reservation {{ ucfirst($status) }}</h1>
            <p>Pasig Catholic College</p>
        </div>

        <!-- Status Alert -->
        <div class="status-{{ $status }}">
            <div class="icon">
                @if($status === 'approved')
                    <span class="approved-icon">✅</span>
                @elseif($status === 'cancelled' || $status === 'rejected')
                    <span class="cancelled-icon">❌</span>
                @else
                    <span class="pending-icon">⏳</span>
                @endif
            </div>
            
            <h2 style="margin: 10px 0;">
                @if($status === 'approved')
                    🎉 Great News! Your Reservation is Approved
                @elseif($status === 'cancelled' || $status === 'rejected')
                    Reservation {{ ucfirst($status) }}
                @else
                    Reservation Status Update
                @endif
            </h2>
            
            <p style="margin: 0; font-size: 16px;">
                @if($status === 'approved')
                    Your venue reservation request has been approved and confirmed.
                @elseif($status === 'cancelled')
                    Your venue reservation has been cancelled.
                @elseif($status === 'rejected')
                    Unfortunately, your venue reservation request has been declined.
                @else
                    Your reservation status has been updated to: <strong>{{ ucfirst($status) }}</strong>
                @endif
            </p>
        </div>

        <!-- Greeting -->
        <div class="content">
            <p>Dear <strong>{{ $user->name ?? 'Valued User' }}</strong>,</p>
            
            @if($status === 'approved')
                <p>We're pleased to inform you that your venue reservation has been <strong>approved</strong>! Your event is now confirmed and scheduled.</p>
            @elseif($status === 'cancelled')
                <p>This email confirms that your venue reservation has been <strong>cancelled</strong> as requested.</p>
            @elseif($status === 'rejected')
                <p>After careful review, we regret to inform you that your venue reservation request cannot be approved at this time.</p>
            @else
                <p>We're writing to update you on the status of your venue reservation request.</p>
            @endif
        </div>

        <!-- Reservation Details -->
        <div class="reservation-details">
            <h3>📋 Reservation Details</h3>
            
            <div class="detail-row">
                <span class="detail-label">Reservation ID:</span>
                <span class="detail-value"><strong>#{{ $reservation->id ?? 'N/A' }}</strong></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Event Name:</span>
                <span class="detail-value">{{ $reservation->event_name ?? 'N/A' }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Venue:</span>
                <span class="detail-value">{{ $venue->name ?? $reservation->venue ?? 'N/A' }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Date:</span>
                <span class="detail-value">{{ $reservation->event_date ? \Carbon\Carbon::parse($reservation->event_date)->format('F j, Y') : 'N/A' }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Time:</span>
                <span class="detail-value">
                    {{ $reservation->start_time ?? 'N/A' }} - {{ $reservation->end_time ?? 'N/A' }}
                </span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Status:</span>
                <span class="detail-value"><strong>{{ ucfirst($status) }}</strong></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Updated By:</span>
                <span class="detail-value">{{ $adminName }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Updated On:</span>
                <span class="detail-value">{{ \Carbon\Carbon::now()->format('F j, Y \a\t g:i A') }}</span>
            </div>
        </div>

        <!-- Remarks Section -->
        @if($remarks)
        <div class="remarks-section">
            <h4>💬 Additional Notes</h4>
            <p style="margin: 0; font-style: italic;">"{{ $remarks }}"</p>
        </div>
        @endif

        <!-- Next Steps -->
        <div class="content">
            @if($status === 'approved')
                <h3 style="color: #8B1818;">📋 Next Steps</h3>
                <ul style="color: #555; line-height: 1.8;">
                    <li><strong>Event Preparation:</strong> Begin planning and preparing for your event</li>
                    <li><strong>Setup Coordination:</strong> Contact our facilities team if you need special setup arrangements</li>
                    <li><strong>Final Check:</strong> Confirm all details with our venue coordinator 24 hours before your event</li>
                    <li><strong>Enjoy Your Event:</strong> We're here to ensure everything runs smoothly!</li>
                </ul>
            @elseif($status === 'cancelled' || $status === 'rejected')
                <h3 style="color: #8B1818;">📋 Alternative Options</h3>
                <ul style="color: #555; line-height: 1.8;">
                    <li><strong>Alternative Dates:</strong> Consider submitting a new request for different dates</li>
                    <li><strong>Alternative Venues:</strong> Check availability of other venues that might suit your needs</li>
                    <li><strong>Consultation:</strong> Contact our team to discuss other available options</li>
                    <li><strong>Future Bookings:</strong> Plan ahead for better availability</li>
                </ul>
            @endif
        </div>

        <!-- Contact Information -->
        <div class="contact-info">
            <h4 style="margin-top: 0;">📞 Need Help?</h4>
            <p style="margin: 5px 0;">Contact our Venue Management Team</p>
            <p style="margin: 5px 0;"><strong>Email:</strong> venues@pcc.edu.ph</p>
            <p style="margin: 5px 0;"><strong>Phone:</strong> (02) 8xxx-xxxx</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Pasig Catholic College</strong><br>
            Venue Reservation System<br>
            This is an automated message. Please do not reply directly to this email.</p>
            
            <p style="font-size: 12px; color: #999; margin-top: 15px;">
                &copy; {{ date('Y') }} Pasig Catholic College. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
