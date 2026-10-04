<?php

namespace App\Services\Notifications;

use App\Contracts\Repositories\NotificationPreferenceRepositoryInterface;
use App\Contracts\Services\NotificationGatewayInterface;
use App\Models\Ticket;
use App\Services\Notifications\Drivers\EmailNotificationDriver;
use App\Services\Notifications\Drivers\LogNotificationDriver;
use App\Services\Notifications\Drivers\NotificationDriverInterface;
use App\Services\Notifications\Drivers\SmsNotificationDriver;
use App\Services\Notifications\Drivers\WhatsAppNotificationDriver;
use Illuminate\Support\Facades\Log;

class NotificationGatewayManager implements NotificationGatewayInterface
{
    /** @var array<string, NotificationDriverInterface> */
    protected array $drivers = [];

    public function __construct(
        protected NotificationPreferenceRepositoryInterface $preferenceRepository,
        EmailNotificationDriver $emailDriver,
        WhatsAppNotificationDriver $whatsappDriver,
        SmsNotificationDriver $smsDriver,
        LogNotificationDriver $logDriver
    ) {
        $this->registerDriver($emailDriver);
        $this->registerDriver($whatsappDriver);
        $this->registerDriver($smsDriver);
        $this->registerDriver($logDriver);
    }

    public function registerDriver(NotificationDriverInterface $driver): void
    {
        $this->drivers[$driver->channel()] = $driver;
    }

    public function send(Ticket $ticket, string $type, array $payload = []): bool
    {
        // 1. Résolution des préférences via le Repository (0 query dans le service)
        $preference = $this->preferenceRepository->findByTicketId((string) $ticket->id);

        if (! $preference) {
            Log::info("[NotificationGateway] Aucune préférence enregistrée pour le ticket {$ticket->number}.");
            return false;
        }

        $channel = $preference->channel instanceof \BackedEnum
            ? $preference->channel->value
            : (string) $preference->channel;

        if ($channel === 'none' || empty($preference->destination)) {
            return false;
        }

        // 2. Sélection du driver correspondant
        $driver = $this->drivers[$channel] ?? $this->drivers['log'] ?? null;

        if (! $driver) {
            Log::warning("[NotificationGateway] Aucun driver disponible pour le canal : {$channel}");
            return false;
        }

        // 3. Envoi via le driver
        $success = $driver->send($ticket, $preference->destination, $type, $payload);

        // 4. Si succès et qu'il s'agit d'un seuil ou de l'appel, mise à jour du drapeau anti-doublon
        if ($success && in_array($type, ['approaching', 'preparing', 'imminent', 'called'], true)) {
            $this->preferenceRepository->markNotified((string) $ticket->id, $type);
        }

        return $success;
    }
}
