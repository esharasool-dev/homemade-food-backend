<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use Illuminate\Http\Request;

class DishController extends Controller
{
    // ! Get all dishes with filters
    public function index(Request $request)
    {
        // ! Validate filter inputs
        $validated = $request->validate([
            'category_id' => 'sometimes|integer|exists:categories,id',
            'search' => 'sometimes|string|max:255',
            'min_price' => 'sometimes|numeric|min:0',
            'max_price' => 'sometimes|numeric|min:0|gte:min_price',
            'is_vegetarian' => 'sometimes|boolean',
            'is_featured' => 'sometimes|boolean',
        ]);

        $query = Dish::query();

        // ! Filter by category
        if (isset($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        // ! Search by dish name
        if (isset($validated['search'])) {
            $query->where(
                'name',
                'LIKE',
                '%' . $validated['search'] . '%'
            );
        }

        // ! Filter by minimum price
        if (isset($validated['min_price'])) {
            $query->where('price', '>=', $validated['min_price']);
        }

        // ! Filter by maximum price
        if (isset($validated['max_price'])) {
            $query->where('price', '<=', $validated['max_price']);
        }

        // ! Filter vegetarian dishes
        if (isset($validated['is_vegetarian'])) {
            $query->where(
                'is_vegetarian',
                $validated['is_vegetarian']
            );
        }

        // ! Filter featured dishes
        if (isset($validated['is_featured'])) {
            $query->where(
                'is_featured',
                $validated['is_featured']
            );
        }

        // ! Get filtered dishes
        $dishes = $query->select(
            'id',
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
        )->orderBy('id')->get();

        // ! Convert image paths into full URLs
        $dishes->transform(function ($dish) {
            $dish->image = asset($dish->image);

            return $dish;
        });

        return response()->json([
            'data' => $dishes
        ]);
    }

    // ! Get single dish details
    public function show($id)
    {
        $dish = Dish::findOrFail($id);

        // ! Convert image path into full URL
        $dish->image = asset($dish->image);

        return response()->json([
            'data' => $dish
        ]);
    }
}
