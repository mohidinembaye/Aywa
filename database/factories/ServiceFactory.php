<?php

namespace Database\Factories;

use App\Models\Establishment;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->randomElement(['Caisse', 'Ouverture de compte', 'Conseiller clientèle', 'Consultation']);
        return [
            'establishment_id' => Establishment::factory(),
            'name' => $name,
            'slug' => Str::slug($name) . '-' . Str::random(4),
            'prefix' => strtoupper(substr($name, 0, 1)),
            'description' => fake()->sentence(),
            'default_duration_minutes' => 15,
            'is_active' => true,
        ];
    }
}
