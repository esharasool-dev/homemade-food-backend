<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // ! Seed project data in correct order
        $this->call([
            CategorySeeder::class,
            DishSeeder::class,
            DealSeeder::class,
            DeliverySlotSeeder::class,
            ReviewSeeder::class,
            FaqSeeder::class,
        ]);
    }
}
