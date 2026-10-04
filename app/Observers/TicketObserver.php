<?php

namespace App\Observers;

use App\Models\Ticket;
use App\Models\TicketHistory;

class TicketObserver
{
    /**
     * Écoute l'événement updated du modèle Ticket.
     * Consigne automatiquement le changement d'état dans TicketHistory.
     */
    public function updated(Ticket $ticket): void
    {
        if ($ticket->wasChanged('status')) {
            $fromRaw = $ticket->getOriginal('status');
            $toRaw = $ticket->status;

            $fromStatus = $fromRaw instanceof \BackedEnum ? $fromRaw->value : (string) $fromRaw;
            $toStatus = $toRaw instanceof \BackedEnum ? $toRaw->value : (string) $toRaw;

            TicketHistory::create([
                'ticket_id' => $ticket->id,
                'changed_by' => auth()->id(),
                'from_status' => $fromStatus,
                'to_status' => $toStatus,
                'reason' => "Transition d'état : {$fromStatus} -> {$toStatus}",
                'created_at' => now(),
            ]);
        }
    }
}
