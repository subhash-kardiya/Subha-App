<div class="product-card bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg">
    <div class="relative">
        <a href="{{ route('product.show', $product->slug) }}">
            <div class="h-48 bg-gray-100 flex items-center justify-center overflow-hidden">
                @if($product->image)
                    <img src="{{ $product->image_url }}" data-fallback-src="{{ $product->image_fallback_url }}" onerror="swapToFallbackImage(this)" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover">
                @else
                    <i class="fas fa-image text-4xl text-gray-300"></i>
                @endif
            </div>
        </a>
        @if($product->discount_percent)
        <span class="absolute top-2 left-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">
            -{{ $product->discount_percent }}%
        </span>
        @endif
        @auth
        <form action="{{ route('wishlist.toggle') }}" method="POST" class="absolute top-2 right-2">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <button type="submit" class="w-8 h-8 bg-white rounded-full shadow flex items-center justify-center hover:bg-red-50 transition">
                @php $inWishlist = \App\Models\Wishlist::where('user_id', auth()->id())->where('product_id', $product->id)->exists(); @endphp
                <i class="fas fa-heart {{ $inWishlist ? 'text-red-500' : 'text-gray-400' }}"></i>
            </button>
        </form>
        @endauth
    </div>
    <div class="p-4">
        <a href="{{ route('product.show', $product->slug) }}">
            <h3 class="font-semibold text-gray-800 hover:text-indigo-600 truncate">{{ $product->name }}</h3>
        </a>
        @if($product->brand)
        <p class="text-sm text-gray-500 mt-1">{{ $product->brand }}</p>
        @endif
        <div class="flex items-center justify-between mt-3">
            <div>
                <span class="text-lg font-bold text-indigo-600">&#8377;{{ number_format($product->price, 2) }}</span>
                @if($product->discount_percent)
                <span class="text-sm text-gray-400 line-through ml-2">&#8377;{{ number_format($product->compare_price, 2) }}</span>
                @endif
            </div>
        </div>
        <form action="{{ route('cart.add') }}" method="POST" class="mt-3">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="quantity" value="1">
            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700 transition">
                <i class="fas fa-shopping-cart mr-1"></i> Add to Cart
            </button>
        </form>
    </div>
</div>
