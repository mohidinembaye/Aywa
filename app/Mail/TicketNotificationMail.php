<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Ticket $ticket,
        public string $type,
        public array $payload = []
    ) {}

    public function envelope(): Envelope
    {
        $subject = match ($this->type) {
            'created' => "AYWA · Confirmation de votre ticket {$this->ticket->number}",
            'approaching' => "AYWA · Votre tour approche (Ticket {$this->ticket->number})",
            'preparing' => "AYWA · Préparez votre déplacement (Ticket {$this->ticket->number})",
            'imminent' => "AYWA · Votre tour est imminent (Ticket {$this->ticket->number})",
            'called' => "AYWA · C'est votre tour au guichet ! (Ticket {$this->ticket->number})",
            default => "AYWA · Notification concernant votre ticket {$this->ticket->number}",
        };

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.tickets.notification',
            with: [
                'ticket' => $this->ticket,
                'type' => $this->type,
                'payload' => $this->payload,
                'trackingUrl' => url('/tickets/presence/' . $this->ticket->tracking_code),
            ],
        );
    }
}
