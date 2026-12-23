<?php

// Remplit la base avec les données de départ : comptes de démo, listes communes et recettes.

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
        ]);

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@recipeshare.fr',
            'is_admin' => true,
        ]);

        User::factory(3)->create();

        $this->call([
            IngredientSeeder::class,
            AllergenSeeder::class,
            CategorySeeder::class,
            RecipeSeeder::class,
        ]);
    }
}
