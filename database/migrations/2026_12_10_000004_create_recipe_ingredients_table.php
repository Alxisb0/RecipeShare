<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Ingrédients utilisés dans une recette, avec leur quantité.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipe_ingredients', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Recipe::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(\App\Models\Ingredient::class)->constrained()->cascadeOnDelete();
            $table->string('quantity')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipe_ingredients');
    }
};
