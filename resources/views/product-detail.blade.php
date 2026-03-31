@extends('layouts.app')
@section('title', $product->name . ' - SubhaApp')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-6">
        <a href="{{ url('/') }}" class="hover:text-indigo-600">Home</a>
        <span class="mx-2">/</span>
        <a href="{{ route('shop', ['category' => $product->category->slug]) }}" class="hover:text-indigo-600">{{ $product->category->name }}</a>
        <span class="mx-2">/</span>
        <span class="text-gray-800">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
        <!-- Product Image -->
        <div class="bg-white rounded-xl overflow-hidden shadow-sm">
            <div class="h-96 bg-gray-100 flex items-center justify-center">
                @if($product->image)
                    <img src="{{ $product->image_url }}" data-fallback-src="{{ $product->image_fallback_url }}" onerror="swapToFallbackImage(this)" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-contain">
                @else
                    <i class="fas fa-image text-6xl text-gray-300"></i>
                @endif
            </div>
            @if($product->images && count($product->images) > 0)
            <div class="flex gap-2 p-4">
                @foreach($product->images as $img)
                <div class="w-20 h-20 bg-gray-100 rounded-lg overflow-hidden">
                    <img src="{{ \App\ImagePath::resolve($img, $product->image_fallback_url) }}" data-fallback-src="{{ $product->image_fallback_url }}" onerror="swapToFallbackImage(this)" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover">
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Product Info -->
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $product->name }}</h1>
            @if($product->brand)
            <p class="text-gray-500 mb-4">Brand: <span class="font-semibold text-gray-700">{{ $product->brand }}</span></p>
            @endif

            <div class="flex items-center gap-4 mb-6">
                <span class="text-3xl font-bold text-indigo-600">&#8377;{{ number_format($product->price, 2) }}</span>
                @if($product->discount_percent)
                <span class="text-xl text-gray-400 line-through">&#8377;{{ number_format($product->compare_price, 2) }}</span>
                <span class="bg-red-100 text-red-600 px-2 py-1 rounded text-sm font-bold">-{{ $product->discount_percent }}%</span>
                @endif
            </div>

            @if($product->short_description)
            <p class="text-gray-600 mb-6 leading-relaxed">{{ $product->short_description }}</p>
            @endif

            <!-- Stock Status -->
            <div class="mb-6">
                @if($product->stock > 0)
                <span class="text-green-600 font-semibold"><i class="fas fa-check-circle mr-1"></i> In Stock ({{ $product->stock }} available)</span>
                @else
                <span class="text-red-600 font-semibold"><i class="fas fa-times-circle mr-1"></i> Out of Stock</span>
                @endif
            </div>

            @if($product->stock > 0)
            <form action="{{ route('cart.add') }}" method="POST" class="flex gap-4 mb-6">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="flex items-center border rounded-lg">
                    <button type="button" onclick="decrementQty()" class="px-4 py-3 text-gray-600 hover:bg-gray-100"><i class="fas fa-minus"></i></button>
                    <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-16 text-center border-0 focus:outline-none">
                    <button type="button" onclick="incrementQty()" class="px-4 py-3 text-gray-600 hover:bg-gray-100"><i class="fas fa-plus"></i></button>
                </div>
                <button type="submit" class="flex-1 bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                    <i class="fas fa-shopping-cart mr-2"></i> Add to Cart
                </button>
            </form>
            @endif

            @auth
            <form action="{{ route('wishlist.toggle') }}" method="POST" class="mb-6">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                @php $inWishlist = \App\Models\Wishlist::where('user_id', auth()->id())->where('product_id', $product->id)->exists(); @endphp
                <button type="submit" class="border-2 border-red-500 text-red-500 px-6 py-2 rounded-lg font-semibold hover:bg-red-500 hover:text-white transition">
                    <i class="fas fa-heart mr-2"></i> {{ $inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist' }}
                </button>
            </form>
            @endauth

            <!-- Product Details -->
            <div class="border-t pt-6">
                <div class="flex gap-2 text-sm text-gray-500 mb-2">
                    <span>Category:</span>
                    <a href="{{ route('shop', ['category' => $product->category->slug]) }}" class="text-indigo-600 hover:underline">{{ $product->category->name }}</a>
                </div>
                @if($product->sku)
                <p class="text-sm text-gray-500">SKU: {{ $product->sku }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Description -->
    @if($product->description)
    <div class="mt-12 bg-white rounded-xl shadow-sm p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Product Description</h2>
        <div class="prose max-w-none text-gray-600 leading-relaxed">
            {!! nl2br(e($product->description)) !!}
        </div>
    </div>
    @endif

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Related Products</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
                @include('partials.product-card', ['product' => $related])
            @endforeach
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    function incrementQty() {
        let input = document.getElementById('quantity');
        let max = parseInt(input.max);
        if (parseInt(input.value) < max) input.value = parseInt(input.value) + 1;
    }
    function decrementQty() {
        let input = document.getElementById('quantity');
        if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
    }
</script>
@endpush
@endsection
