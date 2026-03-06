<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecipeIngredient extends Model
{
    use HasFactory;

    protected $fillable =[
        'recipe_id',
        'ingredient_id',
        'units_id',
        'quantity',
        'notes'
    ];

    public function recipes(){
        return $this->belongsTo(Recipe::class);
    }

    public function ingredients(){
        return $this->belongsTo(Ingredient::class);
    }

    public function units(){
        return $this->belongsTo(Unit::class);
    }
}

