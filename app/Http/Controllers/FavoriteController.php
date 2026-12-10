<?php

// Gère les favoris : page « Mes favoris », ajout et retrait d'une recette des favoris.

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Recipe;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        return view('favorites.index', ['favorites' => Auth::user()->favorites]);
    }

    public function store(Recipe $recipe)
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        $favorite = Favorite::where('user_id', Auth::id())->where('recipe_id', $recipe->id)->first();

        if (! $favorite) {
            $favorite = new Favorite;
            $favorite->user_id = Auth::id();
            $favorite->recipe_id = $recipe->id;
            $favorite->save();
        }

        return back();
    }

    public function destroy(Recipe $recipe)
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        Favorite::where('user_id', Auth::id())->where('recipe_id', $recipe->id)->delete();

        return back();
    }
}
