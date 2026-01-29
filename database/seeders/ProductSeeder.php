<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $electronics = Category::where('name', 'Electronics')->first();
        $clothing = Category::where('name', 'Clothing')->first();
        $home = Category::where('name', 'Home & Garden')->first();
        $sports = Category::where('name', 'Sports & Outdoors')->first();

        // Electronics products
        $electronicsProducts = [
            [
                'name' => 'Wireless Bluetooth Headphones',
                'description' => 'Premium noise-cancelling wireless headphones with 30-hour battery life and superior sound quality.',
                'price' => 199.99,
                'compare_price' => null,
                'stock' => 50,
                'status' => 'active',
                'track_stock' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Smartphone 128GB',
                'description' => 'Latest flagship smartphone with advanced camera system and lightning-fast processor.',
                'price' => 899.99,
                'compare_price' => null,
                'stock' => 25,
                'status' => 'active',
                'track_stock' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Laptop 15-inch',
                'description' => 'High-performance laptop perfect for work and gaming with brilliant display.',
                'price' => 1299.99,
                'compare_price' => null,
                'stock' => 15,
                'status' => 'active',
                'track_stock' => true,
                'is_featured' => true,
            ],
        ];

        foreach ($electronicsProducts as $product) {
            $electronics = Category::where('name', 'Electronics')->first();
            $product['category_id'] = $electronics->id;
            Product::create($product);
        }

        // Clothing products
        $clothingProducts = [
            [
                'name' => 'Classic Cotton T-Shirt',
                'description' => 'Comfortable 100% cotton t-shirt perfect for everyday wear.',
                'price' => 29.99,
                'compare_price' => null,
                'stock' => 100,
                'status' => 'active',
                'track_stock' => true,
                'is_featured' => false,
            ],
            [
                'name' => 'Denim Jeans',
                'description' => 'Classic fit denim jeans with modern styling and durable construction.',
                'price' => 79.99,
                'compare_price' => null,
                'stock' => 60,
                'status' => 'active',
                'track_stock' => true,
                'is_featured' => false,
            ],
            [
                'name' => 'Running Shoes',
                'description' => 'Lightweight and comfortable running shoes with advanced cushioning technology.',
                'price' => 129.99,
                'compare_price' => null,
                'stock' => 40,
                'status' => 'active',
                'track_stock' => true,
                'is_featured' => false,
            ],
        ];

        foreach ($clothingProducts as $product) {
            $clothing = Category::where('name', 'Clothing')->first();
            $product['category_id'] = $clothing->id;
            Product::create($product);
        }

        // Home & Garden products
        $homeProducts = [
            [
                'name' => 'Smart LED Light Bulbs',
                'description' => 'Energy-efficient smart bulbs that can be controlled via smartphone app.',
                'price' => 24.99,
                'compare_price' => null,
                'stock' => 200,
                'status' => 'active',
                'track_stock' => true,
                'is_featured' => false,
            ],
            [
                'name' => 'Indoor Plant Collection',
                'description' => 'Set of 3 low-maintenance indoor plants perfect for home decoration.',
                'price' => 49.99,
                'compare_price' => null,
                'stock' => 30,
                'status' => 'active',
                'track_stock' => true,
                'is_featured' => false,
            ],
        ];

        foreach ($homeProducts as $product) {
            $home = Category::where('name', 'Home & Garden')->first();
            $product['category_id'] = $home->id;
            Product::create($product);
        }

        // Sports & Outdoors products
        $sportsProducts = [
            [
                'name' => 'Yoga Mat Premium',
                'description' => 'Extra thick, non-slip yoga mat with carrying strap.',
                'price' => 34.99,
                'compare_price' => null,
                'stock' => 80,
                'status' => 'active',
                'track_stock' => true,
                'is_featured' => false,
            ],
            [
                'name' => 'Camping Tent 4-Person',
                'description' => 'Spacious and waterproof camping tent perfect for family adventures.',
                'price' => 189.99,
                'compare_price' => 249.99,
                'stock' => 20,
                'status' => 'active',
                'track_stock' => true,
                'is_featured' => true,
            ],
        ];

        foreach ($sportsProducts as $product) {
            $sports = Category::where('name', 'Sports & Outdoors')->first();
            $product['category_id'] = $sports->id;
            Product::create($product);
        }
    }
}