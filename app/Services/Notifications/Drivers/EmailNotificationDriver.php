<?php

namespace App\Services\Notifications\Drivers;

use App\Mail\TicketNotificationMail;
use App\Models\Ticket;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EmailNotificationDriver implements NotificationDriverInterface
{
    public function channel(): string
    {
        return 'email';
    }

    public function send(Ticket $ticket, string $destination, string $type, array $payload = []): bool
    {
        if (empty($destination) || ! filter_var($destination, FILTER_VALIDATE_EMAIL)) {
            Log::warning("[EmailNotificationDriver] Adresse e-mail invalide pour le ticket {$ticket->number} : {$destination}");

            return false;
        }

        try {
            Mail::to($destination)->send(new TicketNotificationMail($ticket, $type, $payload));
            Log::info("[EmailNotificationDriver] E-mail envoyé avec succès à {$destination} pour le ticket {$ticket->number} (type: {$type})");

            return true;
        } catch (Throwable $e) {
            Log::error("[EmailNotificationDriver] Échec de l'envoi d'e-mail à {$destination} : ".$e->getMessage());

            return false;
        }
    }
}
