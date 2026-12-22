<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/recipes', [RecipeController::class, 'index']);

Route::get('/recipes/create', [RecipeController::class, 'create']);
Route::post('/recipes', [RecipeController::class, 'store']);

Route::get('/recipes/{id}', [RecipeController::class, 'show']);
Route::get('/recipes/{id}/edit', [RecipeController::class, 'edit']);
Route::patch('/recipes/{id}', [RecipeController::class, 'update']);
Route::delete('/recipes/{id}', [RecipeController::class, 'destroy']);

Route::post('/recipes/{id}/comments', [RecipeController::class, 'comment']);
