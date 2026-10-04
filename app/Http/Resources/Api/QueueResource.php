<?php

namespace App\Http\Resources\Api;

use App\Models\Queue;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transformation JSON d'une file d'attente pour l'API v1.
 *
 * @mixin Queue
 */
class QueueResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $service = $this->relationLoaded('service') ? $this->service : $this->service()->with('establishment.organization')->first();
        $establishment = $service?->establishment;
        $organization = $establishment?->organization;

        return [
            'id' => $this->id,
            'service_id' => $this->service_id,
            'service_name' => $service?->name,
            'establishment_name' => $establishment?->name,
            'organization_name' => $organization?->name,
            'date' => $this->date instanceof \Carbon\CarbonInterface ? $this->date->format('Y-m-d') : (string) $this->date,
            'status' => $this->status,
            'is_open' => $this->isOpen(),
            'opened_at' => $this->opened_at?->toIso8601String(),
            'closed_at' => $this->closed_at?->toIso8601String(),
        ];
    }
}
