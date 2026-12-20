<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeliverySlot;

class DeliverySlotController extends Controller
{
    // ! Get all active delivery slots
    public function index()
    {
        $slots = DeliverySlot::where('is_active', true)
            ->select(
                'id',
                'label',
                'start_time',
                'end_time',
                'cutoff_time',
                'is_active'
            )
            ->orderBy('id')
            ->get();

        // ! Format time as HH:MM
        $slots = $slots->map(function ($slot) {
            $slot->start_time = substr($slot->start_time, 0, 5);
            $slot->end_time = substr($slot->end_time, 0, 5);
            $slot->cutoff_time = substr($slot->cutoff_time, 0, 5);

            return $slot;
        });

        return response()->json([
            'data' => $slots
        ]);
    }
}