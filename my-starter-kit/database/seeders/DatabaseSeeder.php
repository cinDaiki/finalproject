<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
<<<<<<< HEAD
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
=======
>>>>>>> 77a52493f24dd05eac8256c40165f452f15a6f3f

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
<<<<<<< HEAD
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        // Create Regular User
        User::create([
            'name' => 'John Doe',
            'email' => 'user@example.com',
            'password' => bcrypt('password123'),
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        // Create Sample Categories
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices and gadgets',
                'slug' => 'electronics',
                'is_active' => true,
            ],
            [
                'name' => 'Clothing',
                'description' => 'Fashion and apparel items',
                'slug' => 'clothing',
                'is_active' => true,
            ],
            [
                'name' => 'Books',
                'description' => 'Educational and entertainment books',
                'slug' => 'books',
                'is_active' => true,
            ],
            [
                'name' => 'Home & Garden',
                'description' => 'Home improvement and garden supplies',
                'slug' => 'home-garden',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        // Create Sample Products
        $products = [
            [
                'name' => 'iPhone 14 Pro',
                'description' => 'Latest iPhone with advanced camera system',
                'price' => 999.99,
                'stock' => 50,
                'category_id' => 1, // Electronics
                'slug' => 'iphone-14-pro',
                'is_active' => true,
            ],
            [
                'name' => 'MacBook Air M2',
                'description' => 'Powerful laptop with M2 chip',
                'price' => 1199.99,
                'stock' => 25,
                'category_id' => 1, // Electronics
                'slug' => 'macbook-air-m2',
                'is_active' => true,
            ],
            [
                'name' => 'Men\'s T-Shirt',
                'description' => 'Comfortable cotton t-shirt',
                'price' => 19.99,
                'stock' => 100,
                'category_id' => 2, // Clothing
                'slug' => 'mens-t-shirt',
                'is_active' => true,
            ],
            [
                'name' => 'Women\'s Jeans',
                'description' => 'Stylish and comfortable jeans',
                'price' => 49.99,
                'stock' => 75,
                'category_id' => 2, // Clothing
                'slug' => 'womens-jeans',
                'is_active' => true,
            ],
            [
                'name' => 'Laravel: Up & Running',
                'description' => 'Comprehensive guide to Laravel development',
                'price' => 39.99,
                'stock' => 30,
                'category_id' => 3, // Books
                'slug' => 'laravel-up-running',
                'is_active' => true,
            ],
            [
                'name' => 'PHP: The Right Way',
                'description' => 'Modern PHP development practices',
                'price' => 29.99,
                'stock' => 40,
                'category_id' => 3, // Books
                'slug' => 'php-the-right-way',
                'is_active' => true,
            ],
            [
                'name' => 'Garden Hose 50ft',
                'description' => 'Durable garden hose for outdoor use',
                'price' => 34.99,
                'stock' => 20,
                'category_id' => 4, // Home & Garden
                'slug' => 'garden-hose-50ft',
                'is_active' => true,
            ],
            [
                'name' => 'LED String Lights',
                'description' => 'Decorative LED lights for home and garden',
                'price' => 24.99,
                'stock' => 60,
                'category_id' => 4, // Home & Garden
                'slug' => 'led-string-lights',
                'is_active' => true,
            ],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }

        // Create additional random users
        User::factory(10)->create();
=======
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
>>>>>>> 77a52493f24dd05eac8256c40165f452f15a6f3f
    }
}
