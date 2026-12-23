<?php

// Modèle de la table pivot allergen_recipe : relie une recette à un allergène qu'elle contient.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllergenRecipe extends Model
{
    protected $table = 'allergen_recipe';

    protected $fillable = ['allergen_id', 'recipe_id'];
}
