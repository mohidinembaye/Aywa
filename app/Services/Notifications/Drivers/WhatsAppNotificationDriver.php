<?php

namespace App\Services\Notifications\Drivers;

use App\Models\Ticket;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WhatsAppNotificationDriver implements NotificationDriverInterface
{
    public function channel(): string
    {
        return 'whatsapp';
    }

    public function send(Ticket $ticket, string $destination, string $type, array $payload = []): bool
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $destination);

        if (str_starts_with($cleanPhone, '00')) {
            $cleanPhone = substr($cleanPhone, 2);
        }

        if (strlen($cleanPhone) === 9 && in_array(substr($cleanPhone, 0, 2), ['70', '75', '76', '77', '78'])) {
            $cleanPhone = '221' . $cleanPhone;
        }

        if (empty($cleanPhone) || strlen($cleanPhone) < 8) {
            Log::warning("[WhatsAppNotificationDriver] Numéro WhatsApp invalide pour le ticket {$ticket->number} : {$destination}");
            return false;
        }

        $apiUrl = config('services.whapi.url', 'https://gate.whapi.cloud');
        $token = config('services.whapi.token');

        $message = $this->buildMessage($ticket, $type, $payload);

        if (empty($token)) {
            Log::info("[WhatsAppNotificationDriver] Mode simulation (Token Whapi non configuré) pour {$cleanPhone} : {$message}");
            return true;
        }

        try {
            $endpoint = rtrim($apiUrl, '/') . '/messages/text';

            $response = Http::timeout(5)
                ->withToken($token)
                ->post($endpoint, [
                    'to' => $cleanPhone,
                    'body' => $message,
                ]);

            if ($response->successful()) {
                Log::info("[WhatsAppNotificationDriver] Message WhatsApp envoyé avec succès via Whapi à {$cleanPhone} pour le ticket {$ticket->number}");
                return true;
            }

            Log::error("[WhatsAppNotificationDriver] Erreur API Whapi ({$response->status()}) pour {$cleanPhone} : " . $response->body());
            return false;
        } catch (Throwable $e) {
            Log::error("[WhatsAppNotificationDriver] Exception lors de l'appel Whapi pour {$cleanPhone} : " . $e->getMessage());
            return false;
        }
    }

    protected function buildMessage(Ticket $ticket, string $type, array $payload): string
    {
        $trackingUrl = url('/tickets/presence/' . $ticket->tracking_code);
        $waitingBefore = $payload['waiting_before'] ?? (isset($payload['position']) ? max(0, ((int)$payload['position']) - 1) : 5);

        $header = match ($type) {
            'called' => "🔔 *AYWA : C'EST VOTRE TOUR !*",
            'imminent' => "⚡ *AYWA : TOUR IMMINENT !*",
            'preparing' => "🚗 *AYWA : PRÉPAREZ VOTRE VENUE*",
            'approaching' => "ℹ️ *AYWA : VOTRE TOUR APPROCHE*",
            default => "🎫 *AYWA : TICKET CONFIRMÉ*",
        };

        $body = match ($type) {
            'called' => "Votre ticket *{$ticket->number}* est actuellement appelé au guichet.\nPrésentez-vous immédiatement.",
            'imminent' => "Il ne reste plus qu'une personne avant votre ticket *{$ticket->number}*.\nVeuillez vous installer devant les guichets.",
            'preparing' => "Votre ticket *{$ticket->number}* sera bientôt appelé (~{$waitingBefore} personnes avant vous).\nIl est temps de vous mettre en route.",
            'approaching' => "Votre ticket *{$ticket->number}* avance bien (environ {$waitingBefore} personnes avant vous).",
            default => "Votre ticket *{$ticket->number}* a bien été enregistré.",
        };

        $wait = !empty($payload['estimated_wait_minutes'])
            ? "\n⏳ Temps d'attente estimé : ~{$payload['estimated_wait_minutes']} min"
            : "";

        return "{$header}\n\n{$body}{$wait}\n\n👉 Suivi en direct : {$trackingUrl}";
    }
}
