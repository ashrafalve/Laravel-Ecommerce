<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all products and users
        $products = Product::all();
        $users = User::all();

        // If no products or users exist, create some
        if ($products->isEmpty()) {
            $products = Product::factory(5)->create();
        }

        if ($users->isEmpty()) {
            $users = User::factory(5)->create();
        }

        // Create sample reviews
        foreach ($products as $product) {
            // Create 2-5 reviews per product
            $numReviews = rand(2, 5);

            // Track users who have already reviewed this product to avoid duplicates
            $reviewedUsers = collect();

            for ($i = 0; $i < $numReviews; $i++) {
                // Get a random user who hasn't reviewed this product yet
                $availableUsers = $users->diff($reviewedUsers);

                if ($availableUsers->isEmpty()) {
                    break; // No more users available to review this product
                }

                $user = $availableUsers->random();
                $reviewedUsers->push($user);

                Review::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'rating' => rand(1, 5),
                    'review' => fake()->paragraph(rand(1, 3)),
                    'approved' => true,
                    'approved_at' => now(),
                ]);
            }
        }
    }
}
