<?php

namespace Database\Factories;

use App\Models\Queue;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Queue>
 */
class QueueFactory extends Factory
{
    public function definition(): array
    {
        return [
            'service_id' => Service::factory(),
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
            'opened_at' => Carbon::now('UTC'),
            'closed_at' => null,
        ];
    }
}
