@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center">
        <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">Order history</h1>
        <p class="mt-4 text-lg text-gray-500">Check the status of recent orders, manage returns, and download receipts.</p>
    </div>

    @if($orders->count() > 0)
        <div class="mt-12">
            <h2 class="sr-only">Recent orders</h2>
            <div class="space-y-12">
                @foreach($orders as $order)
                    <div class="border-b border-t border-gray-200 bg-white shadow-sm sm:rounded-lg sm:border">
                        <h3 class="-my-3 flow-root">
                            <button class="py-3 w-full flex items-center justify-between bg-gray-50 px-4 sm:px-6 text-left">
                                <span class="text-sm font-medium text-gray-900">Order #{{ $order->order_number }}</span>
                                <span class="ml-6 flex items-center">
                                    <span class="text-sm font-medium text-gray-900">{{ $order->created_at->format('M d, Y') }}</span>
                                    <svg class="ml-2 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            </button>
                        </h3>
                        <div class="pt-6 pb-16 px-4 sm:px-6">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start">
                                <div class="flex-auto">
                                    <div class="flow-root">
                                        <ul role="list" class="-my-6 divide-y divide-gray-200">
                                            @foreach($order->items as $item)
                                                <li class="py-6 flex">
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
                                                                <p class="ml-4">${{ number_format($item->price, 2) }}</p>
                                                            </div>
                                                            <p class="mt-1 text-sm text-gray-500">{{ $item->product->category->name ?? '' }}</p>
                                                        </div>
                                                        <div class="flex-1 flex items-end justify-between text-sm">
                                                            <p class="text-gray-500">Qty {{ $item->quantity }}</p>
                                                        </div>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    <div class="mt-6 space-y-3">
                                        <div class="flex text-sm justify-between">
                                            <dt class="text-gray-600">Subtotal</dt>
                                            <dd class="text-gray-900">${{ number_format($order->total_amount - $order->tax_amount - $order->shipping_amount, 2) }}</dd>
                                        </div>
                                        <div class="flex text-sm justify-between">
                                            <dt class="text-gray-600">Shipping</dt>
                                            <dd class="text-gray-900">${{ number_format($order->shipping_amount, 2) }}</dd>
                                        </div>
                                        <div class="flex text-sm justify-between">
                                            <dt class="text-gray-600">Tax</dt>
                                            <dd class="text-gray-900">${{ number_format($order->tax_amount, 2) }}</dd>
                                        </div>
                                        <div class="flex text-sm justify-between">
                                            <dt class="text-gray-600">Total</dt>
                                            <dd class="text-gray-900 font-medium">${{ number_format($order->total_amount, 2) }}</dd>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-6 sm:mt-0 sm:ml-6 sm:flex-shrink-0 sm:flex sm:flex-col">
                                    <div class="flex items-center justify-between sm:block">
                                        <dt class="text-sm font-medium text-gray-900">Status</dt>
                                        <dd class="mt-1 sm:mt-0 flex items-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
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
                                    <div class="flex items-center justify-between sm:block mt-2">
                                        <dt class="text-sm font-medium text-gray-900">Payment</dt>
                                        <dd class="mt-1 sm:mt-0 flex items-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                @if($order->payment_status === 'paid') bg-green-100 text-green-800
                                                @elseif($order->payment_status === 'failed') bg-red-100 text-red-800
                                                @else bg-yellow-100 text-yellow-800
                                                @endif">
                                                {{ ucfirst($order->payment_status) }}
                                            </span>
                                        </dd>
                                    </div>
                                    <a href="{{ route('orders.show', $order) }}" class="mt-6 w-full inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-8 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50 sm:w-auto">
                                        View Order
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-10 flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6">
            <div class="flex flex-1 justify-between sm:hidden">
                @if($orders->previousPageUrl())
                    <a href="{{ $orders->previousPageUrl() }}" class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Previous</a>
                @endif
                @if($orders->nextPageUrl())
                    <a href="{{ $orders->nextPageUrl() }}" class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Next</a>
                @endif
            </div>
            <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-700">
                        Showing <span class="font-medium">{{ $orders->firstItem() ?? 0 }}</span> to <span class="font-medium">{{ $orders->lastItem() ?? 0 }}</span> of <span class="font-medium">{{ $orders->total() }}</span> results
                    </p>
                </div>
                <div>
                    <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                        @if($orders->previousPageUrl())
                            <a href="{{ $orders->previousPageUrl() }}" class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                                <span class="sr-only">Previous</span>
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        @endif

                        @foreach(range(1, $orders->lastPage()) as $page)
                            @if($page == $orders->currentPage())
                                <span class="relative z-10 inline-flex items-center bg-indigo-600 px-4 py-2 text-sm font-semibold text-white focus:z-20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">{{ $page }}</span>
                            @else
                                <a href="{{ $orders->url($page) }}" class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($orders->nextPageUrl())
                            <a href="{{ $orders->nextPageUrl() }}" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                                <span class="sr-only">Next</span>
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        @endif
                    </nav>
                </div>
            </div>
        </div>
    @else
        <div class="mt-12 bg-white rounded-lg shadow-md p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            <h3 class="mt-4 text-lg font-medium text-gray-900">No orders yet</h3>
            <p class="mt-2 text-gray-500">You haven't placed any orders yet.</p>
            <div class="mt-6">
                <a href="{{ route('products.public') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Start Shopping
                </a>
            </div>
        </div>
    @endif
</div>
@endsection