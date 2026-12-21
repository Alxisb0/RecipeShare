<?php

namespace App\Providers;

use App\Models\Comment;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Un membre ne peut modifier que son propre profil.
        Gate::define('update-user', function (User $user, User $profile) {
            return $user->id === $profile->id;
        });

        // Seuls les administrateurs accèdent à l'espace d'administration.
        Gate::define('admin', function (User $user) {
            return $user->is_admin == 1;
        });

        // Seul l'auteur peut modifier sa recette.
        Gate::define('update-recipe', function (User $user, Recipe $recipe) {
            return $user->id === $recipe->user_id;
        });

        // L'auteur ou un administrateur peut supprimer une recette.
        Gate::define('delete-recipe', function (User $user, Recipe $recipe) {
            return $user->id === $recipe->user_id || $user->is_admin == 1;
        });

        // L'auteur ou un administrateur peut supprimer un commentaire.
        Gate::define('delete-comment', function (User $user, Comment $comment) {
            return $user->id === $comment->user_id || $user->is_admin == 1;
        });
    }
}
