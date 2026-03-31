@extends('layouts.app')
@section('title', 'Shopping Cart - SubhaApp')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Shopping Cart</h1>

    @if($items->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                @foreach($items as $item)
                <div class="flex items-center gap-4 p-4 border-b last:border-b-0">
                    <div class="w-20 h-20 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                        @if($item->product->image)
                            <img src="{{ $item->product->image_url }}" data-fallback-src="{{ $item->product->image_fallback_url }}" onerror="swapToFallbackImage(this)" alt="{{ $item->product->name }}" loading="lazy" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center"><i class="fas fa-image text-2xl text-gray-300"></i></div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('product.show', $item->product->slug) }}" class="font-semibold text-gray-800 hover:text-indigo-600 truncate block">
                            {{ $item->product->name }}
                        </a>
                        <p class="text-indigo-600 font-bold">&#8377;{{ number_format($item->price, 2) }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center">
                            @csrf
                            @method('PATCH')
                            <div class="flex items-center border rounded-lg">
                                <button type="button" onclick="this.parentElement.querySelector('input').value = Math.max(1, parseInt(this.parentElement.querySelector('input').value) - 1); this.closest('form').submit();" class="px-3 py-1 text-gray-600 hover:bg-gray-100"><i class="fas fa-minus text-xs"></i></button>
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="w-12 text-center border-0 focus:outline-none text-sm" onchange="this.closest('form').submit()">
                                <button type="button" onclick="this.parentElement.querySelector('input').value = parseInt(this.parentElement.querySelector('input').value) + 1; this.closest('form').submit();" class="px-3 py-1 text-gray-600 hover:bg-gray-100"><i class="fas fa-plus text-xs"></i></button>
                            </div>
                        </form>
                        <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 p-2">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="flex justify-between mt-4">
                <a href="{{ route('shop') }}" class="text-indigo-600 font-semibold hover:underline">
                    <i class="fas fa-arrow-left mr-1"></i> Continue Shopping
                </a>
                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700 font-semibold">
                        <i class="fas fa-trash mr-1"></i> Clear Cart
                    </button>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div>
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Order Summary</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal ({{ $cart->item_count }} items)</span>
                        <span class="font-semibold">&#8377;{{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Shipping</span>
                        <span class="font-semibold">{{ $total > 500 ? 'Free' : '&#8377;50.00' }}</span>
                    </div>
                    <hr>
                    <div class="flex justify-between text-lg">
                        <span class="font-bold text-gray-800">Total</span>
                        <span class="font-bold text-indigo-600">&#8377;{{ number_format($total + ($total > 500 ? 0 : 50), 2) }}</span>
                    </div>
                </div>
                <a href="{{ route('checkout.index') }}" class="block w-full bg-indigo-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-indigo-700 transition mt-6">
                    Proceed to Checkout
                </a>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-16">
        <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-600">Your cart is empty</h3>
        <p class="text-gray-400 mt-2">Add products to your cart to see them here</p>
        <a href="{{ route('shop') }}" class="inline-block mt-4 bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition">
            Start Shopping
        </a>
    </div>
    @endif
</div>
@endsection
