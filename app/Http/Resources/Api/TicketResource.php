<?php

namespace App\Http\Resources\Api;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transformation JSON d'un ticket pour l'API v1.
 * Garantit l'absence totale de données personnelles (PII) dans le flux public.
 *
 * @mixin Ticket
 */
class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $queue = $this->relationLoaded('queue') ? $this->queue : $this->queue()->with('service')->first();
        $service = $queue?->service;

        // Calcul dynamique de la position si le ticket est en attente
        $waitingAheadCount = null;
        $position = null;
        $estimatedWaitMinutes = null;

        if ($this->status === TicketStatus::WAITING) {
            $waitingAheadCount = Ticket::where('queue_id', $this->queue_id)
                ->where('status', TicketStatus::WAITING->value)
                ->where('joined_at', '<', $this->joined_at)
                ->where('id', '!=', $this->id)
                ->count();

            $position = $waitingAheadCount + 1;
            $durationPerTicket = $service->default_duration_minutes ?? 5;
            $estimatedWaitMinutes = $waitingAheadCount * $durationPerTicket;
        }

        return [
            'id' => $this->id,
            'number' => $this->number,
            'tracking_code' => $this->tracking_code,
            'source' => $this->source instanceof \BackedEnum ? $this->source->value : (string) $this->source,
            'status' => $this->status instanceof \BackedEnum ? $this->status->value : (string) $this->status,
            'status_label' => $this->status instanceof TicketStatus ? $this->status->label() : null,
            'queue_id' => $this->queue_id,
            'service_name' => $service?->name,
            'joined_at' => $this->joined_at?->toIso8601String(),
            'called_at' => $this->called_at?->toIso8601String(),
            'serving_at' => $this->serving_at?->toIso8601String(),
            'served_at' => $this->served_at?->toIso8601String(),
            'presence_confirmed_at' => $this->presence_confirmed_at?->toIso8601String(),
            'position' => $position,
            'waiting_ahead_count' => $waitingAheadCount,
            'estimated_wait_minutes' => $estimatedWaitMinutes,
            'tracking_url' => url('/tickets/' . $this->tracking_code),
        ];
    }
}
