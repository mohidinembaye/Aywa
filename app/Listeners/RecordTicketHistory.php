<?php

namespace App\Listeners;

use App\Models\Ticket;
use App\Models\TicketHistory;

class RecordTicketHistory
{
    /**
     * Enregistre explicitement une entrée dans l'historique du ticket.
     */
    public function record(
        Ticket $ticket,
        ?string $fromStatus,
        string $toStatus,
        ?string $userId = null,
        ?string $comment = null
    ): TicketHistory {
        return TicketHistory::create([
            'ticket_id' => $ticket->id,
            'changed_by' => $userId,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'reason' => $comment,
            'created_at' => now(),
        ]);
    }
}
