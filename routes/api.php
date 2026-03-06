<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RecipeController;
use App\Http\Controllers\Api\BlogPostController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\IngredientController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\SuscriberController;

Route::apiResource('recipes', RecipeController::class);
Route::apiResource('blog-posts', BlogPostController::class);
Route::apiResource('categories', CategoryController::class);
Route::apiResource('ingredients', IngredientController::class);
Route::apiResource('comments', CommentController::class);


Route::post('/favorites', [FavoriteController::class, 'store']);
Route::delete('/favorites', [FavoriteController::class, 'destroy']);

Route::post('/suscriber', [SuscriberController::class, 'store']);
