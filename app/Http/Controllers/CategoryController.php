<?php

// Gère les catégories de recettes (création et suppression réservées aux administrateurs).

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        Gate::authorize('admin');

        $request->validate([
            'name' => 'required|max:255|unique:categories',
        ]);

        Category::create(['name' => request('name')]);

        return redirect('/admin');
    }

    public function destroy(Category $category)
    {
        Gate::authorize('admin');

        $category->delete();

        return redirect('/admin');
    }
}
