@extends('layouts.app')
@section('title', 'Order ' . $order->order_number . ' - SubhaApp')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Order Details</h1>
            <p class="text-gray-500">{{ $order->order_number }}</p>
        </div>
        <a href="{{ route('orders.index') }}" class="text-indigo-600 hover:underline font-semibold">
            <i class="fas fa-arrow-left mr-1"></i> Back to Orders
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Order Info -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Order Information</h2>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Order Number</span>
                    <span class="font-semibold">{{ $order->order_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Date</span>
                    <span class="font-semibold">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Status</span>
                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                        @switch($order->status)
                            @case('pending') bg-yellow-100 text-yellow-700 @break
                            @case('processing') bg-blue-100 text-blue-700 @break
                            @case('shipped') bg-purple-100 text-purple-700 @break
                            @case('delivered') bg-green-100 text-green-700 @break
                            @case('cancelled') bg-red-100 text-red-700 @break
                        @endswitch
                    ">{{ ucfirst($order->status) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Payment</span>
                    <span class="font-semibold">{{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Online' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Payment Status</span>
                    <span class="font-semibold {{ $order->payment_status === 'paid' ? 'text-green-600' : 'text-yellow-600' }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Shipping Address -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Shipping Address</h2>
            <div class="text-sm text-gray-600 space-y-1">
                <p class="font-semibold text-gray-800">{{ $order->name }}</p>
                <p>{{ $order->address }}</p>
                <p>{{ $order->city }}, {{ $order->state }} {{ $order->zip_code }}</p>
                <p>{{ $order->country }}</p>
                <p class="mt-2"><i class="fas fa-phone mr-1"></i> {{ $order->phone }}</p>
                <p><i class="fas fa-envelope mr-1"></i> {{ $order->email }}</p>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-8">
        <div class="p-6 border-b">
            <h2 class="text-lg font-bold text-gray-800">Order Items</h2>
        </div>
@foreach($order->items as $item)
<div class="flex items-center gap-4 p-4 border-b last:border-b-0">
    <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
        @if($item->product && ($item->product->image ?? false))
            <img src="{{ $item->product->image_url }}" data-fallback-src="{{ $item->product->image_fallback_url }}" onerror="swapToFallbackImage(this)" alt="{{ $item->product_name }}" loading="lazy" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center"><i class="fas fa-image text-xl text-gray-300"></i></div>
        @endif
    </div>
    <div class="flex-1">
        <h3 class="font-semibold text-gray-800">{{ $item->product_name }}</h3>
        <p class="text-sm text-gray-500">&#8377;{{ number_format($item->price, 2) }} x {{ $item->quantity }}</p>
    </div>
    <span class="font-bold text-gray-800">&#8377;{{ number_format($item->subtotal, 2) }}</span>
</div>
@endforeach

        <!-- Totals -->
        <div class="p-6 bg-gray-50">
            <div class="space-y-2 text-sm max-w-xs ml-auto">
                <div class="flex justify-between">
                    <span class="text-gray-600">Subtotal</span>
                    <span>&#8377;{{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Shipping</span>
                    <span>{{ $order->shipping == 0 ? 'Free' : '&#8377;' . number_format($order->shipping, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Tax</span>
                    <span>&#8377;{{ number_format($order->tax, 2) }}</span>
                </div>
                <hr>
                <div class="flex justify-between text-lg font-bold">
                    <span>Total</span>
                    <span class="text-indigo-600">&#8377;{{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    @if($order->notes)
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-2">Order Notes</h2>
        <p class="text-gray-600">{{ $order->notes }}</p>
    </div>
    @endif
</div>
@endsection
