<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;
use App\Models\Category;
use App\Models\Ingredient;

class MenuItemSeeder extends Seeder
{
    public function run()
    {
        $appetizers = [
            ['name' => 'Spring Rolls', 'description' => 'Crispy vegetable spring rolls with sweet chili sauce', 'price' => 6.99, 'stock_quantity' => 20],
            ['name' => 'Garlic Bread', 'description' => 'Toasted bread with garlic butter and herbs', 'price' => 4.99, 'stock_quantity' => 30],
            ['name' => 'Caesar Salad', 'description' => 'Romaine lettuce, croutons, parmesan cheese, and Caesar dressing', 'price' => 8.99, 'stock_quantity' => 15],
        ];
        
        $mainCourses = [
            ['name' => 'Grilled Salmon', 'description' => 'Fresh Atlantic salmon grilled to perfection with lemon butter sauce', 'price' => 18.99, 'stock_quantity' => 10],
            ['name' => 'Chicken Parmesan', 'description' => 'Breaded chicken breast topped with marinara sauce and mozzarella cheese', 'price' => 16.99, 'stock_quantity' => 12],
            ['name' => 'Beef Steak', 'description' => 'Premium beef steak cooked to your preference with roasted vegetables', 'price' => 24.99, 'stock_quantity' => 8],
            ['name' => 'Vegetable Pasta', 'description' => 'Pasta with seasonal vegetables in a creamy sauce', 'price' => 14.99, 'stock_quantity' => 15],
        ];
        
        $desserts = [
            ['name' => 'Chocolate Cake', 'description' => 'Rich chocolate cake with chocolate ganache', 'price' => 6.99, 'stock_quantity' => 10],
            ['name' => 'Ice Cream Sundae', 'description' => 'Vanilla ice cream with chocolate sauce, nuts, and whipped cream', 'price' => 5.99, 'stock_quantity' => 20],
            ['name' => 'Fruit Tart', 'description' => 'Fresh seasonal fruits on a pastry cream base', 'price' => 7.99, 'stock_quantity' => 8],
        ];
        
        $beverages = [
            ['name' => 'Coffee', 'description' => 'Freshly brewed coffee', 'price' => 2.99, 'stock_quantity' => 50],
            ['name' => 'Tea', 'description' => 'Selection of premium teas', 'price' => 2.49, 'stock_quantity' => 40],
            ['name' => 'Fresh Juice', 'description' => 'Freshly squeezed orange or apple juice', 'price' => 3.99, 'stock_quantity' => 30],
            ['name' => 'Soft Drink', 'description' => 'Coca-Cola, Sprite, or other soft drinks', 'price' => 2.49, 'stock_quantity' => 60],
        ];
        
        $categories = Category::all();
        
        foreach ($appetizers as $item) {
            MenuItem::create(array_merge($item, ['category_id' => $categories->where('name', 'Appetizers')->first()->id]));
        }
        
        foreach ($mainCourses as $item) {
            MenuItem::create(array_merge($item, ['category_id' => $categories->where('name', 'Main Courses')->first()->id]));
        }
        
        foreach ($desserts as $item) {
            MenuItem::create(array_merge($item, ['category_id' => $categories->where('name', 'Desserts')->first()->id]));
        }
        
        foreach ($beverages as $item) {
            MenuItem::create(array_merge($item, ['category_id' => $categories->where('name', 'Beverages')->first()->id]));
        }

        // Attach ingredients to menu items (optional, can be done later via admin panel)
        // This section is commented out to avoid errors if ingredients don't exist
        /*
        $springRolls = MenuItem::where('name', 'Spring Rolls')->first();
        if ($springRolls) {
            $cabbage = Ingredient::where('name', 'Lettuce')->first();
            $carrots = Ingredient::where('name', 'Onions')->first();
            $ricePaper = Ingredient::where('name', 'Rice')->first();
            if ($cabbage && $carrots && $ricePaper) {
                $springRolls->ingredients()->attach([
                    $cabbage->id => ['quantity_needed' => 0.2],
                    $carrots->id => ['quantity_needed' => 0.1],
                    $ricePaper->id => ['quantity_needed' => 4],
                ]);
            }
        }

        $grilledSalmon = MenuItem::where('name', 'Grilled Salmon')->first();
        if ($grilledSalmon) {
            $salmon = Ingredient::where('name', 'Salmon')->first();
            $lemon = Ingredient::where('name', 'Onions')->first(); // No lemon, using onions as placeholder
            $butter = Ingredient::where('name', 'Butter')->first();
            $salt = Ingredient::where('name', 'Salt')->first();
            if ($salmon && $lemon && $butter && $salt) {
                $grilledSalmon->ingredients()->attach([
                    $salmon->id => ['quantity_needed' => 0.2],
                    $lemon->id => ['quantity_needed' => 0.05],
                    $butter->id => ['quantity_needed' => 0.02],
                    $salt->id => ['quantity_needed' => 0.001],
                ]);
            }
        }

        $coffee = MenuItem::where('name', 'Coffee')->first();
        if ($coffee) {
            $coffeeBeans = Ingredient::where('name', 'Coffee Beans')->first();
            $water = Ingredient::where('name', 'Milk')->first(); // No water, using milk
            if ($coffeeBeans && $water) {
                $coffee->ingredients()->attach([
                    $coffeeBeans->id => ['quantity_needed' => 0.02],
                    $water->id => ['quantity_needed' => 0.2],
                ]);
            }
        }
        */
    }
    
}