<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ingredient;

class IngredientSeeder extends Seeder
{
    public function run()
    {
        $ingredients = [
            ['name' => 'Flour', 'unit' => 'kg', 'stock_quantity' => 50, 'reorder_level' => 10, 'cost_per_unit' => 2.50],
            ['name' => 'Eggs', 'unit' => 'pcs', 'stock_quantity' => 100, 'reorder_level' => 20, 'cost_per_unit' => 0.30],
            ['name' => 'Milk', 'unit' => 'l', 'stock_quantity' => 20, 'reorder_level' => 5, 'cost_per_unit' => 1.20],
            ['name' => 'Butter', 'unit' => 'kg', 'stock_quantity' => 10, 'reorder_level' => 2, 'cost_per_unit' => 5.50],
            ['name' => 'Sugar', 'unit' => 'kg', 'stock_quantity' => 25, 'reorder_level' => 5, 'cost_per_unit' => 1.80],
            ['name' => 'Salt', 'unit' => 'kg', 'stock_quantity' => 5, 'reorder_level' => 1, 'cost_per_unit' => 1.00],
            ['name' => 'Chicken Breast', 'unit' => 'kg', 'stock_quantity' => 30, 'reorder_level' => 5, 'cost_per_unit' => 8.00],
            ['name' => 'Beef', 'unit' => 'kg', 'stock_quantity' => 20, 'reorder_level' => 5, 'cost_per_unit' => 12.00],
            ['name' => 'Salmon', 'unit' => 'kg', 'stock_quantity' => 15, 'reorder_level' => 3, 'cost_per_unit' => 15.00],
            ['name' => 'Lettuce', 'unit' => 'pcs', 'stock_quantity' => 30, 'reorder_level' => 10, 'cost_per_unit' => 1.50],
            ['name' => 'Tomatoes', 'unit' => 'kg', 'stock_quantity' => 15, 'reorder_level' => 3, 'cost_per_unit' => 3.00],
            ['name' => 'Onions', 'unit' => 'kg', 'stock_quantity' => 20, 'reorder_level' => 5, 'cost_per_unit' => 2.00],
            ['name' => 'Garlic', 'unit' => 'kg', 'stock_quantity' => 5, 'reorder_level' => 1, 'cost_per_unit' => 6.00],
            ['name' => 'Olive Oil', 'unit' => 'l', 'stock_quantity' => 10, 'reorder_level' => 2, 'cost_per_unit' => 8.00],
            ['name' => 'Pasta', 'unit' => 'kg', 'stock_quantity' => 20, 'reorder_level' => 5, 'cost_per_unit' => 3.00],
            ['name' => 'Rice', 'unit' => 'kg', 'stock_quantity' => 25, 'reorder_level' => 5, 'cost_per_unit' => 2.50],
            ['name' => 'Potatoes', 'unit' => 'kg', 'stock_quantity' => 30, 'reorder_level' => 10, 'cost_per_unit' => 1.50],
            ['name' => 'Cheese', 'unit' => 'kg', 'stock_quantity' => 10, 'reorder_level' => 2, 'cost_per_unit' => 10.00],
            ['name' => 'Bread', 'unit' => 'pcs', 'stock_quantity' => 20, 'reorder_level' => 5, 'cost_per_unit' => 2.00],
            ['name' => 'Coffee Beans', 'unit' => 'kg', 'stock_quantity' => 5, 'reorder_level' => 1, 'cost_per_unit' => 20.00],
            ['name' => 'Cabbage', 'unit' => 'pcs', 'stock_quantity' => 20, 'reorder_level' => 5, 'cost_per_unit' => 2.00],
            ['name' => 'Carrots', 'unit' => 'kg', 'stock_quantity' => 15, 'reorder_level' => 3, 'cost_per_unit' => 2.50],
            ['name' => 'Rice Paper', 'unit' => 'pcs', 'stock_quantity' => 100, 'reorder_level' => 20, 'cost_per_unit' => 0.10],
            ['name' => 'Lemon', 'unit' => 'pcs', 'stock_quantity' => 50, 'reorder_level' => 10, 'cost_per_unit' => 0.50],
            ['name' => 'Water', 'unit' => 'l', 'stock_quantity' => 100, 'reorder_level' => 20, 'cost_per_unit' => 0.01],
        ];
        
        foreach ($ingredients as $ingredient) {
            Ingredient::create($ingredient);
        }
    }
}