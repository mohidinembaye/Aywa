<?php

namespace Database\Factories;

use App\Models\QueuePlan;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QueuePlan>
 */
class QueuePlanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'service_id' => Service::factory(),
            'day_of_week' => fake()->numberBetween(1, 5), // Lundi à Vendredi
            'opens_at' => '08:00:00',
            'closes_at' => '17:00:00',
            'is_active' => true,
        ];
    }
}
