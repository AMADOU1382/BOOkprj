<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Livre;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class LivreTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_catalogue_is_publicly_accessible(): void
    {
        $this->get('/catalogue')
            ->assertStatus(200)
            ->assertViewHas('livres');
    }

    public function test_authenticated_user_can_view_catalogue(): void
    {
        $user = User::factory()->create();
        Livre::factory(5)->create();

        $this->actingAs($user)
            ->get('/catalogue')
            ->assertStatus(200)
            ->assertViewHas('livres');
    }

    public function test_catalogue_shows_all_books(): void
    {
        $user = User::factory()->create();
        Livre::factory(10)->create();

        $response = $this->actingAs($user)->get('/catalogue');

        $response->assertStatus(200);
        $this->assertEquals(10, $response->viewData('livres')->total());
    }

    public function test_catalogue_search_filters_by_title(): void
    {
        $user = User::factory()->create();
        Livre::factory()->create(['titre' => 'Algorithmique avancée']);
        Livre::factory()->create(['titre' => 'Base de données']);

        $response = $this->actingAs($user)->get('/catalogue?search=Algorithmique');

        $this->assertEquals(1, $response->viewData('livres')->total());
    }

    public function test_catalogue_search_filters_by_author(): void
    {
        $user = User::factory()->create();
        Livre::factory()->create(['auteur' => 'Jean Dupont']);
        Livre::factory()->create(['auteur' => 'Marie Martin']);

        $response = $this->actingAs($user)->get('/catalogue?search=Dupont');

        $this->assertEquals(1, $response->viewData('livres')->total());
    }

    public function test_catalogue_filters_by_category(): void
    {
        $informatique = Categorie::factory()->create(['libelle' => 'Informatique']);
        $droit = Categorie::factory()->create(['libelle' => 'Droit']);
        Livre::factory()->create(['categorie_id' => $informatique->id]);
        Livre::factory()->create(['categorie_id' => $droit->id]);

        $response = $this->get('/catalogue?categorie_id=' . $informatique->id);

        $this->assertEquals(1, $response->viewData('livres')->total());
    }

    public function test_catalogue_search_filters_by_isbn(): void
    {
        Livre::factory()->create(['isbn' => '9780000000001']);
        Livre::factory()->create(['isbn' => '9780000000002']);

        $response = $this->get('/catalogue?search=0000000001');

        $this->assertEquals(1, $response->viewData('livres')->total());
    }

    public function test_admin_can_view_livre_management_screens(): void
    {
        $admin = User::factory()->admin()->create();
        $livre = Livre::factory()->create();

        $this->actingAs($admin)->get(route('livres.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('livres.create'))->assertStatus(200);
        $this->actingAs($admin)->get(route('livres.show', $livre))->assertStatus(200);
        $this->actingAs($admin)->get(route('livres.edit', $livre))->assertStatus(200);
    }

    public function test_admin_can_update_livre(): void
    {
        $admin = User::factory()->admin()->create();
        $livre = Livre::factory()->create(['titre' => 'Ancien titre']);

        $this->actingAs($admin)->put(route('livres.update', $livre), [
            'isbn' => '9780000000999',
            'titre' => 'Nouveau titre',
            'auteur' => $livre->auteur,
            'annee_publication' => $livre->annee_publication,
            'stock' => $livre->stock,
        ])->assertRedirect(route('livres.show', $livre));

        $this->assertDatabaseHas('livres', [
            'id' => $livre->id,
            'titre' => 'Nouveau titre',
            'isbn' => '9780000000999',
        ]);
    }

    public function test_regular_user_cannot_manage_livres(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('livres.index'))
            ->assertForbidden();
    }
}
