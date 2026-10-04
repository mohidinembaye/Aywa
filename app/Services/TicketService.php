<?php

namespace App\Services;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Data\CreateTicketData;
use App\Data\CreateTicketInput;
use App\Enums\TicketStatus;
use App\Events\TicketAbsent;
use App\Events\TicketCalled;
use App\Events\TicketCancelled;
use App\Events\TicketCheckedIn;
use App\Events\TicketCreated;
use App\Events\TicketServed;
use App\Events\TicketServing;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Service métier partagé pour l'orchestration des tickets (Web & API).
 */
class TicketService
{
    public function __construct(
        protected TicketRepositoryInterface $ticketRepository,
        protected ?QueueRepositoryInterface $queueRepository = null,
    ) {
        $this->queueRepository ??= app(QueueRepositoryInterface::class);
    }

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
     * Orchestre la prise d'un ticket avec validation de l'état de la file et du service.
     */
    public function takeTicket(CreateTicketData $data): Ticket
    {
        $queue = $this->queueRepository->findById($data->queueId);

        if (!$queue) {
            throw new DomainException('La file d\'attente demandée est introuvable.');
        }

        if (!$queue->isOpen()) {
            throw new DomainException('La file d\'attente est actuellement fermée ou suspendue.');
        }

        if ($queue->service && !$queue->service->is_active) {
            throw new DomainException('Le service associé à cette file d\'attente est inactif.');
        }

        $ticket = $this->ticketRepository->create($data);

        TicketCreated::dispatch($ticket);

        return $ticket;
    }

    /**
     * Recherche un ticket par son identifiant UUID ou son tracking_code.
     */
    public function findTicket(string $identifier): ?Ticket
    {
        return Str::isUuid($identifier)
            ? $this->ticketRepository->findById($identifier)
            : $this->ticketRepository->findByTrackingCode($identifier);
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

    /**
     * Calcule la position en direct et le temps d'attente estimé sans données personnelles.
     * S'appuie sur la durée du service et les seuils de QueueSetting.
     *
     * @return array<string, mixed>
     */
    public function calculatePosition(Ticket $ticket): array
    {
        $queue = $ticket->queue;
        $service = $queue?->service;
        $setting = $queue?->setting;

        $durationPerTicket = $service?->default_duration_minutes ?? 5;

        $waitingAhead = 0;
        $position = null;
        $estimatedWaitMinutes = 0;
        $alertMessage = null;

        if ($ticket->status === TicketStatus::WAITING) {
            $waitingAhead = $this->ticketRepository->countWaitingBefore($ticket->queue_id, $ticket->joined_at, $ticket->id);
            $position = $waitingAhead + 1;
            $estimatedWaitMinutes = $waitingAhead * $durationPerTicket;

            $imminentThreshold = $setting?->alert_threshold_imminent ?? 1;
            $preparingThreshold = $setting?->alert_threshold_preparing ?? 5;
            $approachingThreshold = $setting?->alert_threshold_approaching ?? 15;

            if ($waitingAhead <= $imminentThreshold) {
                $alertMessage = 'Votre tour est imminent ! Présentez-vous immédiatement à proximité du guichet.';
            } elseif ($waitingAhead <= $preparingThreshold) {
                $alertMessage = 'Préparez-vous, votre tour approche.';
            } elseif ($waitingAhead <= $approachingThreshold) {
                $alertMessage = 'Votre tour approche, merci de rester attentif.';
            }
        } elseif ($ticket->status === TicketStatus::CALLED) {
            $alertMessage = 'C\'est votre tour ! Veuillez vous présenter immédiatement au guichet.';
        } elseif ($ticket->status === TicketStatus::SERVING) {
            $alertMessage = 'Votre ticket est actuellement pris en charge.';
        } elseif ($ticket->status === TicketStatus::SERVED) {
            $alertMessage = 'Votre passage est terminé. Merci pour votre visite.';
        } elseif ($ticket->status === TicketStatus::ABSENT) {
            $alertMessage = 'Votre ticket a été marqué comme absent.';
        } elseif ($ticket->status === TicketStatus::CANCELLED) {
            $alertMessage = 'Ce ticket a été annulé.';
        } elseif ($ticket->status === TicketStatus::EXPIRED) {
            $alertMessage = 'Ce ticket a expiré.';
        }

        return [
            'ticket_number' => $ticket->number,
            'tracking_code' => $ticket->tracking_code,
            'status' => $ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status,
            'status_label' => $ticket->status instanceof TicketStatus ? $ticket->status->label() : null,
            'position' => $position,
            'waiting_ahead_count' => $waitingAhead,
            'estimated_wait_minutes' => $estimatedWaitMinutes,
            'service_name' => $service?->name,
            'alert_message' => $alertMessage,
            'called_at' => $ticket->called_at?->toIso8601String(),
            'serving_at' => $ticket->serving_at?->toIso8601String(),
        ];
    }

    /**
     * Appelle le prochain ticket en attente dans la file (FIFO) si la transition est autorisée.
     */
    public function callNext(string $queueId, ?string $agentUserId = null): ?Ticket
    {
        $nextTicket = $this->ticketRepository->getNextWaitingTicket($queueId);
        if (!$nextTicket) {
            return null;
        }

        if (!$nextTicket->status->canTransitionTo(TicketStatus::CALLED)) {
            throw new DomainException('Transition vers l\'état CALLED non autorisée pour ce ticket.');
        }

        $updatedTicket = $this->ticketRepository->updateStatus($nextTicket, TicketStatus::CALLED, $agentUserId);

        event(new TicketCalled($updatedTicket, $agentUserId));

        return $updatedTicket;
    }

    /**
     * Démarre la prise en charge d'un ticket.
     */
    public function serve(Ticket $ticket, ?string $agentUserId = null): Ticket
    {
        if (!$ticket->status->canTransitionTo(TicketStatus::SERVING)) {
            throw new DomainException('Transition vers l\'état SERVING non autorisée depuis le statut actuel.');
        }

        $updatedTicket = $this->ticketRepository->updateStatus($ticket, TicketStatus::SERVING, $agentUserId);

        event(new TicketServing($updatedTicket));

        return $updatedTicket;
    }

    /**
     * Clôture un ticket servi.
     */
    public function complete(Ticket $ticket, ?string $agentUserId = null): Ticket
    {
        if (!$ticket->status->canTransitionTo(TicketStatus::SERVED)) {
            throw new DomainException('Transition vers l\'état SERVED non autorisée depuis le statut actuel.');
        }

        $updatedTicket = $this->ticketRepository->updateStatus($ticket, TicketStatus::SERVED, $agentUserId);

        event(new TicketServed($updatedTicket));

        return $updatedTicket;
    }

    /**
     * Marque un ticket comme absent.
     */
    public function markAbsent(Ticket $ticket, ?string $agentUserId = null, ?string $reason = null): Ticket
    {
        if (!$ticket->status->canTransitionTo(TicketStatus::ABSENT)) {
            throw new DomainException('Transition vers l\'état ABSENT non autorisée depuis le statut actuel.');
        }

        $updatedTicket = $this->ticketRepository->updateStatus($ticket, TicketStatus::ABSENT, $agentUserId);

        event(new TicketAbsent($updatedTicket, $agentUserId, $reason));

        return $updatedTicket;
    }

    /**
     * Récupère la liste des tickets actifs pour une file.
     */
    public function getActiveTickets(string $queueId): Collection
    {
        return $this->ticketRepository->getActiveTicketsForQueue($queueId);
    }
}
