<?php

namespace App\Data;

use Carbon\CarbonInterface;

/**
 * DTO immuable représentant l'estimation dynamique du temps d'attente d'un ticket.
 */
class QueueWaitEstimateData
{
    public function __construct(
        public readonly int $position,
        public readonly int $waitingBefore,
        public readonly int $estimatedWaitMinutes,
        public readonly CarbonInterface $estimatedCallTime,
        public readonly int $averageServiceDurationMinutes,
        public readonly int $activeCountersCount,
        public readonly string $confidenceLevel = 'default', // 'high', 'medium', 'default'
        public readonly string $ticketStatus = 'waiting'
    ) {}

    public function toArray(): array
    {
        return [
            'position' => $this->position,
            'waiting_before' => $this->waitingBefore,
            'estimated_wait_minutes' => $this->estimatedWaitMinutes,
            'estimated_call_time' => $this->estimatedCallTime->toIso8601String(),
            'estimated_call_time_formatted' => $this->estimatedCallTime->format('H:i'),
            'average_service_duration_minutes' => $this->averageServiceDurationMinutes,
            'active_counters_count' => $this->activeCountersCount,
            'confidence_level' => $this->confidenceLevel,
            'ticket_status' => $this->ticketStatus,
        ];
    }
}
