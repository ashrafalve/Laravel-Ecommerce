<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Show the checkout page.
     */
    public function index(): View
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);

            if ($product) {
                // Check if product is available and has sufficient stock
                if ($product->status !== 'active' || $product->stock < $item['quantity']) {
                    return redirect()->route('cart.index')->with('error',
                        'Some items in your cart are no longer available or have insufficient stock.'
                    );
                }

                $itemTotal = $product->price * $item['quantity'];
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'item_total' => $itemTotal,
                ];
                $total += $itemTotal;
            }
        }

        return view('checkout.index', compact('cartItems', 'total'));
    }

    /**
     * Process the order placement.
     */
    public function store(StoreOrderRequest $request)
    {

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        DB::beginTransaction();

        try {
            // Calculate total amount
            $totalAmount = 0;
            $orderItems = [];

            foreach ($cart as $productId => $item) {
                $product = Product::findOrFail($productId);

                // Check if product is available and has sufficient stock
                if ($product->status !== 'active' || $product->stock < $item['quantity']) {
                    DB::rollback();
                    return redirect()->route('cart.index')->with('error',
                        'Some items in your cart are no longer available or have insufficient stock.'
                    );
                }

                $itemTotal = $product->price * $item['quantity'];
                $totalAmount += $itemTotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'total' => $itemTotal,
                ];
            }

            // Create the order
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'subtotal' => $totalAmount,
                'tax_amount' => 0, // Assuming no tax for simplicity
                'shipping_amount' => 0, // Assuming free shipping for simplicity
                'discount_amount' => 0, // Assuming no discount for simplicity
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => 'cod', // Cash on Delivery
                'shipping_address' => [
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'city' => $request->city,
                    'state' => $request->state,
                    'zip' => $request->zip,
                    'country' => $request->country,
                ],
                'billing_address' => [
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'city' => $request->city,
                    'state' => $request->state,
                    'zip' => $request->zip,
                    'country' => $request->country,
                ],
            ]);

            // Create order items and reduce stock
            foreach ($orderItems as $itemData) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $itemData['product_id'],
                    'quantity' => $itemData['quantity'],
                    'price' => $itemData['price'],
                    'total' => $itemData['total'],
                ]);

                // Reduce product stock
                $product = Product::find($itemData['product_id']);
                if ($product) {
                    $product->decrement('stock', $itemData['quantity']);
                }
            }

            // Clear the cart
            session()->forget('cart');

            DB::commit();

            return redirect()->route('checkout.success', $order->id)
                ->with('success', 'Order placed successfully! Your order number is ' . $order->order_number);

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Order creation failed: ' . $e->getMessage());
            return redirect()->route('cart.index')->with('error', 'There was an error processing your order. Please try again.');
        }
    }

    /**
     * Show the order success page.
     */
    public function success($orderId)
    {
        $order = Order::with(['items.product', 'user'])->findOrFail($orderId);

        // Verify that the order belongs to the authenticated user
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('checkout.success', compact('order'));
    }
}
