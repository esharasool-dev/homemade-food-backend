<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dish extends Model
{
    // ! Fields that can be inserted or updated
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'ingredients',
        'price',
        'image',
        'is_available',
        'is_featured',
        'is_vegetarian',
        'serves'
    ];

    // ! Dish belongs to a category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}