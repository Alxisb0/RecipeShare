<?php

// Espace d'administration : catégories, et recherche dans les recettes, commentaires et membres (20 résultats maximum).

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AdminController extends Controller
{
    public function index()
    {
        Gate::authorize('admin');

        return view('admin.index', [
            'categories' => Category::all(),
            'recipes' => Recipe::where('title', 'like', '%' . request('recipe_search') . '%')
                ->orderBy('created_at', 'desc')->take(20)->get(),
            'comments' => Comment::where('content', 'like', '%' . request('comment_search') . '%')
                ->orderBy('created_at', 'desc')->take(20)->get(),
            'users' => User::where('name', 'like', '%' . request('user_search') . '%')
                ->orderBy('name')->take(20)->get(),
        ]);
    }
}
