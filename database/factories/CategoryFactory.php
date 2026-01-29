<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'description' => fake()->paragraph(3),
            'image' => 'https://picsum.photos/seed/' . fake()->randomNumber(6) . '/800/600.jpg',
            'status' => 'active',
            'sort_order' => fake()->numberBetween(0, 100),
            'is_featured' => fake()->boolean(20), // 20% chance of being featured
        ];
    }
}
