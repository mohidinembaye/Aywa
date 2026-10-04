<?php

namespace App\Contracts\Services;

use App\Models\Ticket;

interface NotificationGatewayInterface
{
    /**
     * Envoie une notification à l'usager pour un événement donné.
     *
     * @param Ticket $ticket
     * @param string $type Type d'alerte ('created', 'approaching', 'preparing', 'imminent', 'called')
     * @param array $payload Données contextuelles (ex: position, minutes estimées)
     * @return bool Vrai si l'envoi a réussi ou a été consigné
     */
    public function send(Ticket $ticket, string $type, array $payload = []): bool;
}
