<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecipeImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'recipe_id',
        'path',
        'is_main'
    ];

    public function recipeImages(){
        return $this->belongsTo(RecipeImage::class);
    }
}
