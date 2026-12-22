<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Category;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    // Afficher toutes les recettes
    public function index()
    {
        $recipes = Recipe::all();

        return view('recipes.index', compact('recipes'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        $categories = Category::all();

        return view('recipes.create', compact('categories'));
    }

    // Enregistrer une nouvelle recette
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'steps' => 'required',
            'category_id' => 'required'
        ]);

        Recipe::create([
            'user_id' => 1,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'steps' => $request->steps,
        ]);

        return redirect('/recipes');
    }

    // Afficher une recette
    public function show($id)
    {
        $recipe = Recipe::findOrFail($id);

        return view('recipes.show', compact('recipe'));
    }

    // Afficher le formulaire de modification
    public function edit($id)
    {
        $recipe = Recipe::findOrFail($id);
        $categories = Category::all();

        return view('recipes.edit', compact('recipe', 'categories'));
    }

    // Enregistrer les modifications
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'steps' => 'required',
            'category_id' => 'required'
        ]);

        $recipe = Recipe::findOrFail($id);

        $recipe->update([
            'title' => $request->title,
            'description' => $request->description,
            'steps' => $request->steps,
            'category_id' => $request->category_id,
        ]);

        return redirect('/recipes/' . $id);
    }

    // Supprimer une recette
    public function destroy($id)
    {
        $recipe = Recipe::findOrFail($id);

        $recipe->delete();

        return redirect('/recipes');
    }
}
