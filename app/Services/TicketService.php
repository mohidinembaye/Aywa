<?php

namespace App\Services;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Data\CreateTicketData;
use App\Data\CreateTicketInput;
use App\Enums\TicketStatus;
use App\Events\TicketCancelled;
use App\Events\TicketCreated;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class TicketService
{
    public function __construct(
        protected TicketRepositoryInterface $ticketRepository,
    ) {}

    /**
     * Crée un ticket en vérifiant rigoureusement les règles métier I5 :
     * 1. Le service doit exister en base.
     * 2. Le service doit être actif.
     * 3. La file du jour pour ce service doit exister et être ouverte.
     *
     * Transforme ensuite CreateTicketInput (I5) en CreateTicketData (I3) pour le Repository.
     *
     * @throws ValidationException Si une règle métier est violée.
     */
    public function create(CreateTicketInput $input): Ticket
    {
        // 1. Vérification de l'existence du service
        $service = Service::find($input->serviceId);
        if (!$service) {
            throw ValidationException::withMessages([
                'service_id' => 'Le service demandé est introuvable.',
            ]);
        }

        // 2. Vérification que le service est actif
        if (!$service->is_active) {
            throw ValidationException::withMessages([
                'service_id' => 'Le service sélectionné est actuellement inactif.',
            ]);
        }

        // 3. Résolution de la file du jour pour ce service
        $today = Carbon::today('UTC')->toDateString();
        $queue = Queue::where('service_id', $service->id)
            ->whereDate('date', $today)
            ->first();

        // 4. Vérification que la file est ouverte
        if (!$queue || !$queue->isOpen()) {
            throw ValidationException::withMessages([
                'queue' => 'La file d\'attente pour ce service est actuellement fermée.',
            ]);
        }

        // 5. Construction du DTO I3 CreateTicketData avec le queueId résolu
        $data = new CreateTicketData(
            queueId: $queue->id,
            source: $input->source,
            channel: $input->channel,
            destination: $input->destination,
            createdByUserId: $input->createdByUserId,
        );

        // 6. Délégation de la création au Repository
        $ticket = $this->ticketRepository->create($data);

        // Émission de l'événement I3
        TicketCreated::dispatch($ticket);

        return $ticket;
    }

    /**
     * Recherche un ticket par son code de suivi unique.
     */
    public function findByTrackingCode(string $trackingCode): ?Ticket
    {
        return $this->ticketRepository->findByTrackingCode($trackingCode);
    }

    /**
     * Annule un ticket en attente via son code de suivi.
     *
     * @throws ValidationException
     */
    public function cancel(string $trackingCode, ?string $reason = null): Ticket
    {
        $ticket = $this->ticketRepository->findByTrackingCode($trackingCode);

        if (!$ticket) {
            throw ValidationException::withMessages([
                'tracking_code' => 'Aucun ticket trouvé pour ce code de suivi.',
            ]);
        }

        // Idempotence : si déjà annulé, on le retourne directement
        if ($ticket->status === TicketStatus::CANCELLED) {
            return $ticket;
        }

        // Seul un ticket en attente (WAITING) peut être annulé par son propriétaire
        if ($ticket->status !== TicketStatus::WAITING) {
            throw ValidationException::withMessages([
                'status' => 'Ce ticket ne peut plus être annulé car son traitement a déjà débuté ou est terminé.',
            ]);
        }

        $ticket = $this->ticketRepository->updateStatus($ticket, TicketStatus::CANCELLED);

        // Émission de l'événement I3
        TicketCancelled::dispatch($ticket, $reason);

        return $ticket;
    }
}
