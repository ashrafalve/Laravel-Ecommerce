@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="mb-6">
    <nav class="text-sm text-gray-600 mb-4">
        <a href="{{ route('categories.public') }}" class="hover:text-gray-900">Categories</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900">{{ $category->name }}</span>
    </nav>

    <h1 class="text-3xl font-bold text-gray-900">{{ $category->name }}</h1>
    @if($category->description)
        <p class="text-gray-600 mt-2">{{ $category->description }}</p>
    @endif
</div>

<div class="mb-6">
    <p class="text-sm text-gray-600">
        {{ $activeProducts->total() }} products in this category
    </p>
</div>

<div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse($activeProducts as $product)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
            @if($product->image)
                @if(str_starts_with($product->image, 'http'))
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                @else
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                @endif
            @else
                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                    <span class="text-gray-400">No Image</span>
                </div>
            @endif

            <div class="p-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                    <a href="{{ route('products.public.show', $product) }}" class="hover:text-blue-600">
                        {{ $product->name }}
                    </a>
                </h3>

                <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit($product->description, 100) }}</p>

                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-2xl font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                        @if($product->compare_price && $product->compare_price > $product->price)
                            <span class="text-sm text-gray-500 line-through ml-2">
                                ${{ number_format($product->compare_price, 2) }}
                            </span>
                        @endif
                    </div>

                    <div class="text-sm text-gray-500">
                        @if($product->stock > 0)
                            <span class="text-green-600">{{ $product->stock }} in stock</span>
                        @else
                            <span class="text-red-600">Out of stock</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12">
            <p class="text-gray-500">No products found in this category.</p>
        </div>
    @endforelse
</div>

{{ $activeProducts->links() }}
@endsection