<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $metrics = [
            'total_revenue' => Order::where('status', '!=', 'cancelled')->sum('total_amount'),
            'total_orders' => Order::count(),
            'pending_orders' => Order::whereIn('status', ['pending', 'confirmed', 'packing'])->count(),
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'low_stock_count' => Product::where('stock_quantity', '<=', 15)->count(),
            'categories_count' => Category::count(),
        ];

        $recentOrders = Order::with(['items', 'deliverySlot'])->latest()->take(6)->get();
        $lowStockProducts = Product::with('category')->where('stock_quantity', '<=', 15)->orderBy('stock_quantity')->take(5)->get();

        return view('admin.dashboard', compact('metrics', 'recentOrders', 'lowStockProducts'));
    }
}
