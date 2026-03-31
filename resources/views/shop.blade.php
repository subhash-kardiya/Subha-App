@extends('layouts.app')
@section('title', 'Shop - SubhaApp')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row gap-8">
        <!-- Sidebar Filters -->
        <div class="w-full md:w-64 flex-shrink-0">
            <div class="filter-sidebar bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Filters</h3>

                <form action="{{ route('shop') }}" method="GET" id="filterForm">
                    <!-- Categories -->
                    <div class="mb-6">
                        <h4 class="font-semibold text-gray-700 mb-3">Categories</h4>
                        <div class="space-y-2">
                            @foreach($categories as $category)
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="category" value="{{ $category->slug }}"
                                    {{ request('category') == $category->slug ? 'checked' : '' }}
                                    class="text-indigo-600 focus:ring-indigo-500" onchange="this.form.submit()">
                                <span class="ml-2 text-gray-600">{{ $category->name }}</span>
                            </label>
                            @endforeach
                        </div>
                        @if(request('category'))
                        <a href="{{ route('shop') }}" class="text-sm text-indigo-600 hover:underline mt-2 inline-block">
                            Clear filter
                        </a>
                        @endif
                    </div>

                    <!-- Price Range -->
                    <div class="mb-6">
                        <h4 class="font-semibold text-gray-700 mb-3">Price Range</h4>
                        <div class="flex gap-2">
                            <input type="number" name="min_price" placeholder="Min" value="{{ request('min_price') }}"
                                class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <input type="number" name="max_price" placeholder="Max" value="{{ request('max_price') }}"
                                class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>

                    <!-- Brands -->
                    @if($brands->count() > 0)
                    <div class="mb-6">
                        <h4 class="font-semibold text-gray-700 mb-3">Brands</h4>
                        <div class="space-y-2 max-h-48 overflow-y-auto">
                            @foreach($brands as $brand)
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="brand" value="{{ $brand }}"
                                    {{ request('brand') == $brand ? 'checked' : '' }}
                                    class="text-indigo-600 focus:ring-indigo-500" onchange="this.form.submit()">
                                <span class="ml-2 text-gray-600">{{ $brand }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg font-semibold hover:bg-indigo-700 transition">
                        Apply Filters
                    </button>
                </form>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="flex-1">
            <div class="flex justify-between items-center mb-6">
                <p class="text-gray-600">
                    Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products
                </p>
                <select onchange="window.location.href = this.value" class="border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="{{ route('shop', array_merge(request()->query(), ['sort' => 'latest'])) }}" {{ request('sort') == 'latest' || !request('sort') ? 'selected' : '' }}>Latest</option>
                    <option value="{{ route('shop', array_merge(request()->query(), ['sort' => 'price_low'])) }}" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="{{ route('shop', array_merge(request()->query(), ['sort' => 'price_high'])) }}" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="{{ route('shop', array_merge(request()->query(), ['sort' => 'oldest'])) }}" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                </select>
            </div>

            @if($products->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
            <div class="mt-8">
                {{ $products->links() }}
            </div>
            @else
            <div class="text-center py-16">
                <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600">No products found</h3>
                <p class="text-gray-400 mt-2">Try adjusting your filters</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
