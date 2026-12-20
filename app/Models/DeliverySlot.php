<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliverySlot extends Model
{
    // ! Fields that can be inserted or updated
    protected $fillable = [
        'label',
        'start_time',
        'end_time',
        'cutoff_time',
        'is_active'
    ];
}
