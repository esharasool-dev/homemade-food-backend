<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;

class ReviewController extends Controller
{
    // ! Get all reviews
    public function index()
    {
        $reviews = Review::with('dish:id,name')
            ->select(
                'id',
                'dish_id',
                'customer_name',
                'rating',
                'comment',
                'created_at'
            )
            ->orderBy('id')
            ->get();

        return response()->json([
            'data' => $reviews
        ]);
    }
}