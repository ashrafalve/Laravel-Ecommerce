<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'slug' => fake()->unique()->slug(3),
            'description' => fake()->paragraphs(3, true),
            'price' => fake()->randomFloat(2, 9.99, 999.99),
            'compare_price' => fake()->optional(0.3)->randomFloat(2, 19.99, 1299.99),
            'sku' => 'SKU-' . fake()->unique()->numerify('######'),
            'stock' => fake()->numberBetween(0, 100),
            'track_stock' => true,
            'status' => fake()->randomElement(['active', 'draft']), // 80% active, 20% draft
            'is_featured' => fake()->boolean(10), // 10% chance of being featured
            'category_id' => \App\Models\Category::factory(),
            'attributes' => [
                'color' => fake()->colorName(),
                'size' => fake()->randomElement(['XS', 'S', 'M', 'L', 'XL', 'XXL']),
                'material' => fake()->randomElement(['Cotton', 'Polyester', 'Wool', 'Silk', 'Denim']),
            ],
            'category_id' => \App\Models\Category::factory(),
        ];
    }
}
