<?php

namespace App\Exceptions;

use App\Models\Ticket;
use DomainException;

class InvalidTicketTransitionException extends DomainException
{
    public static function make(Ticket $ticket, string $toStatus, ?string $reason = null): self
    {
        $fromStatus = $ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status;
        $ticketId = $ticket->number ?? $ticket->id;

        $message = sprintf(
            "Transition d'état invalide pour le ticket [%s] : impossible de passer de '%s' à '%s'.",
            $ticketId,
            $fromStatus,
            $toStatus
        );

        if ($reason) {
            $message .= ' Raison : ' . $reason;
        }

        return new static($message);
    }
}
