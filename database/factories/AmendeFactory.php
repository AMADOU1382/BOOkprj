<?php

namespace Database\Factories;

use App\Models\Amende;
use App\Models\Emprunt;
use App\Models\Retour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Amende>
 */
class AmendeFactory extends Factory
{
    public function definition(): array
    {
        $emprunt = Emprunt::factory()->create();
        $retour = Retour::factory()->enRetard()->create(['emprunt_id' => $emprunt->id]);

        return [
            'emprunt_id'         => $emprunt->id,
            'retour_id'          => $retour->id,
            'prix'               => fake()->numberBetween(100, 2000),
            'date_amende'        => now()->toDateString(),
            'date_retour_prevue' => $emprunt->date_retour_prevue,
            'payee'              => false,
            'date_paiement'      => null,
        ];
    }

    public function payee(): static
    {
        return $this->state(fn () => [
            'payee'         => true,
            'date_paiement' => now()->toDateString(),
        ]);
    }
}
