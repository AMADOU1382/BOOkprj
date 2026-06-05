<?php

namespace Database\Factories;

use App\Models\Emprunt;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Emprunt>
 */
class EmpruntFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $dateEmprunt = fake()->dateTimeBetween('-3 months', 'now');

        return [
            'etudiant_id' => \App\Models\Etudiant::factory(),
            'livre_id' => \App\Models\Livre::factory(),
            'date_emprunt' => $dateEmprunt,
            'date_retour_prevue' => (clone $dateEmprunt)->modify('+14 days'),
        ];
    }
}
