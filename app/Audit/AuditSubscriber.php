<?php

namespace App\Audit;

use App\Events\TicketAbsent;
use App\Events\TicketCalled;
use App\Events\TicketCancelled;
use App\Events\TicketCheckedIn;
use App\Events\TicketCreated;
use App\Events\TicketServed;
use App\Events\TicketServing;
use App\Models\AuditLog;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Events\Dispatcher;

class AuditSubscriber
{
    /**
     * Enregistre les écouteurs pour les événements applicatifs métier.
     */
    public function subscribe(Dispatcher $events): array
    {
        return [
            TicketCreated::class => 'handleTicketCreated',
            TicketCalled::class => 'handleTicketCalled',
            TicketServing::class => 'handleTicketServing',
            TicketServed::class => 'handleTicketServed',
            TicketAbsent::class => 'handleTicketAbsent',
            TicketCancelled::class => 'handleTicketCancelled',
            TicketCheckedIn::class => 'handleTicketCheckedIn',
        ];
    }

    /**
     * Audit lors de la création d'un ticket (en ligne ou sur place).
     */
    public function handleTicketCreated(TicketCreated $event): void
    {
        $ticket = $event->ticket;
        $userId = $ticket->created_by ?? auth()->id();
        $orgId = $this->resolveOrganizationId($ticket, $userId);

        $this->record(
            action: 'ticket.created',
            entityType: 'ticket',
            entityId: (string) $ticket->id,
            oldValues: null,
            newValues: [
                'number' => $ticket->number,
                'source' => $ticket->source->value,
                'status' => $ticket->status->value,
                'queue_id' => $ticket->queue_id,
            ],
            userId: $userId,
            organizationId: $orgId
        );
    }

    /**
     * Audit lors de l'appel d'un ticket par un agent.
     */
    public function handleTicketCalled(TicketCalled $event): void
    {
        $ticket = $event->ticket;
        $userId = $event->agentUserId ?? auth()->id();
        $orgId = $this->resolveOrganizationId($ticket, $userId);

        $this->record(
            action: 'ticket.called',
            entityType: 'ticket',
            entityId: (string) $ticket->id,
            oldValues: [
                'status' => 'waiting',
            ],
            newValues: [
                'status' => 'called',
                'agent_id' => $event->agentUserId,
                'counter' => $event->counterName,
            ],
            userId: $userId,
            organizationId: $orgId
        );
    }

    /**
     * Audit lors du début de prise en charge du ticket au guichet.
     */
    public function handleTicketServing(TicketServing $event): void
    {
        $ticket = $event->ticket;
        $userId = $ticket->called_by ?? auth()->id();
        $orgId = $this->resolveOrganizationId($ticket, $userId);

        $this->record(
            action: 'ticket.serving',
            entityType: 'ticket',
            entityId: (string) $ticket->id,
            oldValues: [
                'status' => 'called',
            ],
            newValues: [
                'status' => 'serving',
                'serving_at' => $ticket->serving_at?->toIso8601String() ?? now()->toIso8601String(),
            ],
            userId: $userId,
            organizationId: $orgId
        );
    }

    /**
     * Audit lors de la fin de service du ticket.
     */
    public function handleTicketServed(TicketServed $event): void
    {
        $ticket = $event->ticket;
        $userId = $ticket->called_by ?? auth()->id();
        $orgId = $this->resolveOrganizationId($ticket, $userId);

        $this->record(
            action: 'ticket.served',
            entityType: 'ticket',
            entityId: (string) $ticket->id,
            oldValues: [
                'status' => 'serving',
            ],
            newValues: [
                'status' => 'served',
                'served_at' => $ticket->served_at?->toIso8601String() ?? now()->toIso8601String(),
            ],
            userId: $userId,
            organizationId: $orgId
        );
    }

    /**
     * Audit lors du signalement d'un usager absent.
     */
    public function handleTicketAbsent(TicketAbsent $event): void
    {
        $ticket = $event->ticket;
        $userId = $ticket->called_by ?? auth()->id();
        $orgId = $this->resolveOrganizationId($ticket, $userId);

        $this->record(
            action: 'ticket.absent',
            entityType: 'ticket',
            entityId: (string) $ticket->id,
            oldValues: [
                'status' => 'called',
            ],
            newValues: [
                'status' => 'absent',
                'reason' => $event->reason,
            ],
            userId: $userId,
            organizationId: $orgId
        );
    }

    /**
     * Audit lors de l'annulation d'un ticket.
     */
    public function handleTicketCancelled(TicketCancelled $event): void
    {
        $ticket = $event->ticket;
        $userId = auth()->id(); // Null si usager en ligne sans compte
        $orgId = $this->resolveOrganizationId($ticket, $userId);

        $this->record(
            action: 'ticket.cancelled',
            entityType: 'ticket',
            entityId: (string) $ticket->id,
            oldValues: [
                'status' => 'waiting',
            ],
            newValues: [
                'status' => 'cancelled',
                'reason' => $event->reason,
            ],
            userId: $userId,
            organizationId: $orgId
        );
    }

    /**
     * Audit lors du check-in d'un ticket (scan QR par hôte ou usager).
     */
    public function handleTicketCheckedIn(TicketCheckedIn $event): void
    {
        $ticket = $event->ticket;
        $userId = $event->hostUserId ?? auth()->id();
        $orgId = $this->resolveOrganizationId($ticket, $userId);

        $this->record(
            action: 'ticket.checked_in',
            entityType: 'ticket',
            entityId: (string) $ticket->id,
            oldValues: [
                'checked_in_at' => null,
                'presence_confirmed' => false,
            ],
            newValues: [
                'checked_in_by' => $event->hostUserId,
                'presence_confirmed' => $event->presenceConfirmed,
            ],
            userId: $userId,
            organizationId: $orgId
        );
    }

    /**
     * Résout l'identifiant de l'organisation de façon stricte et déterministe.
     * Règle absolue : Ne jamais deviner. Si aucune information fiable n'est disponible -> null.
     */
    protected function resolveOrganizationId(?Ticket $ticket, ?string $userId = null): ?string
    {
        // 1. Depuis les relations du ticket (queue -> service -> establishment -> organization_id)
        if ($ticket) {
            if ($ticket->relationLoaded('queue') || ! empty($ticket->queue_id)) {
                $ticket->loadMissing('queue.service.establishment');
                /** @var Queue|null $queue */
                $queue = $ticket->queue;
                /** @var Service|null $service */
                $service = $queue?->service;
                /** @var Establishment|null $establishment */
                $establishment = $service?->establishment;
                $orgId = $establishment?->organization_id;
                if (! empty($orgId)) {
                    return $orgId;
                }
            }
        }

        // 2. Depuis l'organisation de l'utilisateur impliqué
        if (! empty($userId)) {
            $user = User::find($userId);
            if ($user && ! empty($user->organization_id)) {
                return $user->organization_id;
            }
        }

        // 3. Depuis l'utilisateur actuellement connecté
        $authUser = auth()->user();
        if ($authUser && ! empty($authUser->organization_id)) {
            return $authUser->organization_id;
        }

        return null;
    }

    /**
     * Consigne l'entrée d'audit dans la table audit_logs.
     */
    protected function record(
        string $action,
        string $entityType,
        string $entityId,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $userId = null,
        ?string $organizationId = null
    ): AuditLog {
        $validUserId = null;
        if (! empty($userId) && User::where('id', $userId)->exists()) {
            $validUserId = $userId;
        }

        $validOrgId = null;
        if (! empty($organizationId) && Organization::where('id', $organizationId)->exists()) {
            $validOrgId = $organizationId;
        }

        return AuditLog::create([
            'user_id' => $validUserId,
            'organization_id' => $validOrgId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }
}
