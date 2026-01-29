@extends('layouts.app')

@section('title', 'Order Success')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100">
            <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        
        <h1 class="mt-4 text-2xl font-bold text-gray-900">Thank You for Your Order!</h1>
        <p class="mt-2 text-gray-600">Your order has been placed successfully.</p>
        
        <div class="mt-8 bg-gray-50 rounded-lg p-6 text-left">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Details</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-sm text-gray-600">Order Number</p>
                    <p class="font-medium">#{{ $order->order_number }}</p>
                </div>
                
                <div>
                    <p class="text-sm text-gray-600">Date</p>
                    <p class="font-medium">{{ $order->created_at->format('M d, Y') }}</p>
                </div>
                
                <div>
                    <p class="text-sm text-gray-600">Status</p>
                    <p class="font-medium">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                </div>
                
                <div>
                    <p class="text-sm text-gray-600">Payment Method</p>
                    <p class="font-medium">Cash on Delivery</p>
                </div>
            </div>
            
            <h3 class="text-md font-semibold text-gray-900 mb-3">Order Items</h3>
            <div class="space-y-3 mb-6">
                @foreach($order->items as $item)
                    <div class="flex justify-between">
                        <div>
                            <p class="font-medium">{{ $item->product->name }}</p>
                            <p class="text-sm text-gray-600">Qty: {{ $item->quantity }}</p>
                        </div>
                        <p class="font-medium">${{ number_format($item->total, 2) }}</p>
                    </div>
                @endforeach
            </div>
            
            <div class="border-t border-gray-200 pt-4">
                <div class="flex justify-between text-lg font-bold">
                    <span>Total:</span>
                    <span>${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
        
        <div class="mt-8">
            <a href="{{ route('orders.index') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700">
                View My Orders
            </a>
            <a href="{{ route('products.public') }}" class="ml-4 inline-block bg-gray-200 text-gray-800 px-6 py-3 rounded-md hover:bg-gray-300">
                Continue Shopping
            </a>
        </div>
    </div>
</div>
@endsection