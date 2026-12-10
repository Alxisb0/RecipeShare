<?php

// Gère les likes : un membre connecté peut liker une recette (une seule fois) ou retirer son like.

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Recipe;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function store(Recipe $recipe)
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        $like = Like::where('user_id', Auth::id())->where('recipe_id', $recipe->id)->first();

        if (! $like) {
            $like = new Like;
            $like->user_id = Auth::id();
            $like->recipe_id = $recipe->id;
            $like->save();
        }

        return back();
    }

    public function destroy(Recipe $recipe)
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        Like::where('user_id', Auth::id())->where('recipe_id', $recipe->id)->delete();

        return back();
    }
}
