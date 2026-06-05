<?php

namespace Tests\Feature;

use App\Models\Emprunt;
use App\Models\Etudiant;
use App\Models\Livre;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class EmpruntTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_emprunt_list_requires_authentication(): void
    {
        $this->get('/emprunts')->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_emprunts(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/emprunts')
            ->assertStatus(200);
    }

    public function test_non_admin_cannot_access_emprunt_create(): void
    {
        $user = User::factory()->create(['role' => 'etudiant']);

        $this->actingAs($user)
            ->get('/emprunts/creer')
            ->assertStatus(403);
    }

    public function test_admin_can_create_emprunt(): void
    {
        $admin = User::factory()->admin()->create();
        $etudiant = Etudiant::factory()->create();
        $livre = Livre::factory()->disponible()->create(['stock' => 3]);

        $this->actingAs($admin)->post('/emprunts', [
            'etudiant_id'       => $etudiant->id,
            'livre_id'          => $livre->id,
            'date_emprunt'      => '2026-04-01',
            'date_retour_prevue' => '2026-04-15',
        ])->assertRedirect(route('emprunts.index'));

        $this->assertDatabaseHas('emprunts', [
            'etudiant_id' => $etudiant->id,
            'livre_id'    => $livre->id,
        ]);

        $this->assertEquals(2, $livre->fresh()->stock);
    }

    public function test_non_admin_cannot_create_emprunt(): void
    {
        $user = User::factory()->create(['role' => 'etudiant']);

        $this->actingAs($user)
            ->post('/emprunts', [])
            ->assertStatus(403);
    }

    public function test_cannot_create_emprunt_for_unavailable_livre(): void
    {
        $admin = User::factory()->admin()->create();
        $etudiant = Etudiant::factory()->create();
        $livre = Livre::factory()->indisponible()->create();

        $this->actingAs($admin)->post('/emprunts', [
            'etudiant_id'       => $etudiant->id,
            'livre_id'          => $livre->id,
            'date_emprunt'      => '2026-04-01',
            'date_retour_prevue' => '2026-04-15',
        ])->assertSessionHasErrors('livre_id');

        $this->assertDatabaseCount('emprunts', 0);
    }

    public function test_emprunt_validation_requires_all_fields(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/emprunts', [])
            ->assertSessionHasErrors(['etudiant_id', 'livre_id', 'date_emprunt', 'date_retour_prevue']);
    }

    public function test_date_retour_prevue_must_be_after_date_emprunt(): void
    {
        $admin = User::factory()->admin()->create();
        $etudiant = Etudiant::factory()->create();
        $livre = Livre::factory()->disponible()->create();

        $this->actingAs($admin)->post('/emprunts', [
            'etudiant_id'       => $etudiant->id,
            'livre_id'          => $livre->id,
            'date_emprunt'      => '2026-04-15',
            'date_retour_prevue' => '2026-04-01',
        ])->assertSessionHasErrors('date_retour_prevue');
    }

    public function test_etudiant_sees_only_own_emprunts(): void
    {
        $user = User::factory()->create(['role' => 'etudiant']);
        $etudiant = Etudiant::factory()->create(['user_id' => $user->id]);
        $autreEtudiant = Etudiant::factory()->create();
        $livre = Livre::factory()->disponible()->create();

        Emprunt::factory()->create(['etudiant_id' => $etudiant->id, 'livre_id' => $livre->id]);
        Emprunt::factory()->create(['etudiant_id' => $autreEtudiant->id, 'livre_id' => $livre->id]);

        $response = $this->actingAs($user)->get('/emprunts');
        $response->assertStatus(200);

        $emprunts = $response->viewData('emprunts');
        $this->assertEquals(1, $emprunts->total());
        $this->assertEquals($etudiant->id, $emprunts->first()->etudiant_id);
    }

    public function test_cannot_create_emprunt_when_student_has_three_active(): void
    {
        $admin = User::factory()->admin()->create();
        $etudiant = Etudiant::factory()->create();
        $livres = Livre::factory()->disponible()->count(4)->create(['stock' => 5]);

        // 3 emprunts actifs (sans retour)
        foreach ($livres->take(3) as $livre) {
            Emprunt::factory()->create(['etudiant_id' => $etudiant->id, 'livre_id' => $livre->id]);
        }

        $this->actingAs($admin)->post('/emprunts', [
            'etudiant_id'       => $etudiant->id,
            'livre_id'          => $livres->last()->id,
            'date_emprunt'      => now()->toDateString(),
            'date_retour_prevue' => now()->addDays(14)->toDateString(),
        ])->assertSessionHasErrors('etudiant_id');

        $this->assertDatabaseCount('emprunts', 3);
    }
}
