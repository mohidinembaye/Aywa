<?php

namespace App\Services\Lifecycle;

use App\Contracts\Services\TicketStateMachineInterface;
use App\Enums\TicketStatus;
use App\Exceptions\InvalidTicketTransitionException;
use App\Models\Ticket;
use App\Services\Lifecycle\Exceptions\InvalidTicketTransition;
use Carbon\Carbon;

class TicketStateMachine implements TicketStateMachineInterface
{
    /**
     * États finaux stricts : aucune transition sortante n'est autorisée.
     *
     * @var array<int, string>
     */
    public const FINAL_STATES = [
        'served',
        'absent',
        'cancelled',
        'expired',
    ];

    /**
     * Matrice des transitions autorisées par état d'origine.
     *
     * @var array<string, array<int, string>>
     */
    public const ALLOWED_TRANSITIONS = [
        'waiting' => [
            'called',
            'cancelled',
            'expired',
        ],
        'called' => [
            'serving',
            'absent',
            'expired',
            'cancelled',
        ],
        'serving' => [
            'served',
        ],
        'served' => [],
        'absent' => [],
        'cancelled' => [],
        'expired' => [],
    ];

    /**
     * Détermine si une transition est légale pour le ticket donné.
     */
    public function canTransition(Ticket $ticket, TicketStatus|string $toStatus): bool
    {
        $currentStatus = $ticket->status instanceof TicketStatus ? $ticket->status->value : (string) $ticket->status;
        $targetStatus = $toStatus instanceof TicketStatus ? $toStatus->value : (string) $toStatus;

        // Interdiction absolue de quitter un état final
        if (in_array($currentStatus, self::FINAL_STATES, true)) {
            return false;
        }

        $allowed = self::ALLOWED_TRANSITIONS[$currentStatus] ?? [];

        return in_array($targetStatus, $allowed, true);
    }

    /**
     * Applique une transition d'état au ticket avec mise à jour des horodatages dédiés.
     *
     * @throws InvalidTicketTransitionException
     */
    public function transition(
        Ticket $ticket,
        TicketStatus|string $newStatus,
        array|string|null $extraAttributesOrUserId = [],
        ?string $reason = null
    ): Ticket {
        $toStatusStr = $newStatus instanceof TicketStatus ? $newStatus->value : (string) $newStatus;

        if (! $this->canTransition($ticket, $toStatusStr)) {
            throw InvalidTicketTransition::make($ticket, $toStatusStr, $reason);
        }

        $ticket->status = TicketStatus::tryFrom($toStatusStr) ?? $toStatusStr;

        $now = Carbon::now('UTC');

        // Horodatages selon la transition effectuée
        if ($toStatusStr === 'called' && empty($ticket->called_at)) {
            $ticket->called_at = $now;
        } elseif ($toStatusStr === 'serving' && empty($ticket->serving_at)) {
            $ticket->serving_at = $now;
        } elseif ($toStatusStr === 'served' && empty($ticket->served_at)) {
            $ticket->served_at = $now;
        }

        if (is_string($extraAttributesOrUserId)) {
            if ($toStatusStr === 'called') {
                $ticket->called_by = $extraAttributesOrUserId;
            }
        } elseif (is_array($extraAttributesOrUserId)) {
            foreach ($extraAttributesOrUserId as $key => $value) {
                $ticket->{$key} = $value;
            }
        }

        $ticket->save();

        return $ticket;
    }

    /**
     * L'agent appelle le ticket au guichet (waiting -> called).
     */
    public function call(Ticket $ticket, string|int|null $agentId = null): Ticket
    {
        $extra = $agentId ? ['called_by' => (string) $agentId] : [];

        return $this->transition($ticket, 'called', $extra);
    }

    /**
     * L'agent commence la prise en charge de l'usager présent (called -> serving).
     */
    public function startServing(Ticket $ticket, string|int|null $agentId = null): Ticket
    {
        return $this->transition($ticket, 'serving');
    }

    /**
     * L'agent termine le service au guichet (serving -> served).
     */
    public function completeServing(Ticket $ticket, string|int|null $agentId = null): Ticket
    {
        return $this->transition($ticket, 'served');
    }

    /**
     * L'agent constate l'absence de l'usager appelé (called -> absent).
     */
    public function markAbsent(Ticket $ticket, string|int|null $agentId = null): Ticket
    {
        return $this->transition($ticket, 'absent');
    }

    /**
     * Expiration automatique du ticket après dépassement du délai de présence (called -> expired).
     */
    public function expire(Ticket $ticket): Ticket
    {
        return $this->transition($ticket, 'expired');
    }

    /**
     * Annulation volontaire du ticket par l'usager (waiting|called -> cancelled).
     */
    public function cancel(Ticket $ticket, ?string $reason = null): Ticket
    {
        return $this->transition($ticket, 'cancelled', [], $reason);
    }
}
