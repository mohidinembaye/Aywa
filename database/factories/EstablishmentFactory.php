<?php

namespace Database\Factories;

use App\Models\Establishment;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Establishment>
 */
class EstablishmentFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->city() . ' Agence Principale';
        return [
            'organization_id' => Organization::factory(),
            'name' => $name,
            'slug' => Str::slug($name) . '-' . Str::random(4),
            'city' => 'Dakar',
            'address' => fake()->streetAddress(),
            'phone' => '+221 33 821 00 00',
            'email' => fake()->safeEmail(),
            'is_active' => true,
        ];
    }
}
