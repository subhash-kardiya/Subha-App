<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),
            'totalUsers' => User::where('is_admin', false)->count(),
            'totalRevenue' => Order::where('payment_status', 'paid')->sum('total'),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'totalCategories' => Category::count(),
        ];

        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $latestProducts = Product::with('category')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'latestProducts'));
    }

    public function chartData()
    {
        $revenueData = [];
        $orderData = [];
        $labels = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('D');
            $revenueData[] = (float) Order::whereDate('created_at', $date)
                ->where('payment_status', 'paid')
                ->sum('total');
            $orderData[] = Order::whereDate('created_at', $date)->count();
        }

        $statusCounts = [
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        $categoryProducts = Category::withCount('products')->orderBy('products_count', 'desc')->take(8)->get();

        return response()->json([
            'labels' => $labels,
            'revenue' => $revenueData,
            'orders' => $orderData,
            'statusCounts' => $statusCounts,
            'categoryLabels' => $categoryProducts->pluck('name'),
            'categoryCounts' => $categoryProducts->pluck('products_count'),
        ]);
    }
}
