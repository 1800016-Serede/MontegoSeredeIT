<?php

namespace App\Mail;

use App\Models\EventBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class EventTicketConfirmation extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public EventBooking $booking) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Ticket: ' . $this->booking->event->name . ' [' . $this->booking->booking_ref . ']',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.event-ticket-confirmation',
            with: [
                'booking' => $this->booking,
                'event'   => $this->booking->event,
                'tier'    => $this->booking->ticketTier,
            ],
        );
    }

    public function attachments(): array
    {
        $attachments = [];

        if (
            $this->booking->pdf_ticket_path &&
            Storage::disk('local')->exists($this->booking->pdf_ticket_path)
        ) {
            $attachments[] = Attachment::fromStorageDisk('local', $this->booking->pdf_ticket_path)
                ->as('ticket-' . $this->booking->booking_ref . '.pdf')
                ->withMime('application/pdf');
        }

        return $attachments;
    }
}
