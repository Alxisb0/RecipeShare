<?php

// Crée un jeu de démonstration complet : membres avec bio, recettes (ingrédients, quantités, allergènes), commentaires, likes et favoris.

namespace Database\Seeders;

use App\Models\Allergen;
use App\Models\AllergenRecipe;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Favorite;
use App\Models\Ingredient;
use App\Models\Like;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['Camille Martin', 'camille@recipeshare.fr', 'Pâtissière amateur depuis toujours, je partage mes desserts préférés.'],
            ['Lucas Bernard', 'lucas@recipeshare.fr', 'Étudiant, je cuisine vite, bien et pas cher.'],
            ['Emma Petit', 'emma@recipeshare.fr', 'Végétarienne, j\'adore les légumes de saison.'],
            ['Hugo Durand', 'hugo@recipeshare.fr', 'Passionné de cuisine du monde et d\'épices.'],
            ['Léa Moreau', 'lea@recipeshare.fr', 'Maman de deux enfants, des plats simples que toute la famille aime.'],
            ['Nathan Laurent', 'nathan@recipeshare.fr', 'Sportif, je cherche des recettes saines et équilibrées.'],
            ['Chloé Simon', 'chloe@recipeshare.fr', 'Fan de brunch le dimanche matin.'],
            ['Thomas Michel', 'thomas@recipeshare.fr', 'Le barbecue, c\'est ma passion.'],
            ['Inès Lefebvre', 'ines@recipeshare.fr', 'Cuisine méditerranéenne et repas entre amis.'],
            ['Julien Garcia', 'julien@recipeshare.fr', 'Boissons maison, chaudes ou fraîches selon la saison.'],
        ];

        foreach ($members as $member) {
            User::create([
                'name' => $member[0],
                'email' => $member[1],
                'password' => Hash::make('password'),
                'bio' => $member[2],
            ]);
        }

        $recipes = [
            [
                'author' => 'camille@recipeshare.fr',
                'title' => 'Crêpes maison',
                'category' => 'Desserts',
                'description' => 'Des crêpes fines et légères, parfaites pour le goûter.',
                'steps' => 'Mélanger la farine et le sucre. Ajouter les œufs puis le lait petit à petit en fouettant. Ajouter le beurre fondu et laisser reposer 1 heure. Cuire dans une poêle chaude, 1 minute de chaque côté.',
                'ingredients' => ['Farine' => '250 g', 'Œuf' => '4', 'Lait' => '50 cl', 'Sucre' => '2 c. à soupe', 'Beurre' => '50 g'],
                'allergens' => ['Gluten', 'Œufs', 'Lait'],
            ],
            [
                'author' => 'camille@recipeshare.fr',
                'title' => 'Gâteau au chocolat fondant',
                'category' => 'Desserts',
                'description' => 'Un gâteau très chocolaté avec un cœur fondant.',
                'steps' => 'Faire fondre le chocolat avec le beurre. Fouetter les œufs avec le sucre, ajouter le chocolat fondu puis la farine. Verser dans un moule beurré et cuire 20 minutes à 180 °C.',
                'ingredients' => ['Chocolat' => '200 g', 'Beurre' => '150 g', 'Œuf' => '4', 'Sucre' => '120 g', 'Farine' => '50 g'],
                'allergens' => ['Gluten', 'Œufs', 'Lait'],
            ],
            [
                'author' => 'camille@recipeshare.fr',
                'title' => 'Tarte aux pommes',
                'category' => 'Desserts',
                'description' => 'La tarte classique, croustillante et parfumée à la cannelle.',
                'steps' => 'Étaler la pâte dans un moule. Éplucher et couper les pommes en fines lamelles, les disposer sur la pâte. Saupoudrer de sucre et de cannelle, ajouter quelques morceaux de beurre. Cuire 35 minutes à 190 °C.',
                'ingredients' => ['Pâte brisée' => '1', 'Pomme' => '5', 'Sucre' => '50 g', 'Cannelle' => '1 c. à café', 'Beurre' => '30 g'],
                'allergens' => ['Gluten', 'Lait'],
            ],
            [
                'author' => 'lucas@recipeshare.fr',
                'title' => 'Pâtes à la carbonara',
                'category' => 'Plats principaux',
                'description' => 'La recette rapide et crémeuse que tout le monde adore.',
                'steps' => 'Cuire les pâtes dans de l\'eau salée. Faire dorer les lardons. Mélanger les œufs, le parmesan et du poivre. Égoutter les pâtes, les mélanger hors du feu avec les lardons puis le mélange œufs-parmesan.',
                'ingredients' => ['Pâtes' => '400 g', 'Lardons' => '200 g', 'Œuf' => '3', 'Parmesan' => '80 g', 'Poivre' => '1 pincée'],
                'allergens' => ['Gluten', 'Œufs', 'Lait'],
            ],
            [
                'author' => 'lucas@recipeshare.fr',
                'title' => 'Croque-monsieur',
                'category' => 'Plats principaux',
                'description' => 'Le classique des soirs pressés, doré et fondant.',
                'steps' => 'Beurrer les tranches de pain. Placer une tranche de jambon et du fromage râpé entre deux tranches. Ajouter du fromage sur le dessus et cuire 10 minutes au four à 200 °C.',
                'ingredients' => ['Pain de mie' => '8 tranches', 'Jambon' => '4 tranches', 'Fromage râpé' => '100 g', 'Beurre' => '30 g'],
                'allergens' => ['Gluten', 'Lait'],
            ],
            [
                'author' => 'lucas@recipeshare.fr',
                'title' => 'Omelette aux champignons',
                'category' => 'Petit-déjeuner',
                'description' => 'Une omelette baveuse prête en 10 minutes.',
                'steps' => 'Faire revenir les champignons émincés dans le beurre. Battre les œufs avec du sel et du poivre, les verser dans la poêle et cuire à feu doux. Plier l\'omelette et servir aussitôt.',
                'ingredients' => ['Œuf' => '4', 'Champignon' => '150 g', 'Beurre' => '15 g', 'Sel' => '1 pincée', 'Poivre' => '1 pincée'],
                'allergens' => ['Œufs', 'Lait'],
            ],
            [
                'author' => 'emma@recipeshare.fr',
                'title' => 'Salade tomate mozzarella',
                'category' => 'Entrées',
                'description' => 'Une entrée fraîche et colorée, prête en 10 minutes.',
                'steps' => 'Couper les tomates et la mozzarella en tranches et les disposer en alternance. Ajouter le basilic, un filet d\'huile d\'olive, du sel et du poivre.',
                'ingredients' => ['Tomate' => '4', 'Mozzarella' => '250 g', 'Basilic' => '1 bouquet', 'Huile d\'olive' => '3 c. à soupe', 'Sel' => '1 pincée'],
                'allergens' => ['Lait'],
            ],
            [
                'author' => 'emma@recipeshare.fr',
                'title' => 'Soupe poireaux pommes de terre',
                'category' => 'Entrées',
                'description' => 'Une soupe réconfortante pour les soirées d\'hiver.',
                'steps' => 'Éplucher et couper les pommes de terre et les poireaux. Cuire 30 minutes dans de l\'eau salée. Mixer, puis ajouter la crème fraîche avant de servir.',
                'ingredients' => ['Poireau' => '3', 'Pomme de terre' => '4', 'Crème fraîche' => '10 cl', 'Sel' => '1 pincée'],
                'allergens' => ['Lait'],
            ],
            [
                'author' => 'emma@recipeshare.fr',
                'title' => 'Risotto aux champignons',
                'category' => 'Plats principaux',
                'description' => 'Un risotto crémeux, végétarien et plein de saveurs.',
                'steps' => 'Faire revenir l\'oignon dans l\'huile, ajouter le riz et le nacrer 2 minutes. Ajouter le bouillon louche par louche en remuant pendant 18 minutes. Ajouter les champignons poêlés et le parmesan.',
                'ingredients' => ['Riz' => '300 g', 'Champignon' => '250 g', 'Oignon' => '1', 'Bouillon de légumes' => '1 l', 'Parmesan' => '50 g', 'Huile d\'olive' => '2 c. à soupe'],
                'allergens' => ['Lait', 'Céleri'],
            ],
            [
                'author' => 'emma@recipeshare.fr',
                'title' => 'Ratatouille',
                'category' => 'Accompagnements',
                'description' => 'Les légumes du soleil mijotés doucement.',
                'steps' => 'Couper tous les légumes en dés. Les faire revenir séparément dans l\'huile d\'olive, puis les réunir avec l\'ail et le thym. Laisser mijoter 40 minutes à feu doux.',
                'ingredients' => ['Aubergine' => '1', 'Courgette' => '2', 'Poivron' => '2', 'Tomate' => '4', 'Oignon' => '1', 'Ail' => '2 gousses', 'Thym' => '1 branche', 'Huile d\'olive' => '4 c. à soupe'],
                'allergens' => [],
            ],
            [
                'author' => 'hugo@recipeshare.fr',
                'title' => 'Poulet au curry et riz',
                'category' => 'Plats principaux',
                'description' => 'Un plat parfumé et doux, idéal en famille.',
                'steps' => 'Faire revenir l\'oignon et l\'ail. Ajouter le poulet en morceaux et le faire dorer. Saupoudrer de curry, verser la crème et laisser mijoter 20 minutes. Servir avec le riz.',
                'ingredients' => ['Poulet' => '600 g', 'Oignon' => '1', 'Ail' => '2 gousses', 'Curry' => '2 c. à soupe', 'Crème fraîche' => '20 cl', 'Riz' => '300 g'],
                'allergens' => ['Lait'],
            ],
            [
                'author' => 'hugo@recipeshare.fr',
                'title' => 'Riz cantonais',
                'category' => 'Plats principaux',
                'description' => 'Le riz sauté façon restaurant asiatique.',
                'steps' => 'Cuire le riz la veille si possible. Faire une omelette fine et la couper en lanières. Faire sauter le riz avec le jambon en dés, les petits pois et l\'omelette. Assaisonner avec la sauce soja.',
                'ingredients' => ['Riz' => '300 g', 'Œuf' => '2', 'Jambon' => '2 tranches', 'Petits pois' => '150 g', 'Sauce soja' => '3 c. à soupe'],
                'allergens' => ['Œufs', 'Soja', 'Gluten'],
            ],
            [
                'author' => 'hugo@recipeshare.fr',
                'title' => 'Guacamole',
                'category' => 'Entrées',
                'description' => 'La sauce mexicaine à base d\'avocat, parfaite à l\'apéritif.',
                'steps' => 'Écraser les avocats à la fourchette. Ajouter le jus de citron, l\'oignon et la tomate en petits dés, la coriandre, du sel et du poivre. Servir avec des chips de maïs.',
                'ingredients' => ['Avocat' => '3', 'Citron' => '1', 'Oignon' => '1/2', 'Tomate' => '1', 'Coriandre' => 'quelques feuilles', 'Sel' => '1 pincée'],
                'allergens' => [],
            ],
            [
                'author' => 'lea@recipeshare.fr',
                'title' => 'Hachis parmentier',
                'category' => 'Plats principaux',
                'description' => 'Le plat familial par excellence.',
                'steps' => 'Cuire les pommes de terre et les écraser en purée avec le lait et le beurre. Faire revenir l\'oignon et la viande hachée. Mettre la viande dans un plat, couvrir de purée, parsemer de fromage râpé et gratiner 20 minutes.',
                'ingredients' => ['Pomme de terre' => '1 kg', 'Bœuf' => '500 g haché', 'Oignon' => '1', 'Lait' => '20 cl', 'Beurre' => '40 g', 'Fromage râpé' => '80 g'],
                'allergens' => ['Lait'],
            ],
            [
                'author' => 'lea@recipeshare.fr',
                'title' => 'Gratin dauphinois',
                'category' => 'Accompagnements',
                'description' => 'Des pommes de terre fondantes cuites dans la crème.',
                'steps' => 'Éplucher et couper les pommes de terre en fines rondelles. Les disposer dans un plat frotté à l\'ail. Verser le lait et la crème, saler, poivrer et cuire 1 heure à 160 °C.',
                'ingredients' => ['Pomme de terre' => '1 kg', 'Lait' => '30 cl', 'Crème fraîche' => '30 cl', 'Ail' => '1 gousse', 'Sel' => '1 pincée'],
                'allergens' => ['Lait'],
            ],
            [
                'author' => 'lea@recipeshare.fr',
                'title' => 'Quiche lorraine',
                'category' => 'Plats principaux',
                'description' => 'La vraie quiche aux lardons, simple et gourmande.',
                'steps' => 'Étaler la pâte dans un moule. Faire dorer les lardons et les répartir sur la pâte. Battre les œufs avec la crème et le lait, verser sur les lardons et cuire 35 minutes à 180 °C.',
                'ingredients' => ['Pâte brisée' => '1', 'Lardons' => '200 g', 'Œuf' => '3', 'Crème fraîche' => '20 cl', 'Lait' => '10 cl'],
                'allergens' => ['Gluten', 'Œufs', 'Lait'],
            ],
            [
                'author' => 'nathan@recipeshare.fr',
                'title' => 'Saumon au four et légumes',
                'category' => 'Plats principaux',
                'description' => 'Un plat léger et équilibré, cuit tout simplement au four.',
                'steps' => 'Couper les courgettes et les carottes en rondelles. Les disposer dans un plat avec le saumon, arroser d\'huile d\'olive et de jus de citron. Saler, poivrer et cuire 25 minutes à 200 °C.',
                'ingredients' => ['Saumon' => '4 pavés', 'Courgette' => '2', 'Carotte' => '3', 'Citron' => '1', 'Huile d\'olive' => '2 c. à soupe'],
                'allergens' => ['Poissons'],
            ],
            [
                'author' => 'nathan@recipeshare.fr',
                'title' => 'Bowl quinoa avocat',
                'category' => 'Plats principaux',
                'description' => 'Un bol complet et coloré, plein d\'énergie.',
                'steps' => 'Cuire le quinoa 12 minutes. Répartir dans des bols avec l\'avocat en tranches, les tomates, le concombre et les pois chiches. Arroser d\'huile d\'olive et de jus de citron.',
                'ingredients' => ['Quinoa' => '200 g', 'Avocat' => '1', 'Tomate' => '2', 'Concombre' => '1/2', 'Pois chiches' => '200 g', 'Citron' => '1'],
                'allergens' => [],
            ],
            [
                'author' => 'nathan@recipeshare.fr',
                'title' => 'Smoothie banane fraise',
                'category' => 'Boissons',
                'description' => 'Une boisson fruitée et onctueuse pour bien commencer la journée.',
                'steps' => 'Mettre la banane, les fraises, le yaourt et le miel dans un blender. Mixer jusqu\'à obtenir un mélange lisse. Servir bien frais.',
                'ingredients' => ['Banane' => '1', 'Fraise' => '150 g', 'Yaourt' => '1', 'Miel' => '1 c. à café'],
                'allergens' => ['Lait'],
            ],
            [
                'author' => 'chloe@recipeshare.fr',
                'title' => 'Pancakes moelleux',
                'category' => 'Petit-déjeuner',
                'description' => 'Des pancakes épais et moelleux comme aux États-Unis.',
                'steps' => 'Mélanger la farine, le sucre et la levure. Ajouter les œufs, le lait et le beurre fondu. Cuire de petites louches de pâte dans une poêle chaude, 2 minutes de chaque côté. Servir avec du miel.',
                'ingredients' => ['Farine' => '200 g', 'Lait' => '25 cl', 'Œuf' => '2', 'Sucre' => '30 g', 'Levure chimique' => '1 sachet', 'Beurre' => '30 g'],
                'allergens' => ['Gluten', 'Œufs', 'Lait'],
            ],
            [
                'author' => 'chloe@recipeshare.fr',
                'title' => 'Pain perdu',
                'category' => 'Petit-déjeuner',
                'description' => 'La recette anti-gaspi pour ne pas jeter le pain rassis.',
                'steps' => 'Battre les œufs avec le lait, le sucre et la cannelle. Tremper les tranches de pain dans le mélange. Les faire dorer dans une poêle beurrée, 2 minutes de chaque côté.',
                'ingredients' => ['Pain' => '6 tranches', 'Œuf' => '2', 'Lait' => '20 cl', 'Sucre' => '30 g', 'Cannelle' => '1 pincée', 'Beurre' => '20 g'],
                'allergens' => ['Gluten', 'Œufs', 'Lait'],
            ],
            [
                'author' => 'chloe@recipeshare.fr',
                'title' => 'Granola maison',
                'category' => 'Petit-déjeuner',
                'description' => 'Des céréales croustillantes, bien meilleures que celles du commerce.',
                'steps' => 'Mélanger les flocons d\'avoine, les amandes concassées, le miel et l\'huile. Étaler sur une plaque et cuire 20 minutes à 160 °C en remuant à mi-cuisson. Laisser refroidir avant de conserver.',
                'ingredients' => ['Flocons d\'avoine' => '300 g', 'Amande' => '100 g', 'Miel' => '4 c. à soupe', 'Huile de tournesol' => '3 c. à soupe'],
                'allergens' => ['Gluten', 'Fruits à coque'],
            ],
            [
                'author' => 'thomas@recipeshare.fr',
                'title' => 'Burger maison',
                'category' => 'Plats principaux',
                'description' => 'Un vrai burger, bien meilleur que celui du fast-food.',
                'steps' => 'Former les steaks avec la viande hachée, saler et poivrer. Les cuire 3 minutes de chaque côté. Toaster les pains, ajouter la sauce, la salade, la tomate, le steak et le fromage.',
                'ingredients' => ['Pain à burger' => '4', 'Bœuf' => '500 g haché', 'Tomate' => '1', 'Salade' => '4 feuilles', 'Fromage râpé' => '4 tranches', 'Moutarde' => '2 c. à café'],
                'allergens' => ['Gluten', 'Lait', 'Moutarde', 'Graines de sésame'],
            ],
            [
                'author' => 'thomas@recipeshare.fr',
                'title' => 'Brochettes de poulet marinées',
                'category' => 'Plats principaux',
                'description' => 'Des brochettes tendres pour les beaux jours.',
                'steps' => 'Couper le poulet en cubes et le faire mariner 1 heure dans l\'huile, le citron, le paprika et l\'ail. Enfiler sur des piques en alternant avec le poivron et l\'oignon. Griller 12 minutes en retournant.',
                'ingredients' => ['Poulet' => '600 g', 'Poivron' => '2', 'Oignon' => '1', 'Citron' => '1', 'Paprika' => '1 c. à café', 'Ail' => '2 gousses', 'Huile d\'olive' => '3 c. à soupe'],
                'allergens' => [],
            ],
            [
                'author' => 'thomas@recipeshare.fr',
                'title' => 'Pommes de terre sautées',
                'category' => 'Accompagnements',
                'description' => 'L\'accompagnement parfait des grillades.',
                'steps' => 'Couper les pommes de terre en dés. Les faire dorer 25 minutes à la poêle dans l\'huile en remuant souvent. Ajouter l\'ail et le persil hachés en fin de cuisson.',
                'ingredients' => ['Pomme de terre' => '800 g', 'Huile d\'olive' => '3 c. à soupe', 'Ail' => '2 gousses', 'Persil' => '1 bouquet', 'Sel' => '1 pincée'],
                'allergens' => [],
            ],
            [
                'author' => 'ines@recipeshare.fr',
                'title' => 'Taboulé libanais',
                'category' => 'Entrées',
                'description' => 'Un taboulé frais avec beaucoup de persil, comme au Liban.',
                'steps' => 'Faire gonfler la semoule avec un peu d\'eau. Hacher finement le persil et la menthe, couper les tomates et l\'oignon en petits dés. Mélanger le tout avec le jus de citron et l\'huile d\'olive.',
                'ingredients' => ['Semoule' => '100 g', 'Persil' => '2 bouquets', 'Menthe' => '1 bouquet', 'Tomate' => '3', 'Oignon' => '1', 'Citron' => '2', 'Huile d\'olive' => '5 c. à soupe'],
                'allergens' => ['Gluten'],
            ],
            [
                'author' => 'ines@recipeshare.fr',
                'title' => 'Houmous',
                'category' => 'Entrées',
                'description' => 'La crème de pois chiches à tartiner, idéale à l\'apéritif.',
                'steps' => 'Mixer les pois chiches avec le tahini, le jus de citron, l\'ail et l\'huile d\'olive. Ajouter un peu d\'eau pour obtenir une texture lisse. Saupoudrer de paprika avant de servir.',
                'ingredients' => ['Pois chiches' => '400 g', 'Tahini' => '2 c. à soupe', 'Citron' => '1', 'Ail' => '1 gousse', 'Huile d\'olive' => '3 c. à soupe', 'Paprika' => '1 pincée'],
                'allergens' => ['Graines de sésame'],
            ],
            [
                'author' => 'ines@recipeshare.fr',
                'title' => 'Lasagnes à la bolognaise',
                'category' => 'Plats principaux',
                'description' => 'Des lasagnes généreuses, encore meilleures le lendemain.',
                'steps' => 'Préparer la sauce bolognaise avec la viande, l\'oignon et les tomates. Préparer une béchamel avec le beurre, la farine et le lait. Alterner pâtes, sauce et béchamel dans un plat, finir par du fromage râpé et cuire 40 minutes à 180 °C.',
                'ingredients' => ['Pâtes à lasagnes' => '12 feuilles', 'Bœuf' => '500 g haché', 'Tomate' => '800 g concassées', 'Oignon' => '1', 'Beurre' => '50 g', 'Farine' => '50 g', 'Lait' => '50 cl', 'Fromage râpé' => '100 g'],
                'allergens' => ['Gluten', 'Lait'],
            ],
            [
                'author' => 'julien@recipeshare.fr',
                'title' => 'Citronnade maison',
                'category' => 'Boissons',
                'description' => 'Une boisson rafraîchissante pour l\'été.',
                'steps' => 'Presser les citrons. Mélanger le jus avec le sucre jusqu\'à ce qu\'il fonde, puis ajouter l\'eau froide et quelques feuilles de menthe. Servir avec des glaçons.',
                'ingredients' => ['Citron' => '4', 'Sucre' => '100 g', 'Eau' => '1 l', 'Menthe' => 'quelques feuilles'],
                'allergens' => [],
            ],
            [
                'author' => 'julien@recipeshare.fr',
                'title' => 'Chocolat chaud onctueux',
                'category' => 'Boissons',
                'description' => 'Un vrai chocolat chaud épais pour l\'hiver.',
                'steps' => 'Faire chauffer le lait sans le faire bouillir. Ajouter le chocolat en morceaux et le sucre, et fouetter jusqu\'à ce qu\'il soit fondu. Ajouter une pincée de cannelle.',
                'ingredients' => ['Lait' => '50 cl', 'Chocolat' => '100 g', 'Sucre' => '1 c. à soupe', 'Cannelle' => '1 pincée'],
                'allergens' => ['Lait'],
            ],
            [
                'author' => 'julien@recipeshare.fr',
                'title' => 'Thé glacé maison',
                'category' => 'Boissons',
                'description' => 'Bien moins sucré que ceux du commerce.',
                'steps' => 'Faire infuser le thé 5 minutes dans l\'eau chaude. Ajouter le miel et le jus de citron, laisser refroidir puis placer au réfrigérateur 2 heures. Servir avec des glaçons.',
                'ingredients' => ['Thé' => '3 sachets', 'Eau' => '1 l', 'Miel' => '3 c. à soupe', 'Citron' => '1'],
                'allergens' => [],
            ],
            [
                'author' => 'test@example.com',
                'title' => 'Mousse au chocolat',
                'category' => 'Desserts',
                'description' => 'Une mousse aérienne avec seulement trois ingrédients.',
                'steps' => 'Faire fondre le chocolat. Séparer les blancs des jaunes, mélanger les jaunes au chocolat. Monter les blancs en neige avec une pincée de sel et les incorporer délicatement. Réserver 3 heures au frais.',
                'ingredients' => ['Chocolat' => '200 g', 'Œuf' => '6', 'Sel' => '1 pincée'],
                'allergens' => ['Œufs', 'Lait'],
            ],
        ];

        $comments = [
            'Testée ce week-end, toute la famille a adoré !',
            'Super recette, merci pour le partage.',
            'Facile à faire et vraiment délicieux.',
            'J\'ai ajouté un peu plus d\'épices, c\'était parfait.',
            'Mes enfants en redemandent !',
            'Très bonne recette, je la referai.',
            'Simple et efficace, exactement ce que je cherchais.',
            'Merci, c\'est devenu un classique à la maison.',
            'Un peu long à préparer mais ça vaut le coup.',
            'Délicieux, j\'ai réduit un peu le sucre.',
            'Parfait pour un repas entre amis.',
            'Je l\'ai faite pour un anniversaire, succès garanti !',
        ];

        foreach ($recipes as $data) {
            $recipe = Recipe::create([
                'user_id' => User::where('email', $data['author'])->first()->id,
                'category_id' => Category::where('name', $data['category'])->first()->id,
                'title' => $data['title'],
                'description' => $data['description'],
                'steps' => $data['steps'],
            ]);

            foreach ($data['ingredients'] as $name => $quantity) {
                $ingredient = Ingredient::where('name', $name)->first();
                if (! $ingredient) {
                    $ingredient = Ingredient::create(['name' => $name]);
                }

                RecipeIngredient::create([
                    'recipe_id' => $recipe->id,
                    'ingredient_id' => $ingredient->id,
                    'quantity' => $quantity,
                ]);
            }

            foreach ($data['allergens'] as $name) {
                AllergenRecipe::create([
                    'recipe_id' => $recipe->id,
                    'allergen_id' => Allergen::where('name', $name)->first()->id,
                ]);
            }
        }

        // Chaque membre commente, like et met en favori des recettes des autres membres (toujours les mêmes, pour une démo identique à chaque fois).
        $users = User::all();
        $allRecipes = Recipe::all();

        foreach ($users as $i => $user) {
            foreach ($allRecipes as $j => $recipe) {
                if ($recipe->user_id == $user->id) {
                    continue;
                }

                if (($i + $j) % 4 == 0) {
                    Comment::create([
                        'user_id' => $user->id,
                        'recipe_id' => $recipe->id,
                        'content' => $comments[($i + $j) % count($comments)],
                    ]);
                }

                if (($i + $j) % 3 != 0) {
                    $like = new Like;
                    $like->user_id = $user->id;
                    $like->recipe_id = $recipe->id;
                    $like->save();
                }

                if (($i + $j * 2) % 5 == 0) {
                    $favorite = new Favorite;
                    $favorite->user_id = $user->id;
                    $favorite->recipe_id = $recipe->id;
                    $favorite->save();
                }
            }
        }
    }
}
