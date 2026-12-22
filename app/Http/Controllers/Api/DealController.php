<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Deal;
use Illuminate\Http\Request;

class DealController extends Controller
{
    // ! Get all active combo deals
    public function index()
    {
        $deals = Deal::with([
            'items.dish:id,name,price,image'
        ])
        ->where('deal_type', 'combo')
        ->where('is_active', true)
        ->whereDate('start_date', '<=', now())
        ->whereDate('end_date', '>=', now())
        ->select(
            'id',
            'name',
            'description',
            'deal_type',
            'combo_price',
            'start_date',
            'end_date',
            'is_active'
        )
        ->orderBy('id')
        ->get();

        // ! Convert nested dish image paths into absolute URLs
        $deals->each(function ($deal) {
            $deal->items->each(function ($item) {
                if ($item->dish && $item->dish->image) {
                    $item->dish->image = asset($item->dish->image);
                }
            });
        });

        return response()->json([
            'data' => $deals
        ]);
    }

    // ! Validate promo code
    public function validatePromo(Request $request)
    {
        // ! Validate input
        $validated = $request->validate([
            'promo_code' => 'required|string',
            'order_amount' => 'required|numeric|min:0'
        ]);

        // ! Find promo code
        $promo = Deal::where('promo_code', $validated['promo_code'])
            ->where('deal_type', 'promo')
            ->where('is_active', true)
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->first();

        // ! Check promo availability
        if (!$promo) {
            return response()->json([
                'message' => 'Invalid or expired promo code.'
            ], 422);
        }

        // ! Check minimum order amount
        if ($validated['order_amount'] < $promo->min_order_amount) {
            return response()->json([
                'message' => 'Minimum order amount is Rs. ' . $promo->min_order_amount
            ], 422);
        }

        // ! Calculate discount
        if ($promo->discount_type === 'percentage') {
            $discount = ($validated['order_amount'] * $promo->discount_value) / 100;
        } else {
            $discount = $promo->discount_value;
        }

        // ! Return promo details
        return response()->json([
            'message' => 'Promo code applied successfully',
            'data' => [
                'promo_code' => $promo->promo_code,
                'min_order_amount' => $promo->min_order_amount,
                'discount_type' => $promo->discount_type,
                'discount_value' => $promo->discount_value,
                'discount_amount' => $discount,
                'order_amount' => $validated['order_amount'],
                'final_amount' => $validated['order_amount'] - $discount
            ]
        ]);
    }
}
