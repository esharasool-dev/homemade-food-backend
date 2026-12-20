<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DeliverySlot;

class DeliverySlotSeeder extends Seeder
{
    // ! Insert delivery slots mock data
    public function run(): void
    {
        $slots = [
            [
                'id' => 1,
                'label' => 'Lunch',
                'start_time' => '13:00',
                'end_time' => '15:00',
                'cutoff_time' => '11:00',
                'is_active' => true,
            ],
            [
                'id' => 2,
                'label' => 'Evening Snacks',
                'start_time' => '16:00',
                'end_time' => '18:00',
                'cutoff_time' => '14:00',
                'is_active' => true,
            ],
            [
                'id' => 3,
                'label' => 'Dinner',
                'start_time' => '19:00',
                'end_time' => '21:00',
                'cutoff_time' => '17:00',
                'is_active' => true,
            ],
        ];

        foreach ($slots as $slot) {
            DeliverySlot::updateOrCreate(
                ['id' => $slot['id']],
                $slot
            );
        }
    }
}
