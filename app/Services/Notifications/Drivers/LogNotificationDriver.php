<?php

namespace App\Services\Notifications\Drivers;

use App\Models\Ticket;
use Illuminate\Support\Facades\Log;

class LogNotificationDriver implements NotificationDriverInterface
{
    public function channel(): string
    {
        return 'log';
    }

    public function send(Ticket $ticket, string $destination, string $type, array $payload = []): bool
    {
        Log::info(sprintf(
            "[LogNotificationDriver] Notification type [%s] simulée pour le ticket [%s] (%s) vers [%s]",
            $type,
            $ticket->number,
            $ticket->tracking_code,
            $destination
        ));

        return true;
    }
}
