<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservationStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $reservation;
    public $user;
    public $venue;
    public $status;
    public $adminName;
    public $remarks;

    /**
     * Create a new message instance.
     */
    public function __construct($reservation, $user, $status, $adminName, $venue = null, $remarks = null)
    {
        $this->reservation = $reservation;
        $this->user = $user;
        $this->venue = $venue;
        $this->status = $status;
        $this->adminName = $adminName;
        $this->remarks = $remarks;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $statusText = ucfirst($this->status);
        return new Envelope(
            subject: "Reservation {$statusText} - PCC Venue Reservation",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.reservation-status',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
