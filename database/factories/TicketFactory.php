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
        static $sequence = 100;
        $sequence++;
        $num = $sequence;
        return [
            'queue_id' => Queue::factory(),
            'number' => 'A' . $num,
            'tracking_code' => 'AYWA-A' . $num . '-' . strtoupper(Str::random(6)),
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

    public function waiting(): static
    {
        return $this->state(fn () => [
            'status' => TicketStatus::WAITING,
        ]);
    }

    public function called(): static
    {
        return $this->state(fn () => [
            'status' => TicketStatus::CALLED,
            'called_at' => Carbon::now('UTC'),
        ]);
    }

    public function serving(): static
    {
        return $this->state(fn () => [
            'status' => TicketStatus::SERVING,
            'called_at' => Carbon::now('UTC')->subMinutes(3),
            'serving_at' => Carbon::now('UTC'),
        ]);
    }

    public function served(): static
    {
        return $this->state(fn () => [
            'status' => TicketStatus::SERVED,
            'called_at' => Carbon::now('UTC')->subMinutes(15),
            'serving_at' => Carbon::now('UTC')->subMinutes(12),
            'served_at' => Carbon::now('UTC'),
        ]);
    }

    public function absent(): static
    {
        return $this->state(fn () => [
            'status' => TicketStatus::ABSENT,
            'called_at' => Carbon::now('UTC')->subMinutes(10),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn () => [
            'status' => TicketStatus::CANCELLED,
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn () => [
            'status' => TicketStatus::EXPIRED,
            'called_at' => Carbon::now('UTC')->subMinutes(20),
        ]);
    }

    public function online(): static
    {
        return $this->state(fn () => [
            'source' => TicketSource::ONLINE,
        ]);
    }

    public function onsite(): static
    {
        return $this->state(fn () => [
            'source' => TicketSource::ONSITE,
        ]);
    }

    public function checkedIn(): static
    {
        return $this->state(fn () => [
            'checked_in_at' => Carbon::now('UTC'),
        ]);
    }
}
