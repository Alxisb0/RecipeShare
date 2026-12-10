<?php

// Remplit la liste commune avec des ingrédients courants (proposés lors de la saisie d'une recette).

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Ail',
            'Amande',
            'Aubergine',
            'Avocat',
            'Banane',
            'Basilic',
            'Beurre',
            'Bœuf',
            'Brocoli',
            'Cannelle',
            'Carotte',
            'Champignon',
            'Chocolat',
            'Chou-fleur',
            'Ciboulette',
            'Citron',
            'Concombre',
            'Coriandre',
            'Courgette',
            'Crème fraîche',
            'Crevette',
            'Cumin',
            'Curry',
            'Échalote',
            'Épinard',
            'Farine',
            'Fraise',
            'Fromage râpé',
            'Gingembre',
            'Haricot vert',
            'Huile d\'olive',
            'Jambon',
            'Lait',
            'Lardons',
            'Levure chimique',
            'Lentilles',
            'Miel',
            'Moutarde',
            'Mozzarella',
            'Noix',
            'Œuf',
            'Oignon',
            'Orange',
            'Paprika',
            'Parmesan',
            'Pâtes',
            'Persil',
            'Petits pois',
            'Poireau',
            'Poivre',
            'Poivron',
            'Pomme',
            'Pomme de terre',
            'Porc',
            'Poulet',
            'Riz',
            'Saumon',
            'Sauce soja',
            'Sel',
            'Sucre',
            'Sucre vanillé',
            'Thon',
            'Thym',
            'Tomate',
            'Vinaigre',
            'Yaourt',
        ];

        foreach ($names as $name) {
            Ingredient::create(['name' => $name]);
        }
    }
}
