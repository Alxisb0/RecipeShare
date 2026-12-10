<?php

// Remplit la liste des 14 allergènes à déclaration obligatoire en Europe.

namespace Database\Seeders;

use App\Models\Allergen;
use Illuminate\Database\Seeder;

class AllergenSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Gluten',
            'Crustacés',
            'Œufs',
            'Poissons',
            'Arachides',
            'Soja',
            'Lait',
            'Fruits à coque',
            'Céleri',
            'Moutarde',
            'Graines de sésame',
            'Sulfites',
            'Lupin',
            'Mollusques',
        ];

        foreach ($names as $name) {
            Allergen::create(['name' => $name]);
        }
    }
}
