@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="bg-white">
    <div class="max-w-2xl mx-auto px-4 py-16 sm:px-6 sm:py-24 lg:max-w-7xl lg:px-8">
        <h1 class="text-3xl font-extrabold tracking-tight text-gray-900">Checkout</h1>

        <form method="POST" action="{{ route('checkout.store') }}" class="lg:grid lg:grid-cols-12 lg:gap-x-12 xl:gap-x-16">
            @csrf
            <section aria-labelledby="contact-info-heading" class="mt-10 lg:col-span-7">
                <h2 id="contact-info-heading" class="text-lg font-medium text-gray-900">Contact information</h2>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-4">
                    <div class="sm:col-span-2">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <div class="mt-1">
                            <input type="email" id="email" name="email" required
                                   class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                        <div class="mt-1">
                            <input type="tel" id="phone" name="phone" required
                                   class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>
                </div>

                <div class="mt-10 border-t border-gray-200 pt-10">
                    <h2 class="text-lg font-medium text-gray-900">Shipping address</h2>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-4">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-700">First name</label>
                            <div class="mt-1">
                                <input type="text" id="first_name" name="first_name" required
                                       class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                        </div>

                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-700">Last name</label>
                            <div class="mt-1">
                                <input type="text" id="last_name" name="last_name" required
                                       class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                            <div class="mt-1">
                                <input type="text" id="address" name="address" required
                                       class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                        </div>

                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700">City</label>
                            <div class="mt-1">
                                <input type="text" id="city" name="city" required
                                       class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                        </div>

                        <div>
                            <label for="state" class="block text-sm font-medium text-gray-700">State / Province</label>
                            <div class="mt-1">
                                <input type="text" id="state" name="state" required
                                       class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                        </div>

                        <div>
                            <label for="zip" class="block text-sm font-medium text-gray-700">ZIP / Postal code</label>
                            <div class="mt-1">
                                <input type="text" id="zip" name="zip" required
                                       class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="country" class="block text-sm font-medium text-gray-700">Country</label>
                            <div class="mt-1">
                                <select id="country" name="country" required
                                        class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">Select a country</option>
                                    <option value="US">United States</option>
                                    <option value="CA">Canada</option>
                                    <option value="UK">United Kingdom</option>
                                    <option value="AU">Australia</option>
                                    <option value="DE">Germany</option>
                                    <option value="FR">France</option>
                                    <option value="JP">Japan</option>
                                    <option value="IN">India</option>
                                    <option value="BR">Brazil</option>
                                    <option value="MX">Mexico</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-10 border-t border-gray-200 pt-10">
                    <h2 class="text-lg font-medium text-gray-900">Billing address</h2>
                    <p class="mt-1 text-sm text-gray-500">Same as shipping address</p>
                    <div class="mt-6 flex items-center">
                        <input id="same-as-shipping" name="same_as_shipping" type="checkbox" checked
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="same-as-shipping" class="ml-2 block text-sm text-gray-900">Same as shipping address</label>
                    </div>
                </div>
            </section>

            <!-- Order summary -->
            <section aria-labelledby="summary-heading" class="mt-16 lg:col-span-5 lg:mt-0">
                <h2 id="summary-heading" class="text-lg font-medium text-gray-900">Order summary</h2>

                <ul role="list" class="divide-y divide-gray-200 border-b border-t border-gray-200">
                    @foreach($cartItems as $item)
                        <li class="flex py-6 space-x-6">
                            @if($item['product']->image)
                                @if(str_starts_with($item['product']->image, 'http'))
                                    <img src="{{ $item['product']->image }}"
                                         alt="{{ $item['product']->name }}"
                                         class="h-24 w-24 flex-shrink-0 rounded-md object-center object-cover">
                                @else
                                    <img src="{{ asset('storage/' . $item['product']->image) }}"
                                         alt="{{ $item['product']->name }}"
                                         class="h-24 w-24 flex-shrink-0 rounded-md object-center object-cover">
                                @endif
                            @else
                                <div class="h-24 w-24 flex-shrink-0 rounded-md bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-400 text-sm">No Image</span>
                                </div>
                            @endif
                            <div class="flex flex-1 flex-col">
                                <div>
                                    <div class="flex justify-between" >
                                        <h3 class="text-sm font-medium text-gray-900">
                                            <a href="{{ route('products.public.show', $item['product']) }}">{{ $item['product']->name }}</a>
                                        </h3>
                                        <p class="text-sm font-medium text-gray-900">${{ number_format($item['item_total'], 2) }}</p>
                                    </div>
                                    <p class="mt-1 text-sm text-gray-500">{{ $item['product']->category->name ?? '' }}</p>
                                </div>
                                <div class="flex flex-1 items-end justify-between text-sm">
                                    <p class="text-gray-500">Qty {{ $item['quantity'] }}</p>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <dl class="space-y-6 border-t border-gray-200 pt-6 text-sm font-medium text-gray-900">
                    <div class="flex justify-between">
                        <dt>Subtotal</dt>
                        <dd>${{ number_format($total, 2) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Taxes</dt>
                        <dd>$0.00</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Shipping estimate</dt>
                        <dd>$0.00</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Total</dt>
                        <dd class="text-lg font-bold text-indigo-600">${{ number_format($total, 2) }}</dd>
                    </div>
                </dl>

                <div class="mt-10">
                    <button type="submit" class="w-full bg-indigo-600 border border-transparent rounded-md shadow-sm py-3 px-4 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Confirm order
                    </button>
                </div>

                <div class="mt-6 text-center text-sm text-gray-500">
                    <p>
                        or
                        <a href="{{ route('cart.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                            Return to cart
                            <span aria-hidden="true"> &rarr;</span>
                        </a>
                    </p>
                </div>
            </section>
        </form>
    </div>
</div>
@endsection