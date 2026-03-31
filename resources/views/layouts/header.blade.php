<!-- Top Bar -->
<div class="bg-indigo-900 text-white text-sm py-1">
    <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
        <span><i class="fas fa-phone-alt mr-2"></i> +91 90237 72127</span>
        <div class="flex space-x-4">
            <a href="#" class="hover:text-indigo-200"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="hover:text-indigo-200"><i class="fab fa-instagram"></i></a>
            <a href="#" class="hover:text-indigo-200"><i class="fab fa-twitter"></i></a>
        </div>
    </div>
</div>

<!-- Scrolling Marquee -->
<div class="bg-gradient-to-r from-red-500 via-pink-500 to-red-500 text-white overflow-hidden py-2 relative">
    <div class="marquee-track whitespace-nowrap">
        <span class="marquee-content">
            <span class="mx-12"><i class="fas fa-fire mr-2"></i>FLAT 50% OFF on Electronics!</span>
            <span class="mx-12"><i class="fas fa-truck mr-2"></i>Free Delivery on Orders Above &#8377;500</span>
            <span class="mx-12"><i class="fas fa-gift mr-2"></i>Use Code: SUBHA50 for Extra 10% Off</span>
            <span class="mx-12"><i class="fas fa-bolt mr-2"></i>Flash Sale - Limited Time Only!</span>
            <span class="mx-12"><i class="fas fa-star mr-2"></i>New Arrivals in Fashion - Shop Now</span>
            <span class="mx-12"><i class="fas fa-shield-alt mr-2"></i>100% Secure Payment</span>
        </span>
        <span class="marquee-content" aria-hidden="true">
            <span class="mx-12"><i class="fas fa-fire mr-2"></i>FLAT 50% OFF on Electronics!</span>
            <span class="mx-12"><i class="fas fa-truck mr-2"></i>Free Delivery on Orders Above &#8377;500</span>
            <span class="mx-12"><i class="fas fa-gift mr-2"></i>Use Code: SUBHA50 for Extra 10% Off</span>
            <span class="mx-12"><i class="fas fa-bolt mr-2"></i>Flash Sale - Limited Time Only!</span>
            <span class="mx-12"><i class="fas fa-star mr-2"></i>New Arrivals in Fashion - Shop Now</span>
            <span class="mx-12"><i class="fas fa-shield-alt mr-2"></i>100% Secure Payment</span>
        </span>
    </div>
</div>

<!-- Navbar -->
<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center py-1">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="text-2xl font-bold text-indigo-600">
                <i class="fas fa-store mr-2"></i>Subha Shop
            </a>

            <!-- Search Bar -->
            <div class="hidden md:flex flex-1 max-w-xl mx-8">
                <form action="{{ route('search') }}" method="GET" class="w-full flex">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products..."
                        class="w-full px-2 py-1 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-1.5 rounded-r-lg hover:bg-indigo-700">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>

            <!-- Right Icons -->
            <div class="flex items-center space-x-6">
                <!-- Wishlist -->
                @auth
                    <a href="{{ route('wishlist.index') }}" class="text-gray-700 hover:text-indigo-600 relative">
                        <i class="fas fa-heart text-xl"></i>
                        @if (isset($wishlistCount) && $wishlistCount > 0)
                            <span
                                class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                {{ $wishlistCount }}
                            </span>
                        @endif
                    </a>
                @endauth

                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="text-gray-700 hover:text-indigo-600 relative">
                    <i class="fas fa-shopping-cart text-xl"></i>
                    @if (isset($cartCount) && $cartCount > 0)
                        <span
                            class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                <!-- User Menu -->
                @auth
                    <div class="relative user-dropdown">
                        <button onclick="toggleDropdown('userMenu')"
                            class="flex items-center text-gray-700 hover:text-indigo-600">
                            <i class="fas fa-user-circle text-xl"></i>
                            <span class="ml-2 hidden sm:inline">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down ml-1 text-xs"></i>
                        </button>
                        <div id="userMenu"
                            class="dropdown-content hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
                            <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-indigo-50">
                                <i class="fas fa-box mr-2"></i>My Orders
                            </a>
                            <a href="{{ route('wishlist.index') }}"
                                class="block px-4 py-2 text-gray-700 hover:bg-indigo-50">
                                <i class="fas fa-heart mr-2"></i>Wishlist
                            </a>
                            @if (Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"
                                    class="block px-4 py-2 text-gray-700 hover:bg-indigo-50">
                                    <i class="fas fa-tachometer-alt mr-2"></i>Admin Panel
                                </a>
                            @endif
                            <hr class="my-2">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-indigo-50">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600">
                            <i class="fas fa-sign-in-alt mr-1"></i>Login
                        </a>
                        <a href="{{ route('register') }}"
                            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                            Register
                        </a>
                    </div>
                @endauth
            </div>
        </div>

        <!-- Category Navigation -->
        <div class="border-t py-1 hidden md:block overflow-hidden">
            <div class="category-marquee-track">
                <div class="category-marquee-content">
                    <a href="{{ url('/') }}" class="mx-6 text-gray-700 hover:text-indigo-600 font-medium whitespace-nowrap"><i class="fas fa-home mr-1"></i>Home</a>
                    <a href="{{ route('shop') }}" class="mx-6 text-gray-700 hover:text-indigo-600 font-medium whitespace-nowrap"><i class="fas fa-store mr-1"></i>Shop All</a>
                    @php $navCategories = \App\Models\Category::where('status', true)->whereNull('parent_id')->orderBy('sort_order')->get(); @endphp
                    @foreach ($navCategories as $cat)
                        <a href="{{ route('shop', ['category' => $cat->slug]) }}" class="mx-6 text-gray-700 hover:text-indigo-600 font-medium whitespace-nowrap">{{ $cat->name }}</a>
                    @endforeach
                </div>
                <div class="category-marquee-content" aria-hidden="true">
                    <a href="{{ url('/') }}" class="mx-6 text-gray-700 hover:text-indigo-600 font-medium whitespace-nowrap"><i class="fas fa-home mr-1"></i>Home</a>
                    <a href="{{ route('shop') }}" class="mx-6 text-gray-700 hover:text-indigo-600 font-medium whitespace-nowrap"><i class="fas fa-store mr-1"></i>Shop All</a>
                    @foreach ($navCategories as $cat)
                        <a href="{{ route('shop', ['category' => $cat->slug]) }}" class="mx-6 text-gray-700 hover:text-indigo-600 font-medium whitespace-nowrap">{{ $cat->name }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Search -->
    <div class="md:hidden px-4 pb-3">
        <form action="{{ route('search') }}" method="GET" class="flex">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products..."
                class="w-full px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-r-lg">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>
</nav>
