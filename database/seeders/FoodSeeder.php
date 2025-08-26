<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Food;

class FoodSeeder extends Seeder
{
    public function run()
    {
        $foods = [
            [
                'name' => 'Margherita Pizza',
                'description' => 'Classic cheese pizza with tomato sauce and fresh basil',
                'price' => 299.00,
                'image' => null
            ],
            [
                'name' => 'Chicken Burger',
                'description' => 'Crispy chicken burger with lettuce, tomato, and mayo',
                'price' => 149.00,
                'image' => null
            ],
            [
                'name' => 'Vegetable Pasta',
                'description' => 'Pasta with mixed vegetables in creamy sauce',
                'price' => 199.00,
                'image' => null
            ],
            [
                'name' => 'French Fries',
                'description' => 'Crispy golden fries with seasoning',
                'price' => 79.00,
                'image' => null
            ],
            [
                'name' => 'Chocolate Shake',
                'description' => 'Rich chocolate milkshake with whipped cream',
                'price' => 129.00,
                'image' => null
            ]
        ];

        foreach ($foods as $food) {
            Food::create($food);
        }
    }
}
