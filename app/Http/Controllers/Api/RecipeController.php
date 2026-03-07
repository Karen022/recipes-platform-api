<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use App\Models\RecipeStep;
use App\Http\Resources\RecipeResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Recipe::query();

        // Buscar por titulo
        if ($request->filled('search')) {
            $query->where('title', 'like', value: '%' . $request->search . '%');
        }

        // Filtrar por categoria
        if ($request->filled('category')) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('categories.id', $request->category);
            });
        }

        // Ordenamiento
        if ($request->sort === 'latest') {
            $query->latest();
        }

        $recipes = $query
            ->with([
                'author',
                'images',
                'categories'
        ])->paginate(10);

        return RecipeResource::collection($recipes);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'serving' => 'required|integer',
            'prep_time' => 'required|integer',
            'cook_time' => 'required|integer',
            'difficulty' => 'required|string',

            'categories' => 'array',

            'ingredients' => 'required|array',
            'ingredients.*.ingredient_id' => 'required|exists:ingredients,id',
            'ingredients.*.unit_id' => 'required|existis:unit,id',
            'ingredients.*.quantity' => 'required|numeric',

            'steps' => 'required|array',
            'steps.*.step_number' => 'required|integer',
            'steps.*.instruction' => 'required|string',
        ]);

        DB::transaction(function () use ($validated) {
            $recipe = Recipe::create([
                'user_id' => auth()->id(),
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title']),
                'description' => $validated['description'] ?? null,
                'servings' => $validated['servings'],
                'prep_time' => $validated['prep_time'],
                'cook_time' => $validated['cook_time'],
                'difficulty' => $validated['difficulty']
            ]);

            if(isset($validated['categories'])) {
                $recipe->categories()->sync($validated['categories']);
            }

            foreach($validated['ingredients'] as $ingredient){
                RecipeIngredient::create([
                    'recipe_id' => $recipe->id,
                    'ingredient_id' => $ingredient['ingredient_id'],
                    'unit_id' => $ingredient['unit_id'],
                    'quantity' => $ingredient['quantity']
                ]);
            }

            foreach($validated['steps'] as $step) {
                RecipeStep::create([
                    'recipe_id' => $recipe->id,
                    'step_number' => $step['step_number'],
                    'step_instruction' => $step['instruction']
                ]);
            }
        });

        return response()->json([
            'message' => 'Recipe created successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $recipe = Recipe::where('slug', $slug)
            ->with([
                'author',
                'ingredients.ingredient',
                'ingredients.unit',
                'steps',
                'images',
                'categories',
                'comments'
        ])->firstOrFail();
        
        return new RecipeResource($recipe);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $recipe = Recipe::firstOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'serving' => 'required|integer',
            'prep_time' => 'required|integer',
            'cook_time' => 'required|integer',
            'difficulty' => 'required|string',
            'categories' => 'array',
        ]);

        DB::transaction(function() use ($recipe ,$validated){
            $recipe->update([
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title']),
                'description' => $validated['description'] ?? null,
                'servings' => $validated['servings'],
                'prep_time' => $validated['prep_time'],
                'cook_time' => $validated['cook_time'],
                'difficulty' => $validated['difficulty']
            ]);

            if(isset($validated['categories'])) {
                $recipe->categories()->sync($validated['categories']);
            }
        });

        return response()->json([
            'message' => 'Recipe update successfully'
        ]);


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $recipe = Recipe::firstOrFail($id);

        $recipe->delete();

        return response()->json([
            'message' => 'Recipe deleted successfully'
        ]);
    }
}
