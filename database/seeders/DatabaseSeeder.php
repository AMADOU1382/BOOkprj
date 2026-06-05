<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Admin account
        User::factory()->create([
            'name'     => 'Admin BookNet',
            'email'    => 'admin@booknet.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Linked student account (User + Etudiant)
        $etudiantUser = User::factory()->create([
            'name'     => 'Aminata Diallo',
            'email'    => 'etudiant@booknet.com',
            'password' => Hash::make('password'),
            'role'     => 'etudiant',
        ]);

        Etudiant::create([
            'user_id'   => $etudiantUser->id,
            'nom'       => 'Diallo',
            'prenom'    => 'Aminata',
            'email'     => 'etudiant@booknet.com',
            'telephone' => '0707070707',
        ]);

        // Categories
        $categories = collect(['Informatique', 'Mathématiques', 'Gestion', 'Droit', 'Sciences', 'Lettres'])
            ->map(fn (string $libelle) => Categorie::firstOrCreate(['libelle' => $libelle]));

        // 20 random students (no linked user)
        Etudiant::factory(20)->create();

        // Books
        \App\Models\Livre::factory(30)->disponible()->create([
            'categorie_id' => $categories->random()->id,
        ]);

        \App\Models\Livre::factory(5)->indisponible()->create([
            'categorie_id' => $categories->random()->id,
        ]);
    }
}
