<?php

namespace App\Jobs;

use App\Contracts\Repositories\QueueRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class OpenDailyQueuesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [10, 60, 300];

    public function __construct(
        public ?string $targetDate = null
    ) {}

    public function handle(QueueRepositoryInterface $queueRepository): void
    {
        $date = $this->targetDate ? Carbon::parse($this->targetDate)->toDateString() : Carbon::today('UTC')->toDateString();
        $dayOfWeek = Carbon::parse($date)->dayOfWeek;

        // 1. Clôture des files antérieures non fermées
        $closedCount = $queueRepository->closeQueuesOlderThan($date);

        // 2. Récupération des services actifs
        $services = $queueRepository->getAllActiveServices();
        $openedCount = 0;

        foreach ($services as $service) {
            $plans = $service->queuePlans;

            // Si le service a des plans définis, vérifier s'il est actif ce jour-là
            if ($plans->isNotEmpty()) {
                $todayPlan = $plans->first(fn ($p) => (int) $p->day_of_week === $dayOfWeek && $p->is_active);
                if (! $todayPlan) {
                    continue;
                }
            }

            $queueRepository->openDailyQueueForService($service->id, $date);
            $openedCount++;
        }

        Log::info("OpenDailyQueuesJob: Files traitées pour {$date}", [
            'closed_previous' => $closedCount,
            'opened_today' => $openedCount,
        ]);
    }
}
