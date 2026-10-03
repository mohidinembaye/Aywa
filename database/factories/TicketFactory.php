<?php

namespace Database\Factories;

use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Models\Queue;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    public function definition(): array
    {
        $num = fake()->numberBetween(1, 99);
        return [
            'queue_id' => Queue::factory(),
            'number' => 'A' . $num,
            'tracking_code' => 'AYWA-A' . $num . '-' . strtoupper(Str::random(3)),
            'source' => fake()->randomElement([TicketSource::ONLINE, TicketSource::ONSITE]),
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
            'called_at' => null,
            'serving_at' => null,
            'served_at' => null,
            'checked_in_at' => null,
            'checked_in_by' => null,
            'presence_confirmed_at' => null,
            'created_by' => null,
            'called_by' => null,
        ];
    }
}
