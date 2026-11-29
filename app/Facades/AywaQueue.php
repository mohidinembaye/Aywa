<?php

namespace App\Facades;

use App\Services\AywaQueueManager;
use Illuminate\Support\Facades\Facade;

/**
 * Façade Laravel unifiée pour les opérations de file d'attente et gestion des tickets.
 *
 * @method static \App\Models\Ticket|null callNext(string $queueId, ?string $agentUserId = null)
 * @method static \App\Models\Ticket takeTicket(\App\Data\CreateTicketData $data)
 * @method static \App\Models\Ticket|null findTicket(string $identifier)
 * @method static \App\Data\QueueSnapshotData|null getSnapshot(string $queueId)
 * @method static array calculatePosition(\App\Models\Ticket $ticket)
 * @method static \App\Models\Ticket serve(\App\Models\Ticket $ticket, ?string $agentUserId = null)
 * @method static \App\Models\Ticket complete(\App\Models\Ticket $ticket, ?string $agentUserId = null)
 * @method static \App\Models\Ticket markAbsent(\App\Models\Ticket $ticket, ?string $agentUserId = null, ?string $reason = null)
 * @method static \Illuminate\Support\Collection getActiveTickets(string $queueId)
 * @method static \App\Models\Queue|null findQueue(string $id)
 *
 * @see AywaQueueManager
 */
class AywaQueue extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'aywa.queue';
    }
}
