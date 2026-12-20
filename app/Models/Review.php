<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    // ! Fields that can be inserted or updated
    protected $fillable = [
        'dish_id',
        'customer_name',
        'rating',
        'comment',
        'created_at'
    ];

    // ! Disable automatic timestamps
    public $timestamps = false;

    // ! Review belongs to a dish
    public function dish()
    {
        return $this->belongsTo(Dish::class);
    }
}
