<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'servings',
        'prep_time',
        'cook_time',
        'difficulty',
        'is_featured',
        'publiseh_at'
    ];

    public function author() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ingredients(){
        return $this->hasMany(RecipeIngredient::class);
    }

    public function steps(){
        return $this->hasMany(RecipeStep::class);
    }

    public function images(){
        return $this->hasMany(RecipeImage::class);
    }

    public function categories(){
        return $this->belongsToMany(Category::class);
    }

    public function comments(){
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function favorites(){
        return $this->morphMany(Favorite::class, 'favoritable');
    }
}

