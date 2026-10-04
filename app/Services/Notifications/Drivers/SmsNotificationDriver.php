<?php

namespace App\Services\Notifications\Drivers;

use App\Models\Ticket;
use Illuminate\Support\Facades\Log;

class SmsNotificationDriver implements NotificationDriverInterface
{
    public function channel(): string
    {
        return 'sms';
    }

    public function send(Ticket $ticket, string $destination, string $type, array $payload = []): bool
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $destination);

        if (empty($cleanPhone) || strlen($cleanPhone) < 8) {
            Log::warning("[SmsNotificationDriver] Numéro SMS invalide pour le ticket {$ticket->number} : {$destination}");
            return false;
        }

        $message = $this->buildSmsMessage($ticket, $type, $payload);

        // Envoi SMS (mode extensible : consigné dans les logs ou passerelle SMS locale)
        Log::info("[SmsNotificationDriver] SMS envoyé à {$cleanPhone} pour {$ticket->number} : {$message}");

        return true;
    }

    protected function buildSmsMessage(Ticket $ticket, string $type, array $payload): string
    {
        $shortUrl = url('/t/' . substr($ticket->tracking_code, -6));
        $waitingBefore = $payload['waiting_before'] ?? (isset($payload['position']) ? max(0, ((int)$payload['position']) - 1) : 5);

        return match ($type) {
            'called' => "AYWA: Ticket {$ticket->number} appele au guichet ! Presentez-vous immediatement. Suivi: {$shortUrl}",
            'imminent' => "AYWA: Ticket {$ticket->number}, plus que 1 personne avant vous ! Rejoignez l'accueil. Suivi: {$shortUrl}",
            'preparing' => "AYWA: Ticket {$ticket->number}, ~{$waitingBefore} personnes avant vous. Preparez-vous. Suivi: {$shortUrl}",
            'approaching' => "AYWA: Ticket {$ticket->number}, votre tour approche. Suivi: {$shortUrl}",
            default => "AYWA: Ticket {$ticket->number} confirme. Suivi en direct: {$shortUrl}",
        };
    }
}
