@extends('layouts.app')
@section('title', 'Search: ' . $query . ' - SubhaApp')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Search Results</h1>
    <p class="text-gray-500 mb-8">{{ $products->total() }} results for "{{ $query }}"</p>

    @if($products->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
    <div class="mt-8">
        {{ $products->links() }}
    </div>
    @else
    <div class="text-center py-16">
        <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-600">No products found</h3>
        <p class="text-gray-400 mt-2">Try different keywords</p>
        <a href="{{ route('shop') }}" class="inline-block mt-4 bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
            Browse All Products
        </a>
    </div>
    @endif
</div>
@endsection
