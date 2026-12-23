<?php

// Remplit la base avec les données de départ : comptes de démo, listes communes, puis membres et recettes de démonstration.

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'bio' => 'Compte de test pour essayer le site.',
        ]);

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@recipeshare.fr',
            'bio' => "Administrateur de RecipeShare.",
            'is_admin' => true,
        ]);

        $this->call([
            IngredientSeeder::class,
            AllergenSeeder::class,
            CategorySeeder::class,
            RecipeSeeder::class,
        ]);
    }
}
