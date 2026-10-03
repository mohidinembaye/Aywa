<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketRequest;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;

class TicketController extends Controller
{
    public function __construct(
        protected TicketService $ticketService,
    ) {}

    /**
     * Endpoint API v1 de création d'un ticket.
     * POST /api/v1/tickets
     *
     * Retourne HTTP 201 avec number, tracking_code et tracking_url.
     * Produit HTTP 422 si le service est inexistant, inactif ou si la file est fermée.
     */
    public function store(StoreTicketRequest $request): JsonResponse
    {
        $input = $request->toInput();
        $ticket = $this->ticketService->create($input);

        $trackingUrl = url('/tickets/' . $ticket->tracking_code);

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
                'source' => $ticket->source->value,
                'status' => $ticket->status->value,
                'joined_at' => $ticket->joined_at?->toIso8601String(),
                'tracking_url' => $trackingUrl,
            ],
        ], 201);
    }

    /**
     * Endpoint API v1 de consultation d'un ticket par son tracking_code.
     * GET /api/v1/tickets/{tracking_code}
     */
    public function show(string $tracking_code): JsonResponse
    {
        $ticket = $this->ticketService->findByTrackingCode($tracking_code);

        if (!$ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ticket introuvable pour ce code de suivi.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $ticket->id,
                'number' => $ticket->number,
                'tracking_code' => $ticket->tracking_code,
                'source' => $ticket->source->value,
                'status' => $ticket->status->value,
                'joined_at' => $ticket->joined_at?->toIso8601String(),
                'service' => [
                    'id' => $ticket->queue?->service?->id,
                    'name' => $ticket->queue?->service?->name,
                    'prefix' => $ticket->queue?->service?->prefix,
                ],
                'establishment' => [
                    'id' => $ticket->queue?->service?->establishment?->id,
                    'name' => $ticket->queue?->service?->establishment?->name,
                ],
            ],
        ], 200);
    }
}
