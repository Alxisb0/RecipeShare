<?php

// Espace d'administration : liste des catégories, recettes, commentaires et membres à gérer.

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
            'recipes' => Recipe::all(),
            'comments' => Comment::all(),
            'users' => User::all(),
        ]);
    }
}
