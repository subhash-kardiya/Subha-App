<!-- Footer -->
<footer class="bg-gray-900 text-gray-300 mt-16">
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- About -->
            <div>
                <h3 class="text-white text-lg font-bold mb-4">
                    <i class="fas fa-store mr-2"></i>Shop
                </h3>
                <p class="text-sm leading-relaxed">
                    Your one-stop destination for all your shopping needs. Quality products at the best prices.
                </p>
                <div class="flex space-x-4 mt-4">
                    <a href="#" class="hover:text-white"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="hover:text-white"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="hover:text-white"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="hover:text-white"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-white text-lg font-bold mb-4">Quick Links</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ url('/') }}" class="hover:text-white">Home</a></li>
                    <li><a href="{{ route('shop') }}" class="hover:text-white">Shop</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-white">Cart</a></li>
                    <li><a href="{{ route('wishlist.index') }}" class="hover:text-white">Wishlist</a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div>
                <h3 class="text-white text-lg font-bold mb-4">Categories</h3>
                <ul class="space-y-2 text-sm">
                    @php $footerCategories = \App\Models\Category::where('status', true)->whereNull('parent_id')->orderBy('sort_order')->take(5)->get(); @endphp
                    @foreach ($footerCategories as $cat)
                        <li><a href="{{ route('shop', ['category' => $cat->slug]) }}"
                                class="hover:text-white">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="text-white text-lg font-bold mb-4">Contact Us</h3>
                <ul class="space-y-2 text-sm">
                    <li><i class="fas fa-map-marker-alt mr-2"></i> Dadar Gir, Visavadar, Junagadh,
                        Gujarat. </li>
                    <li><i class="fas fa-phone mr-2"></i> +91 90237 72127</li>
                    <li><i class="fas fa-envelope mr-2"></i> karadiyashubhash@gmail.com</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col md:flex-row justify-between items-center text-sm">
            <p>&copy; {{ date('Y') }} Kardiya Subhash. All rights reserved.</p>
            <div class="flex space-x-4 mt-2 md:mt-0">
                <a href="#" class="hover:text-white">Privacy Policy</a>
                <a href="#" class="hover:text-white">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
