@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-extrabold tracking-tight text-gray-900">Shopping Cart</h1>

    @if(count($cartItems) > 0)
        <form method="POST" action="{{ route('cart.update') }}">
            @csrf
            @method('PUT')
            <div class="mt-12 lg:grid lg:grid-cols-12 lg:gap-x-12 xl:gap-x-16">
                <section aria-labelledby="cart-heading" class="lg:col-span-7">
                    <h2 id="cart-heading" class="sr-only">Items in your shopping cart</h2>

                    <ul class="divide-y divide-gray-200 border-b border-t border-gray-200">
                        @foreach($cartItems as $item)
                            <li class="py-6 sm:py-10">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        @if($item['product']->image)
                                            @if(str_starts_with($item['product']->image, 'http'))
                                                <img src="{{ $item['product']->image }}"
                                                     alt="{{ $item['product']->name }}"
                                                     class="h-24 w-24 rounded-md object-center object-cover sm:h-32 sm:w-32">
                                            @else
                                                <img src="{{ asset('storage/' . $item['product']->image) }}"
                                                     alt="{{ $item['product']->name }}"
                                                     class="h-24 w-24 rounded-md object-center object-cover sm:h-32 sm:w-32">
                                            @endif
                                        @else
                                            <div class="h-24 w-24 rounded-md bg-gray-200 flex items-center justify-center sm:h-32 sm:w-32">
                                                <span class="text-gray-400 text-sm">No Image</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="ml-4 flex-1 flex flex-col sm:ml-6">
                                        <div>
                                            <div class="flex justify-between">
                                                <h4 class="text-sm sm:text-base">
                                                    <a href="{{ route('products.public.show', $item['product']) }}" class="font-medium text-gray-700 hover:text-gray-800">
                                                        {{ $item['product']->name }}
                                                    </a>
                                                </h4>
                                                <p class="ml-4 text-sm sm:text-base font-medium text-gray-900">
                                                    ${{ number_format($item['item_total'], 2) }}
                                                </p>
                                            </div>

                                            @if($item['product']->category)
                                                <p class="mt-1 text-sm text-gray-500">{{ $item['product']->category->name }}</p>
                                            @endif
                                        </div>

                                        <div class="mt-4 flex-1 flex items-end justify-between text-sm">
                                            <div class="flex items-center">
                                                <input type="hidden" name="items[{{ $item['product']->id }}][id]" value="{{ $item['product']->id }}">
                                                <label for="quantity_{{ $item['product']->id }}" class="mr-2 text-gray-700">Qty</label>
                                                <select id="quantity_{{ $item['product']->id }}" name="items[{{ $item['product']->id }}][quantity]" class="max-w-full rounded-md border border-gray-300 py-1 px-3 text-base leading-5 font-medium text-gray-700 text-left focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                    @for($i = 1; $i <= min($item['product']->stock, 10); $i++)
                                                        <option value="{{ $i }}" {{ $i == $item['quantity'] ? 'selected' : '' }}>{{ $i }}</option>
                                                    @endfor
                                                </select>
                                                <button type="submit" class="ml-2 bg-indigo-600 border border-transparent rounded-md py-1 px-3 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                    Update
                                                </button>
                                            </div>

                                            <div class="flex">
                                                <form method="POST" action="{{ route('cart.remove') }}" class="inline"
                                                      onsubmit="return confirm('Are you sure you want to remove this item from your cart?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                                    <button type="submit" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                                                        Remove
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>

                <!-- Order summary -->
                <section aria-labelledby="summary-heading" class="mt-10 lg:mt-0 lg:col-span-5">
                    <div class="bg-gray-50 rounded-lg px-4 py-6 sm:p-6 lg:p-8">
                        <h2 id="summary-heading" class="text-lg font-medium text-gray-900">Order summary</h2>

                        <dl class="mt-6 space-y-4">
                            <div class="flex items-center justify-between">
                                <dt class="text-sm text-gray-600">Subtotal</dt>
                                <dd class="text-sm font-medium text-gray-900">${{ number_format($total, 2) }}</dd>
                            </div>
                            <div class="flex items-center justify-between border-t border-gray-200 pt-4">
                                <dt class="text-base font-medium text-gray-900">Order total</dt>
                                <dd class="text-base font-medium text-gray-900">${{ number_format($total, 2) }}</dd>
                            </div>
                        </dl>

                        <div class="mt-6">
                            <a href="{{ route('checkout.index') }}" class="w-full bg-indigo-600 border border-transparent rounded-md shadow-sm py-3 px-4 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Checkout
                            </a>
                        </div>

                        <div class="mt-6 flex justify-center text-sm text-center text-gray-500">
                            <p>
                                or
                                <a href="{{ route('products.public') }}" class="text-indigo-600 font-medium hover:text-indigo-500">
                                    Continue Shopping
                                    <span aria-hidden="true"> &rarr;</span>
                                </a>
                            </p>
                        </div>

                        <div class="mt-6">
                            <form method="POST" action="{{ route('cart.clear') }}" class="inline"
                                  onsubmit="return confirm('Are you sure you want to clear your entire cart?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-gray-200 border border-transparent rounded-md py-3 px-4 text-base font-medium text-gray-700 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                                    Clear Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </section>
            </div>
        </form>
    @else
        <div class="mt-12 bg-white rounded-lg shadow-md p-12 text-center">
            <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <h3 class="mt-4 text-lg font-medium text-gray-900">Your cart is empty</h3>
            <p class="mt-2 text-gray-500">Add some products to your cart to get started.</p>
            <div class="mt-6">
                <a href="{{ route('products.public') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Browse Products
                </a>
            </div>
        </div>
    @endif
</div>
@endsection