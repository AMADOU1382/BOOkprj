<?php

namespace Tests\Feature;

use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_authenticated_user_can_view_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertStatus(200);
    }

    public function test_user_can_update_profile_and_linked_etudiant_email(): void
    {
        $user = User::factory()->etudiant()->create(['email' => 'old@example.com']);
        Etudiant::factory()->create([
            'user_id' => $user->id,
            'email' => 'old@example.com',
        ]);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Nouveau Nom',
                'email' => 'new@example.com',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nouveau Nom',
            'email' => 'new@example.com',
        ]);

        $this->assertDatabaseHas('etudiants', [
            'user_id' => $user->id,
            'email' => 'new@example.com',
        ]);
    }

    public function test_user_can_update_password_with_current_password(): void
    {
        $user = User::factory()->create(['password' => bcrypt('ancien-password')]);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'current_password' => 'ancien-password',
                'password' => 'nouveau-password',
                'password_confirmation' => 'nouveau-password',
            ])
            ->assertRedirect();

        $this->assertTrue(Hash::check('nouveau-password', $user->fresh()->password));
    }
}
