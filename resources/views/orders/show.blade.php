@extends('layouts.app')

@section('title', 'Order #' . $order->order_number)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h1 class="text-lg leading-6 font-medium text-gray-900">Order #{{ $order->order_number }}</h1>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">Order details and status</p>
        </div>
        <div class="px-4 py-5 sm:p-0">
            <dl class="sm:divide-y sm:divide-gray-200">
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Order status</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium
                            @if($order->status === 'delivered') bg-green-100 text-green-800
                            @elseif($order->status === 'shipped') bg-blue-100 text-blue-800
                            @elseif($order->status === 'processing') bg-yellow-100 text-yellow-800
                            @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </dd>
                </div>
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Payment status</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium
                            @if($order->payment_status === 'paid') bg-green-100 text-green-800
                            @elseif($order->payment_status === 'failed') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800
                            @endif">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </dd>
                </div>
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Date placed</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        {{ $order->created_at->format('F d, Y \a\t g:i A') }}
                    </dd>
                </div>
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Total amount</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        ${{ number_format($order->total_amount, 2) }}
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Order items -->
    <div class="mt-8 bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h2 class="text-lg leading-6 font-medium text-gray-900">Order items</h2>
        </div>
        <div class="px-4 py-5 sm:p-0">
            <ul class="divide-y divide-gray-200">
                @foreach($order->items as $item)
                    <li class="py-6 px-4 sm:px-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-24 h-24 border border-gray-200 rounded-md overflow-hidden">
                                @if($item->product->image)
                                    @if(str_starts_with($item->product->image, 'http'))
                                        <img src="{{ $item->product->image }}"
                                             alt="{{ $item->product->name }}"
                                             class="w-full h-full object-center object-cover">
                                    @else
                                        <img src="{{ asset('storage/' . $item->product->image) }}"
                                             alt="{{ $item->product->name }}"
                                             class="w-full h-full object-center object-cover">
                                    @endif
                                @else
                                    <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                        <span class="text-gray-400 text-xs">No Image</span>
                                    </div>
                                @endif
                            </div>

                            <div class="ml-4 flex-1 flex flex-col">
                                <div>
                                    <div class="flex justify-between text-base font-medium text-gray-900">
                                        <h3>{{ $item->product->name }}</h3>
                                        <p class="ml-4">${{ number_format($item->price * $item->quantity, 2) }}</p>
                                    </div>
                                    <p class="mt-1 text-sm text-gray-500">{{ $item->product->category->name ?? '' }}</p>
                                </div>
                                <div class="flex-1 flex items-end justify-between text-sm">
                                    <div class="text-gray-500">
                                        <p class="mt-1">SKU: {{ $item->product->sku }}</p>
                                        <p class="mt-1">Qty {{ $item->quantity }} @ ${{ number_format($item->price, 2) }} each</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Order summary -->
    <div class="mt-8 bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h2 class="text-lg leading-6 font-medium text-gray-900">Order summary</h2>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <h3 class="text-sm font-medium text-gray-900">Shipping Address</h3>
                    <div class="mt-2 text-sm text-gray-500">
                        <p>{{ $order->shipping_address['first_name'] ?? '' }} {{ $order->shipping_address['last_name'] ?? '' }}</p>
                        <p>{{ $order->shipping_address['address'] }}</p>
                        <p>{{ $order->shipping_address['city'] }}, {{ $order->shipping_address['state'] }} {{ $order->shipping_address['zip'] }}</p>
                        <p>{{ $order->shipping_address['country'] }}</p>
                        <p>Phone: {{ $order->shipping_address['phone'] ?? '' }}</p>
                    </div>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-900">Billing Address</h3>
                    <div class="mt-2 text-sm text-gray-500">
                        <p>{{ $order->billing_address['first_name'] ?? '' }} {{ $order->billing_address['last_name'] ?? '' }}</p>
                        <p>{{ $order->billing_address['address'] }}</p>
                        <p>{{ $order->billing_address['city'] }}, {{ $order->billing_address['state'] }} {{ $order->billing_address['zip'] }}</p>
                        <p>{{ $order->billing_address['country'] }}</p>
                        <p>Phone: {{ $order->billing_address['phone'] ?? '' }}</p>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <h3 class="text-sm font-medium text-gray-900">Order totals</h3>
                <div class="mt-4 space-y-3">
                    <div class="flex justify-between text-sm">
                        <dt class="text-gray-600">Subtotal</dt>
                        <dd class="text-gray-900">${{ number_format($order->total_amount - $order->tax_amount - $order->shipping_amount, 2) }}</dd>
                    </div>
                    <div class="flex justify-between text-sm">
                        <dt class="text-gray-600">Shipping</dt>
                        <dd class="text-gray-900">${{ number_format($order->shipping_amount, 2) }}</dd>
                    </div>
                    <div class="flex justify-between text-sm">
                        <dt class="text-gray-600">Tax</dt>
                        <dd class="text-gray-900">${{ number_format($order->tax_amount, 2) }}</dd>
                    </div>
                    <div class="flex justify-between text-lg font-bold border-t border-gray-200 pt-4">
                        <dt class="text-gray-900">Total</dt>
                        <dd class="text-gray-900">${{ number_format($order->total_amount, 2) }}</dd>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection