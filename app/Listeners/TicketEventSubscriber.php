<?php

namespace App\Listeners;

use App\Events\TicketAbsent;
use App\Events\TicketCalled;
use App\Events\TicketScanned;
use App\Events\TicketServed;
use App\Events\TicketServingStarted;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Log;

class TicketEventSubscriber
{
    public function __construct(
        protected RecordTicketHistory $historyRecorder
    ) {}

    /**
     * Traite l'arrivée physique enregistrée par scan QR code.
     */
    public function handleTicketScanned(TicketScanned $event): void
    {
        $status = $event->ticket->status instanceof \BackedEnum ? $event->ticket->status->value : (string) $event->ticket->status;

        $this->historyRecorder->record(
            ticket: $event->ticket,
            fromStatus: $status,
            toStatus: $status,
            userId: $event->vigilId ? (string) $event->vigilId : null,
            comment: 'Arrivée physique enregistrée via scan QR code'
        );
    }

    /**
     * Traite l'appel du ticket.
     */
    public function handleTicketCalled(TicketCalled $event): void
    {
        Log::info("Ticket appelé : {$event->ticket->number} par agent {$event->agentId}");
    }

    /**
     * Traite le début de service.
     */
    public function handleTicketServingStarted(TicketServingStarted $event): void
    {
        Log::info("Début de prise en charge pour le ticket : {$event->ticket->number} par agent {$event->agentId}");
    }

    /**
     * Traite la fin de service.
     */
    public function handleTicketServed(TicketServed $event): void
    {
        Log::info("Ticket servi : {$event->ticket->number} par agent {$event->agentId}");
    }

    /**
     * Traite l'absence constatée.
     */
    public function handleTicketAbsent(TicketAbsent $event): void
    {
        Log::info("Ticket marqué absent : {$event->ticket->number} par agent {$event->agentId}");
    }

    /**
     * Enregistre les abonnements auprès du dispatcher d'événements.
     *
     * @return array<string, string>
     */
    public function subscribe(Dispatcher $events): array
    {
        return [
            TicketScanned::class => 'handleTicketScanned',
            TicketCalled::class => 'handleTicketCalled',
            TicketServingStarted::class => 'handleTicketServingStarted',
            TicketServed::class => 'handleTicketServed',
            TicketAbsent::class => 'handleTicketAbsent',
        ];
    }
}
