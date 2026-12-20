<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
    // ! Fields that can be inserted or updated
    protected $fillable = [
        'name',
        'description',
        'deal_type',
        'combo_price',
        'promo_code',
        'discount_type',
        'discount_value',
        'min_order_amount',
        'start_date',
        'end_date',
        'is_active'
    ];

    // ! Deal has multiple items
    public function items()
    {
        return $this->hasMany(DealItem::class);
    }
}
