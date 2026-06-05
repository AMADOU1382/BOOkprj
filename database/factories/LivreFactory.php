<?php

namespace Database\Factories;

use App\Models\Livre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Livre>
 */
class LivreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'isbn' => fake()->unique()->isbn13(),
            'titre' => fake()->sentence(3, false),
            'auteur' => fake()->name(),
            'annee_publication' => fake()->numberBetween(1990, 2024),
            'stock' => fake()->numberBetween(0, 10),
        ];
    }

    public function disponible(): static
    {
        return $this->state(fn () => ['stock' => fake()->numberBetween(1, 10)]);
    }

    public function indisponible(): static
    {
        return $this->state(fn () => ['stock' => 0]);
    }
}
