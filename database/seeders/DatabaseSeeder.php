<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Recipe;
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

        $this->call([
            IngredientSeeder::class,
            AllergenSeeder::class,
            CategorySeeder::class,
        ]);

        Recipe::factory(10)->create();
    }
}
