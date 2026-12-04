<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $todayRevenue = Order::whereDate('created_at', Carbon::today())->sum('total_price');
        $todayOrders = Order::whereDate('created_at', Carbon::today())->count();
        $totalProducts = Product::count();
        $lowStockProducts = Product::with('category')->where('stock', '<=', 5)->get();
        $recentOrders = Order::with('user', 'items.product')->latest()->take(5)->get();

        return view('dashboard', compact(
            'todayRevenue',
            'todayOrders',
            'totalProducts',
            'lowStockProducts',
            'recentOrders'
        ));
    }
}