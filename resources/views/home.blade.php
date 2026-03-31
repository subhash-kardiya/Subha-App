@extends('layouts.app')
@section('title', 'SubhaApp - Your One Stop Shop')

@section('content')
<!-- Hero Slider Full Screen -->
@if($banners->count() > 0)
<section class="relative w-full overflow-hidden" style="height: 80vh;" id="heroSection">
    @foreach($banners as $index => $banner)
    <div class="hero-slide absolute inset-0 w-full h-full transition-opacity duration-700 {{ $index === 0 ? 'z-10' : 'z-0 opacity-0' }}" data-index="{{ $index }}">
        <div class="w-full h-full relative overflow-hidden">
            <img src="{{ $banner->image_url }}" data-fallback-src="{{ $banner->image_fallback_url }}" onerror="swapToFallbackImage(this)" alt="{{ $banner->title }}" loading="lazy" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black bg-opacity-50"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="text-center text-white px-6 max-w-3xl">
                    <h1 class="anim-title {{ $index === 0 ? 'anim-play' : '' }} text-4xl md:text-6xl font-bold mb-4 drop-shadow-lg">{{ $banner->title }}</h1>
                    @if($banner->description)
                    <p class="anim-desc {{ $index === 0 ? 'anim-play' : '' }} text-lg md:text-2xl mb-8 text-gray-200 drop-shadow">{{ $banner->description }}</p>
                    @endif
                    @if($banner->link)
                    <a href="{{ $banner->link }}" class="anim-btn {{ $index === 0 ? 'anim-play' : '' }} inline-block bg-indigo-600 text-white px-10 py-4 rounded-full text-lg font-semibold hover:bg-indigo-700 shadow-lg">
                        Shop Now <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach

    @if($banners->count() > 1)
    <!-- Navigation Arrows -->
    <button onclick="heroSlider.prev()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white bg-opacity-30 hover:bg-opacity-60 text-white w-12 h-12 rounded-full flex items-center justify-center transition z-20">
        <i class="fas fa-chevron-left text-xl"></i>
    </button>
    <button onclick="heroSlider.next()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white bg-opacity-30 hover:bg-opacity-60 text-white w-12 h-12 rounded-full flex items-center justify-center transition z-20">
        <i class="fas fa-chevron-right text-xl"></i>
    </button>

    <!-- Dots -->
    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex space-x-3 z-20" id="heroDots">
        @foreach($banners as $index => $banner)
        <button onclick="heroSlider.goTo({{ $index }})" class="hero-dot w-4 h-4 rounded-full transition {{ $index === 0 ? 'bg-white' : 'bg-white bg-opacity-40' }}" data-index="{{ $index }}"></button>
        @endforeach
    </div>
    @endif
</section>
@endif

<!-- Categories Section -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-gray-800">Shop by Category</h2>
            <p class="text-gray-500 mt-2">Browse our wide range of categories</p>
        </div>
        <div class="overflow-hidden">
            <div class="home-cat-marquee-track">
                <div class="home-cat-marquee-content">
                    @foreach($categories as $category)
                    <a href="{{ route('shop', ['category' => $category->slug]) }}" class="home-cat-item group text-center p-6 bg-gray-50 rounded-xl hover:bg-indigo-50 hover:shadow-lg transition mx-3 flex-shrink-0">
                        <div class="w-20 h-20 mx-auto mb-3 rounded-full overflow-hidden">
                            <img src="{{ $category->image_url }}" data-fallback-src="{{ $category->image_fallback_url }}" onerror="swapToFallbackImage(this)" alt="{{ $category->name }}" loading="lazy" class="w-full h-full object-cover">
                        </div>
                        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600 whitespace-nowrap">{{ $category->name }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ $category->products->count() }} Products</p>
                    </a>
                    @endforeach
                </div>
                <div class="home-cat-marquee-content" aria-hidden="true">
                    @foreach($categories as $category)
                    <a href="{{ route('shop', ['category' => $category->slug]) }}" class="home-cat-item group text-center p-6 bg-gray-50 rounded-xl hover:bg-indigo-50 hover:shadow-lg transition mx-3 flex-shrink-0">
                        <div class="w-20 h-20 mx-auto mb-3 rounded-full overflow-hidden">
                            <img src="{{ $category->image_url }}" data-fallback-src="{{ $category->image_fallback_url }}" onerror="swapToFallbackImage(this)" alt="{{ $category->name }}" loading="lazy" class="w-full h-full object-cover">
                        </div>
                        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600 whitespace-nowrap">{{ $category->name }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ $category->products->count() }} Products</p>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
@if($featuredProducts->count() > 0)
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Featured Products</h2>
                <p class="text-gray-500 mt-1">Handpicked products just for you</p>
            </div>
            <a href="{{ route('shop') }}" class="text-indigo-600 font-semibold hover:underline">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Trending Products -->
@if($trendingProducts->count() > 0)
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Trending Now</h2>
                <p class="text-gray-500 mt-1">Most popular products this week</p>
            </div>
            <a href="{{ route('shop') }}" class="text-indigo-600 font-semibold hover:underline">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($trendingProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Latest Products -->
@if($latestProducts->count() > 0)
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">New Arrivals</h2>
                <p class="text-gray-500 mt-1">Check out our latest products</p>
            </div>
            <a href="{{ route('shop') }}" class="text-indigo-600 font-semibold hover:underline">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($latestProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

@push('scripts')
<script>
    var heroSlider = {
        slides: document.querySelectorAll('.hero-slide'),
        dots: document.querySelectorAll('.hero-dot'),
        current: 0,
        timer: null,

        activateSlide: function(index) {
            var slide = this.slides[index];
            // Remove anim-play, force reflow
            slide.querySelectorAll('.anim-title, .anim-desc, .anim-btn').forEach(function(el) {
                el.classList.remove('anim-play');
                void el.offsetWidth;
            });
            // Show slide
            slide.classList.remove('z-0', 'opacity-0');
            slide.classList.add('z-10');
            // Trigger animations
            slide.querySelectorAll('.anim-title, .anim-desc, .anim-btn').forEach(function(el) {
                el.classList.add('anim-play');
            });
        },

        deactivateSlide: function(index) {
            var slide = this.slides[index];
            slide.classList.remove('z-10');
            slide.classList.add('z-0', 'opacity-0');
            slide.querySelectorAll('.anim-title, .anim-desc, .anim-btn').forEach(function(el) {
                el.classList.remove('anim-play');
            });
        },

        goTo: function(index) {
            if (index === this.current || index >= this.slides.length) return;
            this.deactivateSlide(this.current);
            this.activateSlide(index);
            if (this.dots.length) {
                this.dots[this.current].classList.remove('bg-white');
                this.dots[this.current].classList.add('bg-opacity-40');
                this.dots[index].classList.add('bg-white');
                this.dots[index].classList.remove('bg-opacity-40');
            }
            this.current = index;
            this.resetTimer();
        },

        next: function() {
            this.goTo((this.current + 1) % this.slides.length);
        },

        prev: function() {
            this.goTo((this.current - 1 + this.slides.length) % this.slides.length);
        },

        resetTimer: function() {
            if (this.timer) clearInterval(this.timer);
            this.timer = setInterval(this.next.bind(this), 5000);
        }
    };

    if (heroSlider.slides.length > 1) {
        heroSlider.resetTimer();
    }
</script>
@endpush
@endsection
