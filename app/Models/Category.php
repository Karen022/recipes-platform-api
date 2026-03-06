<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable =[
        'name',
        'slug',
        'type',
        'is_active'
    ];

    public function recipes(){
        return $this->belongsToMany(Recipe::class);
    }

    public function blogPosts(){
        return $this->belongsToMany(BlogPost::class);
    }
}
