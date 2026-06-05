<?php

namespace Database\Factories;

use App\Models\Emprunt;
use App\Models\Retour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Retour>
 */
class RetourFactory extends Factory
{
    public function definition(): array
    {
        return [
            'emprunt_id'  => Emprunt::factory(),
            'date_retour' => fake()->dateTimeBetween('-2 months', 'now'),
            'retard'      => false,
        ];
    }

    public function enRetard(): static
    {
        return $this->state(fn () => ['retard' => true]);
    }
}
