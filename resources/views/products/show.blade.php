@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="bg-white">
    <div class="max-w-2xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:max-w-7xl lg:px-8">
        <div class="lg:grid lg:grid-cols-2 lg:gap-x-8 lg:items-start">
            <!-- Image gallery -->
            <div class="flex flex-col-reverse">
                <!-- Image selector -->
                <div class="hidden mt-6 w-full max-w-2xl mx-auto sm:block lg:max-w-none">
                    <div class="grid grid-cols-4 gap-6" aria-orientation="horizontal" role="tablist">
                        <div class="relative h-24 bg-white rounded-md flex items-center justify-center text-sm font-medium uppercase text-gray-900 cursor-pointer hover:bg-gray-50">
                            <span class="sr-only"> Angled view </span>
                            <span class="absolute inset-0 rounded-md overflow-hidden">
                                @if($product->image)
                                    @if(str_starts_with($product->image, 'http'))
                                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    @endif
                                @else
                                    <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                        <span class="text-gray-400">No Image</span>
                                    </div>
                                @endif
                            </span>
                            <span class="absolute inset-0 rounded-md ring-2 ring-offset-2 pointer-events-none" aria-hidden="true"></span>
                        </div>
                    </div>
                </div>

                <div class="w-full aspect-square bg-gray-200 rounded-lg overflow-hidden">
                    @if($product->image)
                        @if(str_starts_with($product->image, 'http'))
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-center object-cover sm:rounded-lg">
                        @else
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-center object-cover sm:rounded-lg">
                        @endif
                    @else
                        <div class="w-full h-full bg-gray-200 flex items-center justify-center sm:rounded-lg">
                            <span class="text-gray-400 text-lg">No Image Available</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Product info -->
            <div class="mt-10 px-4 sm:px-0 sm:mt-16 lg:mt-0">
                <h1 class="text-3xl font-extrabold tracking-tight text-gray-900">{{ $product->name }}</h1>

                <div class="mt-3">
                    <h2 class="sr-only">Product information</h2>
                    <p class="text-3xl text-gray-900">${{ number_format($product->price, 2) }}</p>

                    @if($product->compare_price)
                        <div class="mt-2 flex items-center">
                            <p class="text-lg text-gray-500 line-through">${{ number_format($product->compare_price, 2) }}</p>
                            <p class="ml-4 text-lg font-medium text-green-600">
                                Save ${{ number_format($product->compare_price - $product->price, 2) }}
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Reviews -->
                <div class="mt-3">
                    <h3 class="sr-only">Reviews</h3>
                    <div class="flex items-center">
                        <div class="flex items-center">
                            <!-- Dynamic Star Rating -->
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= round($product->average_rating))
                                    <svg class="text-yellow-400 h-5 w-5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461c.969 0 1.371-1.24.588-1.81l-2.8-2.034z" />
                                    </svg>
                                @else
                                    <svg class="text-gray-300 h-5 w-5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461c.969 0 1.371-1.24.588-1.81l-2.8-2.034z" />
                                    </svg>
                                @endif
                            @endfor
                        </div>
                        <p class="sr-only">{{ round($product->average_rating, 1) }} out of 5 stars</p>
                        <a href="#reviews-section" class="ml-3 text-sm font-medium text-indigo-600 hover:text-indigo-500">{{ $product->total_reviews }} reviews</a>
                    </div>
                </div>

                <div class="mt-6">
                    <h3 class="sr-only">Description</h3>
                    <div class="text-base text-gray-700 space-y-6">
                        <p>{{ $product->description }}</p>
                    </div>
                </div>

                <div class="mt-6">
                    <h3 class="text-sm text-gray-900 font-medium">Details</h3>

                    <div class="mt-4">
                        <ul role="list" class="text-sm space-y-2">
                            <li class="flex items-center">
                                <svg class="flex-shrink-0 text-green-500 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span class="ml-2 text-gray-600">Free shipping worldwide</span>
                            </li>
                            <li class="flex items-center">
                                <svg class="flex-shrink-0 text-green-500 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span class="ml-2 text-gray-600">30 day returns</span>
                            </li>
                            <li class="flex items-center">
                                <svg class="flex-shrink-0 text-green-500 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span class="ml-2 text-gray-600">Secure payment</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <form method="POST" action="{{ route('cart.add') }}" class="mt-10">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <!-- Product form -->
                    <div>
                        <div class="mt-4">
                            <label for="quantity" class="text-sm font-medium text-gray-900">Quantity</label>
                            <div class="mt-1">
                                <select id="quantity" name="quantity" class="block w-full max-w-lg rounded-md border-gray-300 py-2 pl-3 pr-10 text-base focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                                    @for($i = 1; $i <= min($product->stock, 10); $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div class="mt-10 flex space-x-4">
                            @if($product->stock > 0 && $product->status === 'active')
                                <button type="submit" class="flex-1 bg-indigo-600 border border-transparent rounded-md py-3 px-8 flex items-center justify-center text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Add to cart
                                </button>
                                <button type="button" class="flex-1 bg-gray-100 border border-gray-300 rounded-md py-3 px-8 flex items-center justify-center text-base font-medium text-gray-900 hover:bg-gray-50">
                                    Buy now
                                </button>
                            @elseif($product->status !== 'active')
                                <p class="text-red-600 font-semibold">This product is currently unavailable.</p>
                            @else
                                <p class="text-red-600 font-semibold">Out of stock</p>
                            @endif
                        </div>
                    </div>
                </form>

                <!-- Product details -->
                <div class="mt-12 border-t border-gray-200 pt-12">
                    <h3 class="text-lg font-medium text-gray-900">Product Information</h3>

                    <div class="mt-4">
                        <dl class="grid grid-cols-2 gap-x-6 gap-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-900">SKU</dt>
                                <dd class="mt-1 text-sm text-gray-500">{{ $product->sku }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-900">Category</dt>
                                <dd class="mt-1 text-sm text-gray-500">
                                    @if($product->category)
                                        <a href="{{ route('categories.public.show', $product->category) }}" class="text-indigo-600 hover:text-indigo-500">
                                            {{ $product->category->name }}
                                        </a>
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-900">Availability</dt>
                                <dd class="mt-1 text-sm text-gray-500">
                                    @if($product->stock > 0)
                                        <span class="text-green-600">{{ $product->stock }} in stock</span>
                                    @else
                                        <span class="text-red-600">Out of stock</span>
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-900">Status</dt>
                                <dd class="mt-1 text-sm text-gray-500">
                                    @if($product->status === 'active')
                                        <span class="text-green-600">Active</span>
                                    @else
                                        <span class="text-red-600">Inactive</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <div id="reviews-section" class="mt-16 border-t border-gray-200 pt-10">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Customer Reviews</h2>

            <!-- Average Rating Summary -->
            <div class="mb-8 bg-gray-50 p-6 rounded-lg">
                <div class="flex items-center">
                    <div class="text-3xl font-bold text-gray-900 mr-4">{{ number_format($product->average_rating, 1) }}</div>
                    <div class="flex items-center">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($product->average_rating))
                                <svg class="text-yellow-400 h-6 w-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461c.969 0 1.371-1.24.588-1.81l-2.8-2.034z" />
                                </svg>
                            @else
                                <svg class="text-gray-300 h-6 w-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461c.969 0 1.371-1.24.588-1.81l-2.8-2.034z" />
                                </svg>
                            @endif
                        @endfor
                    </div>
                    <div class="ml-2 text-sm text-gray-600">
                        Based on {{ $product->total_reviews }} review{{ $product->total_reviews != 1 ? 's' : '' }}
                    </div>
                </div>
            </div>

            <!-- Submit Review Form -->
            @auth
                <div class="mb-10">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Write a Review</h3>
                    <form method="POST" action="{{ route('reviews.store', $product) }}">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                            <div class="flex space-x-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="rating" value="{{ $i }}" required class="sr-only peer">
                                        <svg class="w-8 h-8 text-gray-300 hover:text-yellow-400 peer-checked:text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461c.969 0 1.371-1.24.588-1.81l-2.8-2.034z" />
                                        </svg>
                                    </label>
                                @endfor
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="review" class="block text-sm font-medium text-gray-700 mb-2">Your Review</label>
                            <textarea id="review" name="review" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Share your thoughts about this product..."></textarea>
                        </div>

                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Submit Review
                        </button>
                    </form>
                </div>
            @else
                <div class="mb-10 text-center py-6">
                    <p class="text-gray-600 mb-4">Please <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-500 font-medium">log in</a> to leave a review.</p>
                </div>
            @endauth

            <!-- Reviews List -->
            @if($product->approvedReviews->count() > 0)
                <div class="space-y-6">
                    @foreach($product->approvedReviews as $review)
                        <div class="border-b border-gray-200 pb-6 last:border-0 last:pb-0">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center">
                                    <h4 class="text-sm font-medium text-gray-900">{{ $review->user->name }}</h4>
                                    <span class="mx-2 text-gray-400">•</span>
                                    <span class="text-sm text-gray-500">{{ $review->created_at->format('F j, Y') }}</span>
                                </div>
                                <div class="flex items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <svg class="text-yellow-400 h-4 w-4 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461c.969 0 1.371-1.24.588-1.81l-2.8-2.034z" />
                                            </svg>
                                        @else
                                            <svg class="text-gray-300 h-4 w-4 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461c.969 0 1.371-1.24.588-1.81l-2.8-2.034z" />
                                            </svg>
                                        @endif
                                    @endfor
                                </div>
                            </div>

                            @if($review->review)
                                <p class="text-gray-600">{{ $review->review }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-600 italic">No reviews yet. Be the first to review this product!</p>
            @endif
        </div>
    </div>
</div>
@endsection