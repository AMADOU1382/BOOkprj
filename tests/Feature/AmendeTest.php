<?php

namespace Tests\Feature;

use App\Models\Amende;
use App\Models\Emprunt;
use App\Models\Etudiant;
use App\Models\Retour;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AmendeTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_amendes_requires_authentication(): void
    {
        $this->get(route('amendes.index'))->assertRedirect(route('login'));
    }

    public function test_admin_sees_all_amendes(): void
    {
        $admin = User::factory()->admin()->create();
        Amende::factory()->create();
        Amende::factory()->create();

        $response = $this->actingAs($admin)->get(route('amendes.index'));

        $response->assertStatus(200);
        $this->assertEquals(2, $response->viewData('amendes')->total());
    }

    public function test_etudiant_sees_only_own_amendes(): void
    {
        $user = User::factory()->etudiant()->create();
        $etudiant = Etudiant::factory()->create(['user_id' => $user->id]);

        $emprunt = Emprunt::factory()->create(['etudiant_id' => $etudiant->id]);
        $retour = Retour::factory()->enRetard()->create(['emprunt_id' => $emprunt->id]);
        Amende::factory()->create(['emprunt_id' => $emprunt->id, 'retour_id' => $retour->id]);

        // Amende d'un autre étudiant (ne doit pas apparaître)
        Amende::factory()->create();

        $response = $this->actingAs($user)->get(route('amendes.index'));

        $response->assertStatus(200);
        $this->assertEquals(1, $response->viewData('amendes')->total());
    }

    public function test_admin_can_mark_amende_as_paid(): void
    {
        $admin = User::factory()->admin()->create();
        $amende = Amende::factory()->create(['payee' => false]);

        $this->actingAs($admin)
            ->patch(route('amendes.payer', $amende))
            ->assertRedirect();

        $amende->refresh();
        $this->assertTrue($amende->payee);
        $this->assertNotNull($amende->date_paiement);
    }

    public function test_non_admin_cannot_mark_amende_as_paid(): void
    {
        $user = User::factory()->etudiant()->create();
        $amende = Amende::factory()->create(['payee' => false]);

        $this->actingAs($user)
            ->patch(route('amendes.payer', $amende))
            ->assertForbidden();

        $this->assertFalse($amende->fresh()->payee);
    }

    public function test_cannot_mark_already_paid_amende(): void
    {
        $admin = User::factory()->admin()->create();
        $amende = Amende::factory()->payee()->create();

        $this->actingAs($admin)
            ->patch(route('amendes.payer', $amende))
            ->assertRedirect()
            ->assertSessionHas('error');
    }
}
