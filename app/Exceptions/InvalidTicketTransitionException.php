<?php

namespace App\Exceptions;

use App\Models\Ticket;
use DomainException;
use Throwable;

/**
 * @phpstan-consistent-constructor
 */
class InvalidTicketTransitionException extends DomainException
{
    public function __construct(
        string $message = 'Transition de statut du ticket non autorisée.',
        public readonly ?Ticket $ticket = null,
        public readonly ?string $fromStatus = null,
        public readonly ?string $toStatus = null,
        int $code = 0,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function make(Ticket $ticket, string $toStatus, ?string $reason = null): static
    {
        $fromStatus = $ticket->status->value;
        $ticketId = $ticket->number ?? $ticket->id;

        $message = sprintf(
            "Transition d'état invalide pour le ticket [%s] : impossible de passer de '%s' à '%s'.",
            $ticketId,
            $fromStatus,
            $toStatus
        );

        if ($reason) {
            $message .= ' Raison : '.$reason;
        }

        return new static($message, $ticket, $fromStatus, $toStatus);
    }
}

// Alias de commodité pour correspondre aux deux conventions mentionnées dans le CdC
class_alias(InvalidTicketTransitionException::class, 'App\Exceptions\InvalidTicketTransition');
