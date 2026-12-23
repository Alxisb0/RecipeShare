<?php

// Gère les commentaires : un membre connecté commente une recette ; l'auteur ou un admin peut le supprimer.

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(Request $request, Recipe $recipe)
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        $request->validate([
            'content' => 'required|max:1000',
        ]);

        Comment::create([
            'user_id' => Auth::id(),
            'recipe_id' => $recipe->id,
            'content' => request('content'),
        ]);

        return redirect('/recipes/' . $recipe->id);
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete-comment', $comment);

        $comment->delete();

        return back();
    }
}
