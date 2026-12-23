<?php

// Remplit la liste des catégories de recettes.

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Entrées',
            'Plats principaux',
            'Desserts',
            'Boissons',
            'Accompagnements',
            'Petit-déjeuner',
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category
            ]);
        }
    }
}
