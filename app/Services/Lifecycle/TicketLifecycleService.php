<?php

namespace App\Services\Lifecycle;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Events\TicketAbsent;
use App\Events\TicketCalled;
use App\Events\TicketCancelled;
use App\Events\TicketExpired;
use App\Events\TicketServed;
use App\Events\TicketServing;
use App\Events\TicketServingStarted;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;

class TicketLifecycleService
{
    public function __construct(
        protected TicketStateMachine $stateMachine,
        protected TicketRepositoryInterface $ticketRepository
    ) {}

    /**
     * Appelle le prochain ticket en attente dans la file (FIFO via Repository).
     * ZÉRO requête query dans le service : délégation exclusive au Repository.
     */
    public function callNext(string $queueId, string|int $agentId): ?Ticket
    {
        $ticket = $this->ticketRepository->getNextWaitingTicket($queueId);

        if (! $ticket) {
            return null;
        }

        return DB::transaction(function () use ($ticket, $agentId) {
            $calledTicket = $this->stateMachine->call($ticket, $agentId);

            DB::afterCommit(function () use ($calledTicket, $agentId) {
                event(new TicketCalled($calledTicket, $agentId));
            });

            return $calledTicket;
        });
    }

    /**
     * Démarre la prise en charge de l'usager présent au guichet.
     */
    public function startServing(Ticket $ticket, string|int $agentId): Ticket
    {
        return DB::transaction(function () use ($ticket, $agentId) {
            $servingTicket = $this->stateMachine->startServing($ticket, $agentId);

            DB::afterCommit(function () use ($servingTicket, $agentId) {
                event(new TicketServingStarted($servingTicket, $agentId));
                event(new TicketServing($servingTicket));
            });

            return $servingTicket;
        });
    }

    /**
     * Termine le service au guichet.
     */
    public function completeServing(Ticket $ticket, string|int $agentId): Ticket
    {
        return DB::transaction(function () use ($ticket, $agentId) {
            $servedTicket = $this->stateMachine->completeServing($ticket, $agentId);

            DB::afterCommit(function () use ($servedTicket, $agentId) {
                event(new TicketServed($servedTicket, $agentId));
            });

            return $servedTicket;
        });
    }

    /**
     * Constate et marque l'usager absent.
     */
    public function markAbsent(Ticket $ticket, string|int $agentId): Ticket
    {
        return DB::transaction(function () use ($ticket, $agentId) {
            $absentTicket = $this->stateMachine->markAbsent($ticket, $agentId);

            DB::afterCommit(function () use ($absentTicket, $agentId) {
                event(new TicketAbsent($absentTicket, $agentId));
            });

            return $absentTicket;
        });
    }

    /**
     * Annule volontairement un ticket (usager ou système).
     */
    public function cancel(Ticket $ticket, ?string $reason = null): Ticket
    {
        return DB::transaction(function () use ($ticket, $reason) {
            $cancelledTicket = $this->stateMachine->cancel($ticket, $reason);

            DB::afterCommit(function () use ($cancelledTicket, $reason) {
                event(new TicketCancelled($cancelledTicket, $reason));
            });

            return $cancelledTicket;
        });
    }

    /**
     * Expire automatiquement un ticket appelé non honoré dans le délai de grâce.
     */
    public function expireTicket(Ticket $ticket, ?string $reason = null): Ticket
    {
        return DB::transaction(function () use ($ticket, $reason) {
            $expiredTicket = $this->stateMachine->expire($ticket);

            DB::afterCommit(function () use ($expiredTicket, $reason) {
                event(new TicketExpired($expiredTicket, $reason));
            });

            return $expiredTicket;
        });
    }
}
