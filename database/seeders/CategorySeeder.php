<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // ! Category 1
        Category::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Biryani',
                'slug' => 'biryani',
                'image' => '/images/categories/biryani.jpg'
            ]
        );

        // ! Category 2
        Category::updateOrCreate(
            ['id' => 2],
            [
                'name' => 'Karahi',
                'slug' => 'karahi',
                'image' => '/images/categories/karahi.jpg'
            ]
        );

        // ! Category 3
        Category::updateOrCreate(
            ['id' => 3],
            [
                'name' => 'Desserts',
                'slug' => 'desserts',
                'image' => '/images/categories/desserts.jpg'
            ]
        );

        // ! Category 4
        Category::updateOrCreate(
            ['id' => 4],
            [
                'name' => 'Frozen Food',
                'slug' => 'frozen-food',
                'image' => '/images/categories/frozen-food.jpg'
            ]
        );

        // ! Category 5
        Category::updateOrCreate(
            ['id' => 5],
            [
                'name' => 'Drinks',
                'slug' => 'drinks',
                'image' => '/images/categories/drinks.jpg'
            ]
        );
    }
}