<?php

namespace Database\Factories;

use App\Models\Recipe;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RecipeFactory extends Factory
{
    protected $model = Recipe::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::inRandomOrder()->value('id'),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'steps' => fake()->paragraphs(3, true),
            'image' => null,
        ];
    }
}
