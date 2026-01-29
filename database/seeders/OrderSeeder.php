<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        $paymentStatuses = ['pending', 'paid', 'failed', 'refunded'];

        // Skip order seeding if no users exist
        if (User::count() === 0) {
            return;
        }

        for ($i = 0; $i < 10; $i++) {
            $subtotal = fake()->randomFloat(2, 50, 500);
            $taxAmount = $subtotal * 0.08;
            $shippingAmount = fake()->randomFloat(2, 0, 25);
            $discountAmount = fake()->optional(0.3)->randomFloat(2, 0, 50);
            $totalAmount = $subtotal + $taxAmount + $shippingAmount - $discountAmount;

            Order::create([
                'user_id' => User::inRandomOrder()->first()->id,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'shipping_amount' => $shippingAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'status' => fake()->randomElement($statuses),
                'payment_status' => fake()->randomElement($paymentStatuses),
                'payment_method' => fake()->randomElement(['credit_card', 'paypal', 'cod']),
                'shipping_address' => [
                    'first_name' => fake()->firstName(),
                    'last_name' => fake()->lastName(),
                    'address' => fake()->streetAddress(),
                    'city' => fake()->city(),
                    'state' => fake()->state(),
                    'zip' => fake()->postcode(),
                    'country' => fake()->country(),
                    'phone' => fake()->phoneNumber(),
                ],
                'billing_address' => [
                    'first_name' => fake()->firstName(),
                    'last_name' => fake()->lastName(),
                    'address' => fake()->streetAddress(),
                    'city' => fake()->city(),
                    'state' => fake()->state(),
                    'zip' => fake()->postcode(),
                    'country' => fake()->country(),
                    'phone' => fake()->phoneNumber(),
                ],
                'notes' => fake()->optional(0.2)->sentence(),
                'shipped_at' => fake()->optional(0.6)->dateTimeBetween('-1 month', 'now'),
                'delivered_at' => fake()->optional(0.4)->dateTimeBetween('-1 month', 'now'),
            ]);
        }
    }
}