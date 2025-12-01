<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\MenuItem;

class RestaurantSeeder extends Seeder
{
    public function run(): void
    {
        // Create Categories
        $appetizers = Category::create([
            'name' => 'Appetizers',
            'description' => 'Start your meal with our delicious starters'
        ]);

        $mainCourse = Category::create([
            'name' => 'Main Course',
            'description' => 'Hearty and satisfying main dishes'
        ]);

        $desserts = Category::create([
            'name' => 'Desserts',
            'description' => 'Sweet treats to end your meal'
        ]);

        $beverages = Category::create([
            'name' => 'Beverages',
            'description' => 'Refreshing drinks and hot beverages'
        ]);

        $salads = Category::create([
            'name' => 'Salads',
            'description' => 'Fresh and healthy salad options'
        ]);

        // Create Sample Menu Items
        MenuItem::create([
            'name' => 'Caesar Salad',
            'description' => 'Crisp romaine lettuce with parmesan cheese and croutons',
            'price' => 250.00,
            'is_available' => true,
            'image_url' => 'https://images.unsplash.com/photo-1546793665-c74683f339c1',
            'category_id' => $salads->id
        ]);

        MenuItem::create([
            'name' => 'Chicken Wings',
            'description' => 'Spicy buffalo wings served with ranch dressing',
            'price' => 350.00,
            'is_available' => true,
            'image_url' => 'https://images.unsplash.com/photo-1608039755401-742074f0548d',
            'category_id' => $appetizers->id
        ]);

        MenuItem::create([
            'name' => 'Grilled Salmon',
            'description' => 'Fresh Atlantic salmon with lemon butter sauce',
            'price' => 650.00,
            'is_available' => true,
            'image_url' => 'https://images.unsplash.com/photo-1467003909585-2f8a72700288',
            'category_id' => $mainCourse->id
        ]);

        MenuItem::create([
            'name' => 'Beef Steak',
            'description' => 'Premium ribeye steak cooked to perfection',
            'price' => 850.00,
            'is_available' => true,
            'image_url' => 'https://images.unsplash.com/photo-1600891964092-4316c288032e',
            'category_id' => $mainCourse->id
        ]);

        MenuItem::create([
            'name' => 'Chocolate Lava Cake',
            'description' => 'Warm chocolate cake with molten center',
            'price' => 280.00,
            'is_available' => true,
            'image_url' => 'https://images.unsplash.com/photo-1624353365286-3f8d62daad51',
            'category_id' => $desserts->id
        ]);

        MenuItem::create([
            'name' => 'Mango Smoothie',
            'description' => 'Fresh mango blended with yogurt and honey',
            'price' => 180.00,
            'is_available' => true,
            'image_url' => 'https://images.unsplash.com/photo-1505252585461-04db1eb84625',
            'category_id' => $beverages->id
        ]);

        MenuItem::create([
            'name' => 'Mushroom Soup',
            'description' => 'Creamy mushroom soup with herbs',
            'price' => 220.00,
            'is_available' => false,
            'category_id' => $appetizers->id
        ]);
    }
}