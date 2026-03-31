@extends('layouts.app')
@section('title', 'Checkout - SubhaApp')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Checkout</h1>

    <form action="{{ route('checkout.place') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Checkout Form -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Contact Info -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4"><i class="fas fa-user mr-2"></i>Contact Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                                class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                                class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('email') border-red-500 @enderror">
                            @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone *</label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required
                                class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('phone') border-red-500 @enderror">
                            @error('phone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4"><i class="fas fa-map-marker-alt mr-2"></i>Shipping Address</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Address *</label>
                            <textarea name="address" rows="3" required class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('address') border-red-500 @enderror">{{ old('address', auth()->user()->address) }}</textarea>
                            @error('address') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">City *</label>
                                <input type="text" name="city" value="{{ old('city') }}" required
                                    class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('city') border-red-500 @enderror">
                                @error('city') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">State *</label>
                                <input type="text" name="state" value="{{ old('state') }}" required
                                    class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('state') border-red-500 @enderror">
                                @error('state') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">ZIP Code *</label>
                                <input type="text" name="zip_code" value="{{ old('zip_code') }}" required
                                    class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('zip_code') border-red-500 @enderror">
                                @error('zip_code') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                                <input type="text" name="country" value="{{ old('country', 'India') }}"
                                    class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4"><i class="fas fa-credit-card mr-2"></i>Payment Method</h2>
                    <div class="space-y-3">
                        <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:border-indigo-500">
                            <input type="radio" name="payment_method" value="cod" checked class="text-indigo-600 focus:ring-indigo-500">
                            <span class="ml-3">
                                <span class="font-semibold text-gray-800">Cash on Delivery</span>
                                <span class="block text-sm text-gray-500">Pay when you receive your order</span>
                            </span>
                        </label>
                        <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:border-indigo-500">
                            <input type="radio" name="payment_method" value="online" class="text-indigo-600 focus:ring-indigo-500">
                            <span class="ml-3">
                                <span class="font-semibold text-gray-800">Online Payment</span>
                                <span class="block text-sm text-gray-500">Pay securely online (Coming Soon)</span>
                            </span>
                        </label>
                    </div>
                </div>

                <!-- Notes -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4"><i class="fas fa-sticky-note mr-2"></i>Order Notes (Optional)</h2>
                    <textarea name="notes" rows="3" placeholder="Any special instructions for your order..." class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Order Summary -->
            <div>
                <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Order Summary</h2>
                    <div class="space-y-3 mb-4">
@foreach($items as $item)
<div class="flex justify-between text-sm">
    <span class="text-gray-600 truncate flex-1 mr-2">{{ $item->product ? $item->product->name : 'Deleted Product' }} x {{ $item->quantity }}</span>
    <span class="font-semibold whitespace-nowrap">&#8377;{{ number_format($item->price * $item->quantity, 2) }}</span>
</div>
@endforeach
                    </div>
                    <hr class="my-4">
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold">&#8377;{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Shipping</span>
                            <span class="font-semibold">{{ $shipping == 0 ? 'Free' : '&#8377;' . number_format($shipping, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tax (GST 18%)</span>
                            <span class="font-semibold">&#8377;{{ number_format($tax, 2) }}</span>
                        </div>
                        <hr class="my-2">
                        <div class="flex justify-between text-lg">
                            <span class="font-bold text-gray-800">Total</span>
                            <span class="font-bold text-indigo-600">&#8377;{{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition mt-6">
                        <i class="fas fa-lock mr-2"></i> Place Order
                    </button>
                    <a href="{{ route('cart.index') }}" class="block text-center text-indigo-600 mt-3 hover:underline text-sm">
                        Back to Cart
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
