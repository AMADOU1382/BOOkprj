<?php

namespace Tests\Feature;

use App\Models\Etudiant;
use App\Models\Livre;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_student_can_create_reservation_for_self(): void
    {
        $user = User::factory()->etudiant()->create(['email' => 'student@example.com']);
        $etudiant = Etudiant::factory()->create([
            'user_id' => $user->id,
            'email' => 'student@example.com',
        ]);
        $livre = Livre::factory()->indisponible()->create();

        $this->actingAs($user)
            ->post(route('reservations.store'), [
                'livre_id' => $livre->id,
                'date_reservation' => now()->toDateString(),
            ])
            ->assertRedirect(route('reservations.index'));

        $this->assertDatabaseHas('reservations', [
            'etudiant_id' => $etudiant->id,
            'livre_id' => $livre->id,
            'statut' => 'en_attente',
        ]);
    }

    public function test_student_can_cancel_own_reservation(): void
    {
        $user = User::factory()->etudiant()->create(['email' => 'student@example.com']);
        $etudiant = Etudiant::factory()->create([
            'user_id' => $user->id,
            'email' => 'student@example.com',
        ]);
        $reservation = Reservation::create([
            'etudiant_id' => $etudiant->id,
            'livre_id' => Livre::factory()->create()->id,
            'date_reservation' => now(),
        ]);

        $this->actingAs($user)
            ->delete(route('reservations.destroy', $reservation))
            ->assertRedirect();

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'statut' => 'annulée',
        ]);
    }

    public function test_student_only_sees_own_reservations(): void
    {
        $user = User::factory()->etudiant()->create(['email' => 'student@example.com']);
        $etudiant = Etudiant::factory()->create([
            'user_id' => $user->id,
            'email' => 'student@example.com',
        ]);
        $other = Etudiant::factory()->create();

        Reservation::create([
            'etudiant_id' => $etudiant->id,
            'livre_id' => Livre::factory()->create()->id,
            'date_reservation' => now(),
        ]);
        Reservation::create([
            'etudiant_id' => $other->id,
            'livre_id' => Livre::factory()->create()->id,
            'date_reservation' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('reservations.index'));

        $response->assertStatus(200);
        $this->assertEquals(1, $response->viewData('reservations')->total());
    }
}
