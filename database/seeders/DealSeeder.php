<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Deal;
use App\Models\DealItem;

class DealSeeder extends Seeder
{
    // ! Insert deals and promo codes
    public function run(): void
    {
        // ! Family Biryani Combo
        $familyCombo = Deal::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Family Biryani Combo',
                'deal_type' => 'combo',
                'combo_price' => 1100,
                'start_date' => '2026-01-01',
                'end_date' => '2027-12-31',
                'is_active' => true
            ]
        );

        // ! Family Combo Items
        DealItem::updateOrCreate(
            ['deal_id' => $familyCombo->id, 'dish_id' => 1],
            ['quantity' => 2]
        );

        DealItem::updateOrCreate(
            ['deal_id' => $familyCombo->id, 'dish_id' => 20],
            ['quantity' => 2]
        );

        // ! Karahi Feast Combo
        $karahiCombo = Deal::updateOrCreate(
            ['id' => 2],
            [
                'name' => 'Karahi Feast Combo',
                'deal_type' => 'combo',
                'combo_price' => 2100,
                'start_date' => '2026-01-01',
                'end_date' => '2027-12-31',
                'is_active' => true
            ]
        );

        // ! Karahi Combo Items
        DealItem::updateOrCreate(
            ['deal_id' => $karahiCombo->id, 'dish_id' => 6],
            ['quantity' => 1]
        );

        DealItem::updateOrCreate(
            ['deal_id' => $karahiCombo->id, 'dish_id' => 21],
            ['quantity' => 2]
        );

        DealItem::updateOrCreate(
            ['deal_id' => $karahiCombo->id, 'dish_id' => 12],
            ['quantity' => 1]
        );

        // ! SAVE10 Promo Code
        Deal::updateOrCreate(
            ['id' => 3],
            [
                'name' => 'SAVE10',
                'deal_type' => 'promo',
                'promo_code' => 'SAVE10',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'min_order_amount' => 1000,
                'start_date' => '2026-01-01',
                'end_date' => '2027-12-31',
                'is_active' => true
            ]
        );

        // ! WELCOME200 Promo Code
        Deal::updateOrCreate(
            ['id' => 4],
            [
                'name' => 'WELCOME200',
                'deal_type' => 'promo',
                'promo_code' => 'WELCOME200',
                'discount_type' => 'fixed',
                'discount_value' => 200,
                'min_order_amount' => 800,
                'start_date' => '2026-01-01',
                'end_date' => '2027-12-31',
                'is_active' => true
            ]
        );
    }
}
