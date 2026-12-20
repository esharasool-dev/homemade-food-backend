<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DealItem extends Model
{
    // ! Fields that can be inserted or updated
    protected $fillable = [
        'deal_id',
        'dish_id',
        'quantity'
    ];

    // ! Deal item belongs to a deal
    public function deal()
    {
        return $this->belongsTo(Deal::class);
    }

    // ! Deal item belongs to a dish
    public function dish()
    {
        return $this->belongsTo(Dish::class);
    }
}
