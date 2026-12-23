<?php

// Crée des recettes de démonstration réalistes, avec leurs ingrédients, allergènes et quelques commentaires.

namespace Database\Seeders;

use App\Models\Allergen;
use App\Models\AllergenRecipe;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use App\Models\User;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $recipes = [
            [
                'title' => 'Crêpes maison',
                'category' => 'Desserts',
                'description' => 'Des crêpes fines et légères, parfaites pour le goûter ou la Chandeleur.',
                'steps' => "Mélanger la farine et le sucre. Ajouter les œufs puis le lait petit à petit en fouettant. Ajouter le beurre fondu et laisser reposer 1 heure. Cuire dans une poêle chaude légèrement beurrée, environ 1 minute de chaque côté.",
                'ingredients' => ['Farine' => '250 g', 'Œuf' => '4', 'Lait' => '50 cl', 'Sucre' => '2 c. à soupe', 'Beurre' => '50 g'],
                'allergens' => ['Gluten', 'Œufs', 'Lait'],
            ],
            [
                'title' => 'Pâtes à la carbonara',
                'category' => 'Plats principaux',
                'description' => 'La recette rapide et crémeuse que tout le monde adore.',
                'steps' => "Cuire les pâtes dans une grande casserole d'eau salée. Faire dorer les lardons à la poêle. Mélanger les œufs avec le parmesan et du poivre. Égoutter les pâtes, les mélanger hors du feu avec les lardons puis le mélange œufs-parmesan.",
                'ingredients' => ['Pâtes' => '400 g', 'Lardons' => '200 g', 'Œuf' => '3', 'Parmesan' => '80 g', 'Poivre' => '1 pincée'],
                'allergens' => ['Gluten', 'Œufs', 'Lait'],
            ],
            [
                'title' => 'Salade tomate mozzarella',
                'category' => 'Entrées',
                'description' => 'Une entrée fraîche et colorée, prête en 10 minutes.',
                'steps' => "Couper les tomates et la mozzarella en tranches. Les disposer en alternance dans une assiette. Ajouter les feuilles de basilic, un filet d'huile d'olive, du sel et du poivre.",
                'ingredients' => ['Tomate' => '4', 'Mozzarella' => '250 g', 'Basilic' => '1 bouquet', "Huile d'olive" => '3 c. à soupe', 'Sel' => '1 pincée'],
                'allergens' => ['Lait'],
            ],
            [
                'title' => 'Poulet au curry et riz',
                'category' => 'Plats principaux',
                'description' => 'Un plat parfumé et doux, idéal pour un repas en famille.',
                'steps' => "Faire revenir l'oignon et l'ail émincés. Ajouter le poulet coupé en morceaux et le faire dorer. Saupoudrer de curry, verser la crème fraîche et laisser mijoter 20 minutes. Servir avec le riz cuit.",
                'ingredients' => ['Poulet' => '600 g', 'Oignon' => '1', 'Ail' => '2 gousses', 'Curry' => '2 c. à soupe', 'Crème fraîche' => '20 cl', 'Riz' => '300 g'],
                'allergens' => ['Lait'],
            ],
            [
                'title' => 'Gâteau au chocolat fondant',
                'category' => 'Desserts',
                'description' => 'Un gâteau très chocolaté avec un cœur fondant.',
                'steps' => "Faire fondre le chocolat avec le beurre. Fouetter les œufs avec le sucre, puis ajouter le chocolat fondu et la farine. Verser dans un moule beurré et cuire 20 minutes à 180 °C.",
                'ingredients' => ['Chocolat' => '200 g', 'Beurre' => '150 g', 'Œuf' => '4', 'Sucre' => '120 g', 'Farine' => '50 g'],
                'allergens' => ['Gluten', 'Œufs', 'Lait'],
            ],
            [
                'title' => 'Saumon au four et légumes',
                'category' => 'Plats principaux',
                'description' => 'Un plat léger et équilibré, cuit tout simplement au four.',
                'steps' => "Couper les courgettes et les carottes en rondelles. Les disposer dans un plat avec le saumon, arroser d'huile d'olive et de jus de citron. Saler, poivrer et cuire 25 minutes à 200 °C.",
                'ingredients' => ['Saumon' => '4 pavés', 'Courgette' => '2', 'Carotte' => '3', 'Citron' => '1', "Huile d'olive" => '2 c. à soupe'],
                'allergens' => ['Poissons'],
            ],
            [
                'title' => 'Soupe poireaux pommes de terre',
                'category' => 'Entrées',
                'description' => "Une soupe réconfortante pour les soirées d'hiver.",
                'steps' => "Éplucher et couper les pommes de terre et les poireaux. Les faire cuire 30 minutes dans de l'eau salée. Mixer, puis ajouter la crème fraîche avant de servir.",
                'ingredients' => ['Poireau' => '3', 'Pomme de terre' => '4', 'Crème fraîche' => '10 cl', 'Sel' => '1 pincée'],
                'allergens' => ['Lait'],
            ],
            [
                'title' => 'Smoothie banane fraise',
                'category' => 'Boissons',
                'description' => 'Une boisson fruitée et onctueuse pour bien commencer la journée.',
                'steps' => "Mettre la banane, les fraises, le yaourt et le miel dans un blender. Mixer jusqu'à obtenir un mélange lisse. Servir bien frais.",
                'ingredients' => ['Banane' => '1', 'Fraise' => '150 g', 'Yaourt' => '1', 'Miel' => '1 c. à café'],
                'allergens' => ['Lait'],
            ],
        ];

        $users = User::all();

        foreach ($recipes as $index => $data) {
            $recipe = Recipe::create([
                'user_id' => $users[$index % count($users)]->id,
                'category_id' => Category::where('name', $data['category'])->first()->id,
                'title' => $data['title'],
                'description' => $data['description'],
                'steps' => $data['steps'],
                'image' => null,
            ]);

            foreach ($data['ingredients'] as $name => $quantity) {
                RecipeIngredient::create([
                    'recipe_id' => $recipe->id,
                    'ingredient_id' => Ingredient::where('name', $name)->first()->id,
                    'quantity' => $quantity,
                ]);
            }

            foreach ($data['allergens'] as $name) {
                AllergenRecipe::create([
                    'recipe_id' => $recipe->id,
                    'allergen_id' => Allergen::where('name', $name)->first()->id,
                ]);
            }

            Comment::create([
                'user_id' => $users[($index + 1) % count($users)]->id,
                'recipe_id' => $recipe->id,
                'content' => 'Testée ce week-end, toute la famille a adoré !',
            ]);
        }
    }
}
