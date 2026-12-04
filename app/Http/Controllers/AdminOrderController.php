<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    /**
     * Admin order management dashboard.
     */
    public function index(Request $request): View
    {
        $query = Order::with(['items', 'deliverySlot'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        $metrics = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::whereIn('status', ['pending', 'confirmed', 'packing'])->count(),
            'out_orders' => Order::where('status', 'out_for_delivery')->count(),
            'delivered_orders' => Order::where('status', 'delivered')->count(),
            'total_revenue' => Order::where('status', '!=', 'cancelled')->sum('total_amount'),
        ];

        return view('admin.orders.index', compact('orders', 'metrics'));
    }

    /**
     * View detailed order packing & delivery slip.
     */
    public function show(Order $order): View
    {
        $order->load(['items.product', 'deliverySlot']);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status from admin dispatch.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,packing,out_for_delivery,delivered,cancelled',
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', "Order #{$order->order_number} status updated to " . ucfirst(str_replace('_', ' ', $validated['status'])));
    }
}
