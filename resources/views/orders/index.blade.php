@extends('layouts.app')
@section('title', 'My Orders - SubhaApp')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">My Orders</h1>

    @if($orders->count() > 0)
    <div class="space-y-4">
        @foreach($orders as $order)
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h3 class="font-bold text-gray-800">{{ $order->order_number }}</h3>
                    <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                    <div class="mt-2">
                        @foreach($order->items->take(3) as $item)
                        <span class="text-sm text-gray-600 mr-2">
                            {{ $item->product ? $item->product->name : 'Deleted Product' }} (x{{ $item->quantity }})@if(!$loop->last), @endif
                        </span>
                        @endforeach
                        @if($order->items->count() > 3)
                        <span class="text-sm text-gray-400">+{{ $order->items->count() - 3 }} more</span>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                        @switch($order->status)
                            @case('pending') bg-yellow-100 text-yellow-700 @break
                            @case('processing') bg-blue-100 text-blue-700 @break
                            @case('shipped') bg-purple-100 text-purple-700 @break
                            @case('delivered') bg-green-100 text-green-700 @break
                            @case('cancelled') bg-red-100 text-red-700 @break
                        @endswitch
                    ">{{ ucfirst($order->status) }}</span>
                    <span class="font-bold text-indigo-600">&#8377;{{ number_format($order->total, 2) }}</span>
                    <a href="{{ route('orders.show', $order->id) }}" class="text-indigo-600 hover:underline font-semibold text-sm">
                        View Details <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-6">
        {{ $orders->links() }}
    </div>
    @else
    <div class="text-center py-16">
        <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-600">No orders yet</h3>
        <p class="text-gray-400 mt-2">Start shopping to place your first order</p>
        <a href="{{ route('shop') }}" class="inline-block mt-4 bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition">
            Start Shopping
        </a>
    </div>
    @endif
</div>
@endsection
