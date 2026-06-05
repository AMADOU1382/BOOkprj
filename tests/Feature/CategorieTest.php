<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Livre;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CategorieTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_manage_categories(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('categories.index'))
            ->assertStatus(200);

        $this->actingAs($admin)
            ->post(route('categories.store'), ['libelle' => 'Informatique'])
            ->assertRedirect();

        $categorie = Categorie::where('libelle', 'Informatique')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('categories.update', $categorie), ['libelle' => 'Systèmes'])
            ->assertRedirect();

        $this->assertDatabaseHas('categories', ['id' => $categorie->id, 'libelle' => 'Systèmes']);
    }

    public function test_regular_user_cannot_manage_categories(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('categories.index'))
            ->assertForbidden();
    }

    public function test_category_with_books_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $categorie = Categorie::factory()->create();
        Livre::factory()->create(['categorie_id' => $categorie->id]);

        $this->actingAs($admin)
            ->delete(route('categories.destroy', $categorie))
            ->assertRedirect();

        $this->assertDatabaseHas('categories', ['id' => $categorie->id]);
    }
}
