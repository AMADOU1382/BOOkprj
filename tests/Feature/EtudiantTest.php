<?php

namespace Tests\Feature;

use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class EtudiantTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_view_etudiant_management_screens(): void
    {
        $admin = User::factory()->admin()->create();
        $etudiant = Etudiant::factory()->create();

        $this->actingAs($admin)->get(route('etudiants.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('etudiants.create'))->assertStatus(200);
        $this->actingAs($admin)->get(route('etudiants.show', $etudiant))->assertStatus(200);
        $this->actingAs($admin)->get(route('etudiants.edit', $etudiant))->assertStatus(200);
    }

    public function test_admin_can_update_etudiant(): void
    {
        $admin = User::factory()->admin()->create();
        $etudiant = Etudiant::factory()->create(['prenom' => 'Ancien']);

        $this->actingAs($admin)->put(route('etudiants.update', $etudiant), [
            'prenom' => 'Nouveau',
            'nom' => $etudiant->nom,
            'email' => $etudiant->email,
            'telephone' => $etudiant->telephone,
        ])->assertRedirect(route('etudiants.show', $etudiant));

        $this->assertDatabaseHas('etudiants', [
            'id' => $etudiant->id,
            'prenom' => 'Nouveau',
        ]);
    }

    public function test_regular_user_cannot_manage_etudiants(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('etudiants.index'))
            ->assertForbidden();
    }
}
