<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Venue Reservation Confirmation</title>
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
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            background-color: #ffc107;
            color: #856404;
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
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #8B1818;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 15px 0;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <div class="logo">PCC</div>
            <h1>Venue Reservation Confirmation</h1>
            <p>Pasig Catholic College</p>
        </div>

        <!-- Greeting -->
        <div class="content">
            <p>Dear <strong>{{ $user->name ?? 'Valued User' }}</strong>,</p>
            
            <p>Thank you for submitting your venue reservation request. We have received your application and it is currently being processed.</p>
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
                <span class="detail-label">Expected Attendees:</span>
                <span class="detail-value">{{ $reservation->expected_attendees ?? 'N/A' }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Status:</span>
                <span class="detail-value">
                    <span class="status-badge">{{ $reservation->status ?? 'Pending' }}</span>
                </span>
            </div>
            
            @if($reservation->description)
            <div class="detail-row">
                <span class="detail-label">Description:</span>
                <span class="detail-value">{{ $reservation->description }}</span>
            </div>
            @endif
        </div>

        <!-- Next Steps -->
        <div class="content">
            <h3 style="color: #8B1818;">📋 What Happens Next?</h3>
            <ul style="color: #555; line-height: 1.8;">
                <li><strong>Review Process:</strong> Your request will be reviewed by our venue management team</li>
                <li><strong>Approval Timeline:</strong> You will receive an update within 2-3 business days</li>
                <li><strong>Notification:</strong> We'll send you an email once your reservation is approved or if we need additional information</li>
                <li><strong>Confirmation:</strong> Upon approval, you'll receive final confirmation with additional details</li>
            </ul>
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
            <p><strong>Pasig Catholic College College</strong><br>
            Venue Reservation System<br>
            This is an automated message. Please do not reply directly to this email.</p>
            
            <p style="font-size: 12px; color: #999; margin-top: 15px;">
                &copy; {{ date('Y') }} Pasig Catholic College College. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
