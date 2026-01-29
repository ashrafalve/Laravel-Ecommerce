<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Latest electronic devices and gadgets',
                'status' => 'active',
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'name' => 'Clothing',
                'description' => 'Fashionable apparel for all occasions',
                'status' => 'active',
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'name' => 'Home & Garden',
                'description' => 'Everything for your home and garden needs',
                'status' => 'active',
                'sort_order' => 3,
                'is_featured' => false,
            ],
            [
                'name' => 'Sports & Outdoors',
                'description' => 'Gear for sports enthusiasts and outdoor adventurers',
                'status' => 'active',
                'sort_order' => 4,
                'is_featured' => false,
            ],
            [
                'name' => 'Books & Media',
                'description' => 'Books, music, movies and more',
                'status' => 'active',
                'sort_order' => 5,
                'is_featured' => false,
            ],
            [
                'name' => 'Toys & Games',
                'description' => 'Fun for all ages with toys and games',
                'status' => 'active',
                'sort_order' => 6,
                'is_featured' => false,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}