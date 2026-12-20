<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    // ! Fields that can be inserted or updated
    protected $fillable = [
        'question',
        'answer'
    ];
}