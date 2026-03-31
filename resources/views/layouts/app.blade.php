<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'SubhaApp'))</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        #heroSlider .slide { display: none; }
        #heroSlider .slide.active { display: block; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .product-card { transition: all 0.3s ease; }
        .dropdown-menu { display: none; }
        .dropdown:hover .dropdown-menu { display: block; }
        .filter-sidebar { position: sticky; top: 20px; }

        /* Slider Animations */
        @keyframes slideInUp {
            0% { opacity: 0; transform: translateY(80px); }
            60% { opacity: 1; transform: translateY(-10px); }
            80% { transform: translateY(5px); }
            100% { transform: translateY(0); }
        }
        @keyframes fadeInLeft {
            0% { opacity: 0; transform: translateX(-80px); }
            100% { opacity: 1; transform: translateX(0); }
        }
        @keyframes fadeInRight {
            0% { opacity: 0; transform: translateX(80px); }
            100% { opacity: 1; transform: translateX(0); }
        }
        @keyframes bounceIn {
            0% { opacity: 0; transform: scale(0.3); }
            50% { opacity: 1; transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); }
        }
        @keyframes zoomIn {
            0% { opacity: 0; transform: scale(0.5); }
            100% { opacity: 1; transform: scale(1); }
        }
        @keyframes fadeInDown {
            0% { opacity: 0; transform: translateY(-60px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 0 20px rgba(99, 102, 241, 0.5); }
            50% { box-shadow: 0 0 40px rgba(99, 102, 241, 0.8); }
        }
        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }
        @keyframes typewriter {
            from { width: 0; }
            to { width: 100%; }
        }
        @keyframes blink {
            50% { border-color: transparent; }
        }
        @keyframes slideInScale {
            0% { opacity: 0; transform: translateY(50px) scale(0.8); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes rotateIn {
            0% { opacity: 0; transform: rotate(-10deg) scale(0.8); }
            100% { opacity: 1; transform: rotate(0) scale(1); }
        }
        @keyframes floatUp {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .hero-slide .anim-title {
            opacity: 0;
            transform: translateY(80px);
        }
        .hero-slide .anim-desc {
            opacity: 0;
            transform: translateX(-80px);
        }
        .hero-slide .anim-btn {
            opacity: 0;
            transform: scale(0.3);
        }

        .hero-slide .anim-play.anim-title {
            animation: slideInUp 0.8s ease-out forwards;
        }
        .hero-slide .anim-play.anim-desc {
            animation: fadeInLeft 0.8s ease-out 0.3s forwards;
        }
        .hero-slide .anim-play.anim-btn {
            animation: bounceIn 0.8s ease-out 0.6s forwards;
            transition: all 0.3s ease;
        }
        .hero-slide .anim-play.anim-btn:hover {
            box-shadow: 0 0 30px rgba(99, 102, 241, 0.6);
            transform: scale(1.08);
        }

        /* Shimmer runs AFTER slideInUp completes (0.8s) */
        .hero-slide .anim-title.shimmer-text {
            background: linear-gradient(90deg, #fff 0%, #a5b4fc 25%, #fff 50%, #a5b4fc 75%, #fff 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: none;
        }
        .hero-slide .anim-play.anim-title.shimmer-text {
            animation: slideInUp 0.8s ease-out forwards;
        }
        .hero-slide .anim-play.anim-title.shimmer-text.shimmer-active {
            animation: shimmer 2s linear infinite;
        }

        /* Float runs AFTER bounceIn completes (1.4s) */
        .hero-slide .anim-btn.float-active {
            animation: floatUp 3s ease-in-out infinite !important;
        }

        .hero-slide.z-0 .anim-title,
        .hero-slide.z-0 .anim-desc,
        .hero-slide.z-0 .anim-btn {
            opacity: 0 !important;
            animation: none !important;
        }

        .float-anim { animation: floatUp 3s ease-in-out infinite; }

        /* Toast Alert Animations */
        @keyframes toastSlideIn {
            0% { opacity: 0; transform: translateX(100%); }
            100% { opacity: 1; transform: translateX(0); }
        }
        @keyframes toastSlideOut {
            0% { opacity: 1; transform: translateX(0); }
            100% { opacity: 0; transform: translateX(100%); }
        }
        .toast-alert {
            animation: toastSlideIn 0.4s ease-out forwards;
        }
        .toast-alert.toast-hide {
            animation: toastSlideOut 0.4s ease-in forwards;
        }

        /* ===== SLIDER TEXT ANIMATIONS ===== */
        /* Entry keyframes - ONLY transform, NOT opacity */
        @keyframes slideInUp {
            0% { transform: translateY(80px); }
            60% { transform: translateY(-10px); }
            80% { transform: translateY(5px); }
            100% { transform: translateY(0); }
        }
        @keyframes fadeInLeft {
            0% { transform: translateX(-80px); }
            100% { transform: translateX(0); }
        }
        @keyframes bounceIn {
            0% { transform: scale(0.3); }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); }
        }
        @keyframes shimmerBg {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }
        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 20px rgba(99, 102, 241, 0.4); }
            50% { box-shadow: 0 0 40px rgba(99, 102, 241, 0.8); }
        }
        @keyframes floatBtn {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        /* Base state - hidden */
        .hero-slide .anim-title,
        .hero-slide .anim-desc,
        .hero-slide .anim-btn {
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        /* Visible state - text appears, then animates */
        .hero-slide .anim-play.anim-title {
            opacity: 1;
            animation: slideInUp 0.8s ease-out forwards;
            background: linear-gradient(90deg, #fff 0%, #c7d2fe 30%, #fff 50%, #c7d2fe 70%, #fff 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: slideInUp 0.8s ease-out forwards, shimmerBg 3s linear 1s infinite;
        }
        .hero-slide .anim-play.anim-desc {
            opacity: 1;
            animation: fadeInLeft 0.8s ease-out 0.3s forwards;
        }
        .hero-slide .anim-play.anim-btn {
            opacity: 1;
            animation: bounceIn 0.8s ease-out 0.6s forwards, floatBtn 3s ease-in-out 1.5s infinite, pulse 2s ease-in-out 1.5s infinite;
        }
        .hero-slide .anim-play.anim-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 0 50px rgba(99, 102, 241, 0.9);
        }

        /* Hidden slide - force hide */
        .hero-slide.z-0 .anim-title,
        .hero-slide.z-0 .anim-desc,
        .hero-slide.z-0 .anim-btn {
            opacity: 0 !important;
            animation: none !important;
            transform: none !important;
        }
        @keyframes toastSlideOut {
            0% { opacity: 1; transform: translateX(0); }
            100% { opacity: 0; transform: translateX(100%); }
        }
        .toast-alert {
            animation: toastSlideIn 0.4s ease-out forwards;
        }
        .toast-alert.toast-hide {
            animation: toastSlideOut 0.4s ease-in forwards;
        }

        /* Marquee Scrolling Text */
        @keyframes marqueeScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .marquee-track {
            display: flex;
            width: max-content;
            animation: marqueeScroll 30s linear infinite;
        }
        .marquee-track:hover {
            animation-play-state: paused;
        }
        .marquee-content {
            display: flex;
            align-items: center;
        }

        /* Category Marquee */
        @keyframes categoryScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .category-marquee-track {
            display: flex;
            width: max-content;
            animation: categoryScroll 25s linear infinite;
        }
        .category-marquee-track:hover {
            animation-play-state: paused;
        }
        .category-marquee-content {
            display: flex;
            align-items: center;
        }

        /* Home Category Marquee */
        @keyframes homeCatScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .home-cat-marquee-track {
            display: flex;
            width: max-content;
            animation: homeCatScroll 20s linear infinite;
        }
        .home-cat-marquee-track:hover {
            animation-play-state: paused;
        }
        .home-cat-marquee-content {
            display: flex;
            align-items: flex-start;
        }
        .home-cat-item {
            width: 160px;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    @include('layouts.header')

    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Toast Alerts - Bottom Right -->
    <div id="toastContainer" class="fixed bottom-6 right-6 z-50 space-y-3 max-w-sm">
        @if(session('success'))
        <div class="toast-alert bg-green-500 text-white px-5 py-3 rounded-xl shadow-2xl flex items-center gap-3">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
        @endif
        @if(session('error'))
        <div class="toast-alert bg-red-500 text-white px-5 py-3 rounded-xl shadow-2xl flex items-center gap-3">
            <i class="fas fa-exclamation-circle text-xl"></i>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
        @endif
    </div>

    @include('layouts.footer')

    <script>
        function toggleDropdown(id) {
            document.getElementById(id).classList.toggle('hidden');
        }

        function swapToFallbackImage(element) {
            if (!element || element.dataset.fallbackApplied === 'true') {
                return;
            }

            var fallbackSrc = element.dataset.fallbackSrc;
            if (!fallbackSrc) {
                return;
            }

            element.dataset.fallbackApplied = 'true';
            element.src = fallbackSrc;
        }

        document.addEventListener('click', function(e) {
            document.querySelectorAll('.user-dropdown').forEach(function(el) {
                if (!el.contains(e.target)) {
                    el.querySelector('.dropdown-content').classList.add('hidden');
                }
            });
        });

        // Auto-hide toast alerts after 2 seconds
        document.querySelectorAll('#toastContainer .toast-alert').forEach(function(toast) {
            setTimeout(function() {
                toast.classList.add('toast-hide');
                setTimeout(function() { toast.remove(); }, 400);
            }, 2000);
        });
    </script>
    @stack('scripts')
</body>
</html>
