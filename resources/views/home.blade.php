@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
    <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                Discover Amazing Products
            </h1>
            <p class="mt-6 max-w-lg mx-auto text-xl text-indigo-100">
                Shop the latest trends with unbeatable prices and premium quality.
            </p>
            <div class="mt-10">
                <a href="{{ route('products.public') }}" class="inline-block bg-white text-indigo-600 px-8 py-3 border border-transparent text-base font-medium rounded-md hover:bg-indigo-50">
                    Shop Now
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="py-8 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4 text-center">Find What You're Looking For</h2>
            <form method="GET" action="{{ route('products.public') }}" class="max-w-2xl mx-auto">
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-grow">
                        <label for="search" class="sr-only">Search products</label>
                        <input type="text" name="search" id="search" placeholder="Search for products..." value="{{ request('search') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 text-base">
                    </div>
                    <div>
                        <button type="submit" class="w-full sm:w-auto px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <svg class="h-5 w-5 inline mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Search
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
@if($featuredProducts->count() > 0)
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-baseline sm:justify-between">
            <h2 class="text-2xl font-bold text-gray-900">Featured Products</h2>
            <a href="{{ route('products.public') }}" class="hidden text-sm font-medium text-indigo-600 hover:text-indigo-500 sm:block">
                View all products
                <span aria-hidden="true"> &rarr;</span>
            </a>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
            @foreach($featuredProducts as $product)
                <div class="group relative">
                    <div class="w-full aspect-square bg-gray-200 rounded-md overflow-hidden group-hover:opacity-75">
                        @if($product->image)
                            @if(str_starts_with($product->image, 'http'))
                                <img src="{{ $product->image }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-center object-cover">
                            @else
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-center object-cover">
                            @endif
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-400">No Image</span>
                            </div>
                        @endif
                    </div>
                    <div class="mt-4 flex justify-between">
                        <div>
                            <h3 class="text-sm text-gray-700">
                                <a href="{{ route('products.public.show', $product) }}">
                                    <span aria-hidden="true" class="absolute inset-0"></span>
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">
                                @if($product->category)
                                    {{ $product->category->name }}
                                @endif
                            </p>
                        </div>
                        <p class="text-sm font-medium text-gray-900">
                            ${{ number_format($product->price, 2) }}
                        </p>
                    </div>
                    @if($product->compare_price && $product->compare_price > $product->price)
                        <div class="mt-1 text-sm text-red-600 font-medium">
                            Save {{ round(($product->compare_price - $product->price) / $product->compare_price * 100) }}%
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-10 text-center sm:hidden">
            <a href="{{ route('products.public') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                View all products
                <span aria-hidden="true"> &rarr;</span>
            </a>
        </div>
    </div>
</section>
@endif

<!-- All Products Section -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-baseline sm:justify-between">
            <h2 class="text-2xl font-bold text-gray-900">All Products</h2>
            <a href="{{ route('products.public') }}" class="hidden text-sm font-medium text-indigo-600 hover:text-indigo-500 sm:block">
                Browse all products
                <span aria-hidden="true"> &rarr;</span>
            </a>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
            @forelse($products as $product)
                <div class="group relative">
                    <div class="w-full aspect-square bg-gray-200 rounded-md overflow-hidden group-hover:opacity-75">
                        @if($product->image)
                            @if(str_starts_with($product->image, 'http'))
                                <img src="{{ $product->image }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-center object-cover">
                            @else
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-center object-cover">
                            @endif
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-400">No Image</span>
                            </div>
                        @endif
                    </div>
                    <div class="mt-4 flex justify-between">
                        <div>
                            <h3 class="text-sm text-gray-700">
                                <a href="{{ route('products.public.show', $product) }}">
                                    <span aria-hidden="true" class="absolute inset-0"></span>
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">
                                @if($product->category)
                                    {{ $product->category->name }}
                                @endif
                            </p>
                        </div>
                        <p class="text-sm font-medium text-gray-900">
                            ${{ number_format($product->price, 2) }}
                        </p>
                    </div>
                    @if($product->compare_price && $product->compare_price > $product->price)
                        <div class="mt-1 text-sm text-red-600 font-medium">
                            Save {{ round(($product->compare_price - $product->price) / $product->compare_price * 100) }}%
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500">No products found.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-10 text-center sm:hidden">
            <a href="{{ route('products.public') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                Browse all products
                <span aria-hidden="true"> &rarr;</span>
            </a>
        </div>

        <div class="mt-10">
            {{ $products->links() }}
        </div>
    </div>
</section>

<!-- Categories Section -->
@if($categories->count() > 0)
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-8">Shop by Category</h2>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($categories as $category)
                <a href="{{ route('categories.public.show', $category) }}" class="group block">
                    <div class="aspect-w-3 aspect-h-2 w-full overflow-hidden rounded-lg bg-gray-100">
                        <div class="bg-gray-200 w-full h-full flex items-center justify-center">
                            <span class="text-gray-500 text-lg font-medium">{{ $category->name }}</span>
                        </div>
                    </div>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">
                        {{ $category->name }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $category->activeProducts->count() }} products
                    </p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Newsletter Section -->
<section class="bg-gray-900">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8 lg:py-16">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-3xl font-extrabold text-white">
                Stay in the loop
            </h2>
            <p class="mt-4 text-lg text-gray-300">
                Subscribe to our newsletter to receive updates, special offers, and more.
            </p>
            <form class="mt-8 flex flex-col sm:flex-col sm:items-center">
                <div class="w-full max-w-md mx-auto">
                    <label for="email-address" class="block text-left text-sm font-medium text-white mb-2">Email address</label>
                    <input id="email-address" name="email" type="email" autocomplete="email" required class="w-full px-4 py-2 placeholder-gray-500 focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-800 focus:ring-white focus:outline-none rounded-md">
                </div>
                <label for="subscribe-button" class="sr-only">Subscribe</label>
                <button id="subscribe-button" type="submit" class="mt-3 w-full sm:w-auto sm:mt-3 bg-indigo-600 text-white px-4 py-2 rounded-md font-medium hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Subscribe
                </button>
            </form>
        </div>
    </div>
</section>
@endsection