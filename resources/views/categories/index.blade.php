@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Categories</h1>
    <p class="text-gray-600 mt-2">Browse products by category</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($categories as $category)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
            <div class="p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">
                    <a href="{{ route('categories.public.show', $category) }}" class="hover:text-blue-600">
                        {{ $category->name }}
                    </a>
                </h3>
                
                @if($category->description)
                    <p class="text-gray-600 mb-4">{{ Str::limit($category->description, 150) }}</p>
                @endif
                
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">
                        {{ $category->active_products_count ?? $category->products->count() }} products
                    </span>

                    <a href="{{ route('categories.public.show', $category) }}"
                       class="inline-flex items-center text-blue-600 hover:text-blue-800 text-sm font-medium">
                        View Products
                        <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12">
            <p class="text-gray-500">No categories found.</p>
        </div>
    @endforelse
</div>
@endsection