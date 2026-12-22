<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\RecipeIngredient;
use App\Models\Allergen;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class RecipeController extends Controller
{
    // Afficher toutes les recettes
 // Afficher les recettes avec recherche et filtres
public function index(Request $request)
{
    $query = Recipe::with('category', 'recipeIngredients.ingredient', 'allergens');

    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    if ($request->filled('ingredient_id')) {
        $query->whereHas('recipeIngredients', function ($q) use ($request) {
            $q->where('ingredient_id', $request->ingredient_id);
        });
    }

    if ($request->filled('allergen_id')) {
        $query->whereHas('allergens', function ($q) use ($request) {
            $q->where('allergens.id', $request->allergen_id);
        });
    }

    $recipes = $query->latest()->get();

    $categories = Category::all();
    $ingredients = Ingredient::all();
    $allergens = Allergen::all();

    return view('recipes.index', compact(
        'recipes',
        'categories',
        'ingredients',
        'allergens'
    ));
}

// Afficher les dernières recettes sur la page d'accueil
public function home()
{
    $recipes = Recipe::with('category')
        ->latest()
        ->take(6)
        ->get();

    return view('home', compact('recipes'));
}

    // Afficher le formulaire de création
    public function create()
    {
        $categories = Category::all();
        $ingredients = Ingredient::all();
        $allergens = Allergen::all();

        return view('recipes.create', compact('categories', 'ingredients', 'allergens'));
    }

    // Enregistrer une nouvelle recette
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'steps' => 'required',
            'category_id' => 'required|exists:categories,id',
            'ingredients' => 'nullable|array',
            'ingredients.*' => 'nullable|string|max:255',
            'quantities' => 'nullable|array',
            'quantities.*' => 'nullable|string|max:255',
            'allergens' => 'nullable|array',
            'allergens.*' => 'exists:allergens,id',
            'image' => 'nullable|image|max:2048',
        ]);

        $image = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('recipes', 'public');
        }

        $recipe = Recipe::create([
            'user_id' => 1,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'steps' => $request->steps,
            'image' => $image,
        ]);

        // Enregistrer les ingrédients et leurs quantités
        if ($request->ingredients) {
            foreach ($request->ingredients as $index => $ingredientName) {
                $ingredientName = trim($ingredientName);

                if ($ingredientName != '') {
                    $ingredient = Ingredient::firstOrCreate([
                        'name' => $ingredientName
                    ]);

                    RecipeIngredient::create([
                        'recipe_id' => $recipe->id,
                        'ingredient_id' => $ingredient->id,
                        'quantity' => $request->quantities[$index] ?? null,
                    ]);
                }
            }
        }

        // Enregistrer les allergènes sélectionnés
        $recipe->allergens()->sync($request->allergens ?? []);

        return redirect('/recipes');
    }

    // Afficher une recette
    public function show($id)
    {
        $recipe = Recipe::with([
            'category',
            'recipeIngredients.ingredient',
            'allergens',
            'comments.user'
        ])->findOrFail($id);

        return view('recipes.show', compact('recipe'));
    }

    // Afficher le formulaire de modification
    public function edit($id)
    {
        $recipe = Recipe::with('recipeIngredients.ingredient', 'allergens')
            ->findOrFail($id);

        $categories = Category::all();
        $ingredients = Ingredient::all();
        $allergens = Allergen::all();

        return view('recipes.edit', compact(
            'recipe',
            'categories',
            'ingredients',
            'allergens'
        ));
    }

    // Enregistrer les modifications
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'steps' => 'required',
            'category_id' => 'required|exists:categories,id',
            'ingredients' => 'nullable|array',
            'ingredients.*' => 'nullable|string|max:255',
            'quantities' => 'nullable|array',
            'quantities.*' => 'nullable|string|max:255',
            'allergens' => 'nullable|array',
            'allergens.*' => 'exists:allergens,id',
            'image' => 'nullable|image|max:2048',
        ]);

        $recipe = Recipe::findOrFail($id);

        $image = $recipe->image;

        if ($request->hasFile('image')) {
            if ($recipe->image) {
                Storage::disk('public')->delete($recipe->image);
            }

            $image = $request->file('image')->store('recipes', 'public');
        }

        $recipe->update([
            'title' => $request->title,
            'description' => $request->description,
            'steps' => $request->steps,
            'category_id' => $request->category_id,
            'image' => $image,
        ]);

        // Remplacer les anciens ingrédients par les nouveaux
        $recipe->recipeIngredients()->delete();

        if ($request->ingredients) {
            foreach ($request->ingredients as $index => $ingredientName) {
                $ingredientName = trim($ingredientName);

                if ($ingredientName != '') {
                    $ingredient = Ingredient::firstOrCreate([
                        'name' => $ingredientName
                    ]);

                    RecipeIngredient::create([
                        'recipe_id' => $recipe->id,
                        'ingredient_id' => $ingredient->id,
                        'quantity' => $request->quantities[$index] ?? null,
                    ]);
                }
            }
        }

        $recipe->allergens()->sync($request->allergens ?? []);

        return redirect('/recipes/' . $id);
    }

    // Enregistrer un commentaire
    public function comment(Request $request, $id)
    {
        $request->validate([
            'content' => 'required'
        ]);

        Comment::create([
            'user_id' => 1,
            'recipe_id' => $id,
            'content' => $request->content,
        ]);

        return redirect('/recipes/' . $id);
    }

    // Supprimer une recette
    public function destroy($id)
    {
        $recipe = Recipe::findOrFail($id);

        if ($recipe->image) {
            Storage::disk('public')->delete($recipe->image);
        }

        $recipe->delete();

        return redirect('/recipes');
    }
}
