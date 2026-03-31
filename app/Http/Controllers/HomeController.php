<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::where('status', true)->orderBy('sort_order')->get();
        $categories = Category::where('status', true)->whereNull('parent_id')->with('products')->orderBy('sort_order')->get();
        $featuredProducts = Product::where('status', true)->where('is_featured', true)->latest()->take(8)->get();
        $trendingProducts = Product::where('status', true)->where('is_trending', true)->latest()->take(8)->get();
        $latestProducts = Product::where('status', true)->latest()->take(8)->get();

        return view('home', compact('banners', 'categories', 'featuredProducts', 'trendingProducts', 'latestProducts'));
    }
}
