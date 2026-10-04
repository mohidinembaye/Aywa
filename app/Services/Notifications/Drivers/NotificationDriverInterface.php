<?php

namespace App\Services\Notifications\Drivers;

use App\Models\Ticket;

interface NotificationDriverInterface
{
    /**
     * Identifiant du canal géré par le driver ('email', 'sms', 'whatsapp', 'log').
     */
    public function channel(): string;

    /**
     * Envoie la notification vers la destination fournie.
     *
     * @param Ticket $ticket
     * @param string $destination Numéro de téléphone ou e-mail
     * @param string $type Type d'alerte ('created', 'approaching', 'preparing', 'imminent', 'called')
     * @param array $payload Données additionnelles (position, délai estimé, etc.)
     * @return bool
     */
    public function send(Ticket $ticket, string $destination, string $type, array $payload = []): bool;
}
