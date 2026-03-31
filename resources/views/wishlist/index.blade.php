@extends('layouts.app')
@section('title', 'My Wishlist - SubhaApp')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">My Wishlist</h1>

    @if($wishlists->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($wishlists as $wishlist)
        @if($wishlist->product)
        <div class="product-card bg-white rounded-xl overflow-hidden shadow-sm">
            <div class="relative">
                <a href="{{ route('product.show', $wishlist->product->slug) }}">
                    <div class="h-48 bg-gray-100 flex items-center justify-center overflow-hidden">
                        @if($wishlist->product->image)
                            <img src="{{ $wishlist->product->image_url }}" data-fallback-src="{{ $wishlist->product->image_fallback_url }}" onerror="swapToFallbackImage(this)" alt="{{ $wishlist->product->name }}" loading="lazy" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-image text-4xl text-gray-300"></i>
                        @endif
                    </div>
                </a>
                @if($wishlist->product->discount_percent)
                <span class="absolute top-2 left-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">
                    -{{ $wishlist->product->discount_percent }}%
                </span>
                @endif
            </div>
            <div class="p-4">
                <a href="{{ route('product.show', $wishlist->product->slug) }}">
                    <h3 class="font-semibold text-gray-800 hover:text-indigo-600 truncate">{{ $wishlist->product->name }}</h3>
                </a>
                <div class="flex items-center justify-between mt-2">
                    <div class="flex items-center flex-wrap gap-2">
                        <span class="text-lg font-bold text-indigo-600">&#8377;{{ number_format($wishlist->product->price, 2) }}</span>
                        @if($wishlist->product->discount_percent)
                        <span class="text-sm text-gray-400 line-through">&#8377;{{ number_format($wishlist->product->compare_price, 2) }}</span>
                        <span class="bg-red-100 text-red-600 px-2 py-0.5 rounded text-xs font-bold">-{{ $wishlist->product->discount_percent }}%</span>
                        @endif
                    </div>
                </div>
                <div class="flex gap-2 mt-3">
                    <form action="{{ route('cart.add') }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $wishlist->product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700 transition">
                            <i class="fas fa-shopping-cart mr-1"></i> Add to Cart
                        </button>
                    </form>
                    <form action="{{ route('wishlist.remove', $wishlist->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-100 text-red-500 px-3 py-2 rounded-lg hover:bg-red-200 transition">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif
        @endforeach
    </div>
    @else
    <div class="text-center py-16">
        <i class="fas fa-heart text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-600">Your wishlist is empty</h3>
        <p class="text-gray-400 mt-2">Save items you love to your wishlist</p>
        <a href="{{ route('shop') }}" class="inline-block mt-4 bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition">
            Browse Products
        </a>
    </div>
    @endif
</div>
@endsection
