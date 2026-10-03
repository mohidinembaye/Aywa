<?php

namespace Database\Factories;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Organization>
 */
class OrganizationFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->company();
        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . Str::random(4),
            'category' => fake()->randomElement(['banque', 'sante', 'administration', 'education']),
            'category_label' => 'Banque & Finance',
            'address' => fake()->address(),
            'city' => 'Dakar',
            'phone' => '+221 33 800 00 00',
            'email' => fake()->companyEmail(),
            'description' => fake()->sentence(),
            'opening_hours' => '08:00 - 17:00',
            'is_active' => true,
            'active_tickets_count' => 0,
            'estimated_wait_time' => 15,
        ];
    }
}
