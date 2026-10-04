<?php

namespace App\Http\Controllers\Api;

use App\Data\CreateTicketData;
use App\Data\CreateTicketInput;
use App\Enums\NotificationChannel;
use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use App\Services\TicketService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TicketController extends Controller
{
    public function __construct(
        protected TicketService $ticketService,
    ) {}

    /**
     * Endpoint API v1 de création d'un ticket.
     * Supporte à la fois queue_id (I10) et service_id (I5).
     */
    public function store(Request $request): JsonResponse
    {
        $channel = $request->input('channel', 'none');
        $destinationRules = ['nullable', 'string', 'max:255'];
        if (in_array($channel, ['email', 'sms', 'whatsapp'], true)) {
            $destinationRules[] = 'required';
        }
        if ($channel === 'email') {
            $destinationRules[] = 'email';
        }

        $validated = $request->validate([
            'queue_id' => ['nullable', 'string', 'uuid'],
            'service_id' => ['nullable', 'string'],
            'source' => ['nullable', 'string', Rule::in(['online', 'onsite'])],
            'channel' => ['nullable', 'string', Rule::in(['none', 'email', 'sms', 'whatsapp'])],
            'destination' => $destinationRules,
        ], [
            'destination.required' => 'Les coordonnées de contact sont obligatoires lorsque ce canal est choisi.',
            'destination.email' => 'L\'adresse e-mail saisie est invalide.',
        ]);

        if (empty($validated['queue_id']) && empty($validated['service_id'])) {
            throw ValidationException::withMessages([
                'service_id' => ['Le choix d\'un service ou d\'une file est obligatoire.'],
            ]);
        }

        $source = TicketSource::from($validated['source'] ?? 'online');
        $notifChannel = NotificationChannel::tryFrom($validated['channel'] ?? 'none') ?? NotificationChannel::NONE;
        $destination = $validated['destination'] ?? null;

        if (!empty($validated['queue_id'])) {
            $queue = Queue::with('service')->find($validated['queue_id']);
            if (!$queue) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'La file d\'attente spécifiée n\'existe pas.',
                ], 422);
            }
            if (!$queue->isOpen()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'La file d\'attente est actuellement fermée ou suspendue.',
                ], 422);
            }

            $dto = new CreateTicketData(
                queueId: $queue->id,
                source: $source,
                channel: $notifChannel,
                destination: $destination,
                createdByUserId: auth()->id(),
            );

            try {
                $ticket = $this->ticketService->takeTicket($dto);
            } catch (DomainException $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage(),
                ], 422);
            }
        } else {
            $service = Service::find($validated['service_id']);
            if (!$service) {
                throw ValidationException::withMessages([
                    'service_id' => ['Le service demandé est introuvable.'],
                ]);
            }
            if (!$service->is_active) {
                throw ValidationException::withMessages([
                    'service_id' => ['Le service sélectionné est actuellement inactif.'],
                ]);
            }

            $input = new CreateTicketInput(
                serviceId: $service->id,
                source: $source,
                channel: $notifChannel,
                destination: $destination,
                createdByUserId: auth()->id(),
            );

            $ticket = $this->ticketService->create($input);
        }

        $ticket->loadMissing(['queue.service.establishment', 'notificationPreference']);
        $trackingUrl = url('/tickets/' . $ticket->tracking_code);

        $service = $ticket->queue?->service;
        $waitingAheadCount = Ticket::where('queue_id', $ticket->queue_id)
            ->where('status', TicketStatus::WAITING->value)
            ->where('joined_at', '<', $ticket->joined_at)
            ->where('id', '!=', $ticket->id)
            ->count();
        $position = $waitingAheadCount + 1;
        $durationPerTicket = $service?->default_duration_minutes ?? 5;
        $estimatedWaitMinutes = $waitingAheadCount * $durationPerTicket;

        return response()->json([
            'status' => 'success',
            'message' => 'Ticket créé avec succès.',
            'number' => $ticket->number,
            'tracking_code' => $ticket->tracking_code,
            'tracking_url' => $trackingUrl,
            'data' => [
                'id' => $ticket->id,
                'number' => $ticket->number,
                'tracking_code' => $ticket->tracking_code,
                'source' => $ticket->source instanceof \BackedEnum ? $ticket->source->value : (string) $ticket->source,
                'status' => $ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status,
                'status_label' => $ticket->status instanceof TicketStatus ? $ticket->status->label() : null,
                'queue_id' => $ticket->queue_id,
                'service_name' => $service?->name,
                'position' => $position,
                'waiting_ahead_count' => $waitingAheadCount,
                'estimated_wait_minutes' => $estimatedWaitMinutes,
                'joined_at' => $ticket->joined_at?->toIso8601String(),
                'tracking_url' => $trackingUrl,
                'service' => [
                    'id' => $service?->id,
                    'name' => $service?->name,
                    'prefix' => $service?->prefix,
                ],
                'establishment' => [
                    'id' => $service?->establishment?->id,
                    'name' => $service?->establishment?->name,
                ],
            ],
        ], 201);
    }

    /**
     * Endpoint API v1 de consultation d'un ticket par UUID ou tracking_code.
     */
    public function show(string $identifier): JsonResponse
    {
        $ticket = Str::isUuid($identifier)
            ? Ticket::with(['queue.service.establishment', 'notificationPreference'])->find($identifier)
            : $this->ticketService->findByTrackingCode($identifier);

        if (!$ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ticket introuvable pour ce code de suivi.',
            ], 404);
        }

        $ticket->loadMissing(['queue.service.establishment', 'notificationPreference']);
        $service = $ticket->queue?->service;

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $ticket->id,
                'number' => $ticket->number,
                'tracking_code' => $ticket->tracking_code,
                'source' => $ticket->source instanceof \BackedEnum ? $ticket->source->value : (string) $ticket->source,
                'status' => $ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status,
                'joined_at' => $ticket->joined_at?->toIso8601String(),
                'service' => [
                    'id' => $service?->id,
                    'name' => $service?->name,
                    'prefix' => $service?->prefix,
                ],
                'establishment' => [
                    'id' => $service?->establishment?->id,
                    'name' => $service?->establishment?->name,
                ],
            ],
        ], 200);
    }

    /**
     * Consultation de la position en direct et de l'estimation de temps (zéro PII).
     */
    public function position(string $identifier): JsonResponse
    {
        $ticket = Str::isUuid($identifier)
            ? Ticket::with(['queue.service', 'queue.setting'])->find($identifier)
            : $this->ticketService->findByTrackingCode($identifier);

        if (!$ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ticket introuvable.',
            ], 404);
        }

        $positionData = $this->ticketService->calculatePosition($ticket);

        return response()->json([
            'status' => 'success',
            'data' => $positionData,
        ]);
    }
}
