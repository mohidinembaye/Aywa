<?php

namespace App\Contracts\Services;

use App\Enums\TicketStatus;
use App\Models\Ticket;

interface TicketStateMachineInterface
{
    /**
     * Effectue une transition d'état sur le ticket et consigne l'historique.
     * Lève une InvalidTicketTransitionException si le changement est illégal.
     */
    public function transition(Ticket $ticket, TicketStatus $newStatus, ?string $userId = null, ?string $reason = null): Ticket;
}
