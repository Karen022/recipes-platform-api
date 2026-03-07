<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecipeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'title' => $this->title,

            'slug' => $this->slug,

            'description' => $this->description,

            'servings' => $this->servings,

            'prep_time' => $this->prep_time,

            'cook_time' => $this->cook_time,

            'difficulty' => $this->difficulty,

            'author' => [
                'id' => $this->author?->id,
                'name' => $this->author?->name,
            ],

            'categories' => $this->categories->manp(function($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug
                ];
            }),

            'ingredients' => $this->ingredients->map(function($item) {
                return [
                    'quantity' => $item->quantity,
                    'ingredient' => $item->ingredient->name,
                    'unit' => $item->unit->abbreviation
                ];
            }),

            'steps' => $this->steps->map(function($step){
                return [
                    'step_number' => $step->step_number,
                    'instruction' => $step->instruction
                ];
            }),
            
            'images' => $this->images->map(function($image){
                return [
                    'url' => $image->path,
                    'is_main' => $image->is_main
                ];
            }),

        ];
    }
}
