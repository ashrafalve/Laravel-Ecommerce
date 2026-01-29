<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow-sm">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="py-6">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Flash Messages -->
                    @if(session('success'))
                        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative" role="alert">
                            <strong class="font-bold">Success! </strong>
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <strong class="font-bold">Error! </strong>
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <strong class="font-bold">Validation Error! </strong>
                            <ul class="mt-1 list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 mt-12">
                <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Shop</h3>
                            <ul class="mt-4 space-y-4">
                                <li><a href="{{ route('products.public') }}" class="text-base text-gray-600 hover:text-gray-900">All Products</a></li>
                                <li><a href="{{ route('categories.public') }}" class="text-base text-gray-600 hover:text-gray-900">Categories</a></li>
                                <li><a href="{{ route('cart.index') }}" class="text-base text-gray-600 hover:text-gray-900">Your Cart</a></li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Account</h3>
                            <ul class="mt-4 space-y-4">
                                @auth
                                    <li><a href="{{ route('profile.edit') }}" class="text-base text-gray-600 hover:text-gray-900">Your Account</a></li>
                                    <li><a href="{{ route('orders.index') }}" class="text-base text-gray-600 hover:text-gray-900">Your Orders</a></li>
                                @else
                                    <li><a href="{{ route('login') }}" class="text-base text-gray-600 hover:text-gray-900">Sign In</a></li>
                                    <li><a href="{{ route('register') }}" class="text-base text-gray-600 hover:text-gray-900">Register</a></li>
                                @endauth
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Support</h3>
                            <ul class="mt-4 space-y-4">
                                <li><a href="#" class="text-base text-gray-600 hover:text-gray-900">Contact Us</a></li>
                                <li><a href="#" class="text-base text-gray-600 hover:text-gray-900">FAQs</a></li>
                                <li><a href="#" class="text-base text-gray-600 hover:text-gray-900">Shipping Policy</a></li>
                            </ul>
                        </div>

                    </div>

                    <div class="mt-12 border-t border-gray-200 pt-8">
                        <p class="text-base text-gray-400 text-center">&copy; 2026 ShopHub. All rights reserved.</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
