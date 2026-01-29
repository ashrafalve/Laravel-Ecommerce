<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderItemSeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::all();
        $products = Product::all();

        foreach ($orders as $order) {
            $itemsInOrder = fake()->numberBetween(1, 5);
            $orderProducts = $products->random($itemsInOrder);

            foreach ($orderProducts as $product) {
                $quantity = fake()->numberBetween(1, 3);
                $price = $product->price;

                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'total' => $price * $quantity,
                ]);
            }
        }
    }
}