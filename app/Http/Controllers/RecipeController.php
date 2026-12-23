<?php

// Gère les recettes : accueil, liste avec recherche et filtres, détail, création, modification et suppression.

namespace App\Http\Controllers;

use App\Models\Allergen;
use App\Models\AllergenRecipe;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\Ingredient;
use App\Models\Like;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class RecipeController extends Controller
{
    public function home()
    {
        $recipes = Recipe::orderBy('created_at', 'desc')->take(6)->get();

        return view('home', ['recipes' => $recipes]);
    }

    // Liste des recettes : recherche par nom, filtre par catégorie, par ingrédient et sans un allergène.
    public function index()
    {
        $query = Recipe::where('title', 'like', '%' . request('search') . '%');

        if (request('category_id')) {
            $query = $query->where('category_id', request('category_id'));
        }

        $allRecipes = $query->orderBy('created_at', 'desc')->get();

        $ingredient = null;
        if (request('ingredient')) {
            $ingredient = Ingredient::where('name', request('ingredient'))->first();
        }

        $recipes = [];
        foreach ($allRecipes as $recipe) {
            if ($this->matchesFilters($recipe, $ingredient)) {
                $recipes[] = $recipe;
            }
        }

        return view('recipes.index', [
            'recipes' => $recipes,
            'categories' => Category::all(),
            'ingredients' => Ingredient::all(),
            'allergens' => Allergen::all(),
        ]);
    }

    public function show(Recipe $recipe)
    {
        $hasLiked = Like::where('user_id', Auth::id())->where('recipe_id', $recipe->id)->first();
        $hasFavorite = Favorite::where('user_id', Auth::id())->where('recipe_id', $recipe->id)->first();

        return view('recipes.show', [
            'recipe' => $recipe,
            'hasLiked' => $hasLiked,
            'hasFavorite' => $hasFavorite,
        ]);
    }

    public function create()
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        return view('recipes.create', [
            'categories' => Category::all(),
            'ingredients' => Ingredient::all(),
            'allergens' => Allergen::all(),
        ]);
    }

    public function store(Request $request)
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        $this->validateRecipe($request);

        $recipe = Recipe::create([
            'user_id' => Auth::id(),
            'category_id' => request('category_id'),
            'title' => request('title'),
            'description' => request('description'),
            'steps' => request('steps'),
            'image' => $this->uploadImage(null),
        ]);

        $this->saveIngredientsAndAllergens($recipe);

        return redirect('/recipes/' . $recipe->id);
    }

    public function edit(Recipe $recipe)
    {
        Gate::authorize('update-recipe', $recipe);

        $selectedAllergens = [];
        foreach ($recipe->allergens as $allergen) {
            $selectedAllergens[] = $allergen->id;
        }

        return view('recipes.edit', [
            'recipe' => $recipe,
            'categories' => Category::all(),
            'ingredients' => Ingredient::all(),
            'allergens' => Allergen::all(),
            'selectedAllergens' => $selectedAllergens,
        ]);
    }

    public function update(Request $request, Recipe $recipe)
    {
        Gate::authorize('update-recipe', $recipe);

        $this->validateRecipe($request);

        $recipe->title = request('title');
        $recipe->description = request('description');
        $recipe->steps = request('steps');
        $recipe->category_id = request('category_id');

        $newImage = $this->uploadImage($recipe);
        if ($newImage) {
            $recipe->image = $newImage;
        }

        $recipe->save();

        RecipeIngredient::where('recipe_id', $recipe->id)->delete();
        AllergenRecipe::where('recipe_id', $recipe->id)->delete();
        $this->saveIngredientsAndAllergens($recipe);

        return redirect('/recipes/' . $recipe->id);
    }

    public function destroy(Recipe $recipe)
    {
        Gate::authorize('delete-recipe', $recipe);

        $this->deleteImage($recipe->image);
        $recipe->delete();

        return redirect('/recipes');
    }

    private function validateRecipe(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required|max:2000',
            'steps' => 'required|max:10000',
            'category_id' => 'required|exists:categories,id',
            'ingredients.*' => 'nullable|max:100',
            'quantities.*' => 'nullable|max:50',
            'allergens.*' => 'exists:allergens,id',
            'image' => 'nullable|image|max:2048',
        ]);
    }

    // Enregistre les lignes d'ingrédients (en créant l'ingrédient s'il n'existe pas encore) et les allergènes cochés.
    private function saveIngredientsAndAllergens(Recipe $recipe)
    {
        $names = request('ingredients');
        $quantities = request('quantities');

        if ($names) {
            foreach ($names as $index => $name) {
                $name = trim($name);

                if ($name != '') {
                    $ingredient = Ingredient::where('name', $name)->first();

                    if (! $ingredient) {
                        $ingredient = Ingredient::create(['name' => $name]);
                    }

                    RecipeIngredient::create([
                        'recipe_id' => $recipe->id,
                        'ingredient_id' => $ingredient->id,
                        'quantity' => $quantities[$index],
                    ]);
                }
            }
        }

        if (request('allergens')) {
            foreach (request('allergens') as $allergenId) {
                AllergenRecipe::create([
                    'recipe_id' => $recipe->id,
                    'allergen_id' => $allergenId,
                ]);
            }
        }
    }

    // Déplace la photo envoyée dans public/photos et renvoie son nom (ou null si aucune photo).
    private function uploadImage($recipe)
    {
        if (! isset($_FILES['image']) || $_FILES['image']['error'] != 0) {
            return null;
        }

        if ($recipe) {
            $this->deleteImage($recipe->image);
        }

        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            return null;
        }

        $fileName = 'recipe_' . Auth::id() . '_' . time() . '.' . $extension;
        move_uploaded_file($_FILES['image']['tmp_name'], public_path('photos/' . $fileName));

        return $fileName;
    }

    private function deleteImage($fileName)
    {
        if ($fileName && file_exists(public_path('photos/' . $fileName))) {
            unlink(public_path('photos/' . $fileName));
        }
    }

    private function matchesFilters(Recipe $recipe, $ingredient)
    {
        if (request('ingredient')) {
            if (! $ingredient) {
                return false;
            }

            $found = false;
            foreach ($recipe->recipeIngredients as $line) {
                if ($line->ingredient_id == $ingredient->id) {
                    $found = true;
                }
            }
            if (! $found) {
                return false;
            }
        }

        if (request('allergen_id')) {
            foreach ($recipe->allergens as $allergen) {
                if ($allergen->id == request('allergen_id')) {
                    return false;
                }
            }
        }

        return true;
    }
}
