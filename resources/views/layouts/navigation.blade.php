<nav x-data="{ open: false }" class="bg-white shadow-md">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <div class="bg-gray-800 text-white font-bold text-xl px-3 py-2 rounded">ECOM</div>
                        <span class="ml-2 text-xl font-bold text-gray-900 hidden md:block">ShopHub</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:ml-10 md:flex md:space-x-8">
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 transition duration-150 ease-in-out {{ request()->routeIs('home') ? 'border-indigo-500 text-gray-900' : '' }}">
                        Home
                    </a>
                    <a href="{{ route('products.public') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 transition duration-150 ease-in-out {{ request()->routeIs('products.public*') ? 'border-indigo-500 text-gray-900' : '' }}">
                        Products
                    </a>

                    <!-- Categories Dropdown -->
                    <div class="relative inline-flex items-center"
                         x-data="{ dropdownOpen: false }"
                         @mouseenter="dropdownOpen = true"
                         @mouseleave="setTimeout(() => dropdownOpen = false, 100)">
                        <a href="{{ route('categories.public') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 transition duration-150 ease-in-out {{ request()->routeIs('categories.public*') ? 'border-indigo-500 text-gray-900' : '' }}">
                            Categories
                            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </a>

                        <div x-show="dropdownOpen"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform -translate-y-1"
                             x-transition:enter-end="opacity-100 transform translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 transform translate-y-0"
                             x-transition:leave-end="opacity-0 transform -translate-y-1"
                             class="absolute left-0 top-full mt-1 w-56 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 z-50">
                            @php
                                $categories = \App\Models\Category::where('status', 'active')
                                    ->orderBy('sort_order')
                                    ->orderBy('name')
                                    ->get();
                            @endphp

                            @forelse($categories as $category)
                                <a href="{{ route('categories.public.show', $category->slug) }}"
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    {{ $category->name }}
                                </a>
                            @empty
                                <div class="px-4 py-2 text-sm text-gray-500">
                                    No categories available
                                </div>
                            @endforelse

                            <div class="border-t border-gray-100 my-1"></div>
                            <a href="{{ route('categories.public') }}"
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 font-medium">
                                View All Categories
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('cart.index') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 transition duration-150 ease-in-out {{ request()->routeIs('cart.*') ? 'border-indigo-500 text-gray-900' : '' }}">
                        Cart
                        @if($cartCount > 0)
                            <span class="ml-2 bg-red-500 text-white text-xs font-medium rounded-full h-5 w-5 flex items-center justify-center">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>

            <!-- Right side menu -->
            <div class="hidden md:flex md:items-center md:space-x-4">
                @auth
                    <div class="relative" x-data="{ dropdownOpen: false }">
                        <button @click="dropdownOpen = !dropdownOpen"
                                class="flex items-center space-x-2 text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <span class="text-gray-700 font-medium">{{ Auth::user()->name }}</span>
                            <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div x-show="dropdownOpen"
                             @click.away="dropdownOpen = false"
                             class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 z-50">
                            <a href="{{ route('profile.show') }}"
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>

                            <!-- Admin Links -->
                            @if(Auth::user()->role === \App\Models\User::ROLE_ADMIN)
                                <div class="border-t border-gray-100"></div>
                                <a href="{{ route('admin.products.index') }}"
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Manage Products</a>
                                <a href="{{ route('admin.categories.index') }}"
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Manage Categories</a>
                                <a href="{{ route('admin.orders.index') }}"
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Manage Orders</a>
                            @endif

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); this.closest('form').submit();"
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</a>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-gray-700 bg-gray-100 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Sign in
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Sign up
                    </a>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="-mr-2 flex items-center md:hidden">
                <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500">
                    <span class="sr-only">Open main menu</span>
                    <svg :class="{'hidden': open, 'block': !open}" class="block h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg :class="{'block': open, 'hidden': !open}" class="hidden h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="md:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('home') }}"
               class="block pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('home') ? 'border-indigo-500 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50' }} text-base font-medium">
                Home
            </a>
            <a href="{{ route('products.public') }}"
               class="block pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('products.public*') ? 'border-indigo-500 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50' }} text-base font-medium">
                Products
            </a>

            <!-- Mobile Categories Section -->
            <div class="pl-3 pr-4 py-2 text-base font-medium text-gray-500">
                Categories
            </div>
            @php
                $mobileCategories = \App\Models\Category::where('status', 'active')
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get();
            @endphp
            @forelse($mobileCategories as $category)
                <a href="{{ route('categories.public.show', $category->slug) }}"
                   class="block pl-8 pr-4 py-2 text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50">
                    {{ $category->name }}
                </a>
            @empty
                <div class="block pl-8 pr-4 py-2 text-base font-medium text-gray-500">
                    No categories available
                </div>
            @endforelse

            <a href="{{ route('categories.public') }}"
               class="block pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('categories.public*') ? 'border-indigo-500 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50' }} text-base font-medium">
                View All Categories
            </a>

            <a href="{{ route('cart.index') }}"
               class="block pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('cart.*') ? 'border-indigo-500 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50' }} text-base font-medium">
                Cart
                @if($cartCount > 0)
                    <span class="ml-2 bg-red-500 text-white text-xs font-medium rounded-full h-5 w-5 flex items-center justify-center">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <a href="{{ route('profile.show') }}"
                       class="block pl-3 pr-4 py-2 text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50">Profile</a>

                    <!-- Admin Links -->
                    @if(Auth::user()->role === \App\Models\User::ROLE_ADMIN)
                        <a href="{{ route('admin.products.index') }}"
                           class="block pl-3 pr-4 py-2 text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50">Manage Products</a>
                        <a href="{{ route('admin.categories.index') }}"
                           class="block pl-3 pr-4 py-2 text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50">Manage Categories</a>
                        <a href="{{ route('admin.orders.index') }}"
                           class="block pl-3 pr-4 py-2 text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50">Manage Orders</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault(); this.closest('form').submit();"
                           class="block pl-3 pr-4 py-2 text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50">Logout</a>
                    </form>
                </div>
            @else
                <div class="px-4 space-y-2">
                    <a href="{{ route('login') }}"
                       class="block w-full text-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-gray-700 bg-gray-100 hover:bg-gray-200">Sign in</a>
                    <a href="{{ route('register') }}"
                       class="block w-full text-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">Sign up</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
