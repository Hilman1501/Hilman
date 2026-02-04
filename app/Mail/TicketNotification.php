<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $ticket;
    public $type;
    public $additionalData;

    /**
     * Create a new message instance.
     */
    public function __construct(Ticket $ticket, $type = 'created', $additionalData = [])
    {
        $this->ticket = $ticket;
        $this->type = $type;
        $this->additionalData = $additionalData;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = match($this->type) {
            'created' => '[New Ticket] ' . $this->ticket->ticket_number . ' - ' . $this->ticket->customer_name,
            'feedback' => '[Feedback] ' . $this->ticket->ticket_number . ' - New Response',
            'approved' => '[Approved] ' . $this->ticket->ticket_number . ' - Ticket Closed',
            'waiting_approval_asm' => '[Approval ASM] ' . $this->ticket->ticket_number . ' - Waiting Approval',
            'status_changed' => '[Status Update] ' . $this->ticket->ticket_number,
            default => '[Notification] ' . $this->ticket->ticket_number,
        };

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket-notification',
            with: [
                'ticket' => $this->ticket,
                'type' => $this->type,
                'additionalData' => $this->additionalData,
            ],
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