<?php

namespace Tests\Feature;

use App\Models\Amende;
use App\Models\Emprunt;
use App\Models\Etudiant;
use App\Models\Livre;
use App\Models\Retour;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RetourTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_retours_requires_authentication(): void
    {
        $this->get(route('retours.index'))->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_access_retour_create(): void
    {
        $user = User::factory()->etudiant()->create();

        $this->actingAs($user)
            ->get(route('retours.create'))
            ->assertForbidden();
    }

    public function test_admin_can_record_retour_without_retard(): void
    {
        $admin = User::factory()->admin()->create();
        $livre = Livre::factory()->indisponible()->create(['stock' => 0]);
        $emprunt = Emprunt::factory()->create([
            'livre_id'          => $livre->id,
            'date_retour_prevue' => now()->addDays(7)->toDateString(),
        ]);

        $this->actingAs($admin)
            ->post(route('retours.store'), [
                'emprunt_id'  => $emprunt->id,
                'date_retour' => now()->toDateString(),
            ])
            ->assertRedirect(route('retours.index'));

        $this->assertDatabaseHas('retours', [
            'emprunt_id' => $emprunt->id,
            'retard'     => false,
        ]);

        $this->assertEquals(1, $livre->fresh()->stock);
        $this->assertDatabaseCount('amendes', 0);
    }

    public function test_admin_retour_en_retard_creates_amende(): void
    {
        $admin = User::factory()->admin()->create();
        $livre = Livre::factory()->indisponible()->create(['stock' => 0]);
        $emprunt = Emprunt::factory()->create([
            'livre_id'          => $livre->id,
            'date_retour_prevue' => now()->subDays(5)->toDateString(),
        ]);

        $this->actingAs($admin)
            ->post(route('retours.store'), [
                'emprunt_id'  => $emprunt->id,
                'date_retour' => now()->toDateString(),
            ])
            ->assertRedirect(route('retours.index'));

        $this->assertDatabaseHas('retours', [
            'emprunt_id' => $emprunt->id,
            'retard'     => true,
        ]);

        $this->assertDatabaseCount('amendes', 1);
        $this->assertEquals(500, Amende::first()->prix);
    }

    public function test_etudiant_sees_only_own_retours(): void
    {
        $user = User::factory()->etudiant()->create();
        $etudiant = Etudiant::factory()->create(['user_id' => $user->id]);

        $emprunt = Emprunt::factory()->create(['etudiant_id' => $etudiant->id]);
        Retour::factory()->create(['emprunt_id' => $emprunt->id]);

        // Retour d'un autre étudiant
        Retour::factory()->create();

        $response = $this->actingAs($user)->get(route('retours.index'));

        $response->assertStatus(200);
        $this->assertEquals(1, $response->viewData('retours')->total());
    }
}
