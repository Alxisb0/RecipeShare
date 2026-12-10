<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Table pivot entre recettes et allergènes (relation plusieurs à plusieurs).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('allergen_recipe', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Allergen::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(\App\Models\Recipe::class)->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('allergen_recipe');
    }
};
