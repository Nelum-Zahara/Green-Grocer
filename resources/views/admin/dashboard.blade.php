@extends('layouts.admin')

@section('admin_content')
<div class="space-y-8">
    
    <!-- Welcome Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-stone-900">Operations Control Center</h1>
            <p class="text-xs text-stone-500 mt-1">Real-time overview of orders, inventory stock levels, and revenue.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.products.create') }}" class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-1.5">
                <span>➕</span> Add New Produce
            </a>
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 bg-white border border-stone-200 hover:bg-stone-50 text-stone-800 rounded-xl text-xs font-bold transition shadow-xs">
                View All Orders
            </a>
        </div>
    </div>

    <!-- Metrics Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
            <div class="flex items-center justify-between text-stone-400 text-xs font-semibold mb-2">
                <span>Gross Revenue</span>
                <span>💰</span>
            </div>
            <span class="text-2xl font-extrabold text-stone-900">${{ number_format($metrics['total_revenue'], 2) }}</span>
            <span class="text-[10px] text-emerald-600 block mt-1 font-medium">Delivered & confirmed orders</span>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
            <div class="flex items-center justify-between text-stone-400 text-xs font-semibold mb-2">
                <span>Total Orders</span>
                <span>📦</span>
            </div>
            <span class="text-2xl font-extrabold text-stone-900">{{ $metrics['total_orders'] }}</span>
            <span class="text-[10px] text-stone-500 block mt-1 font-medium">{{ $metrics['pending_orders'] }} awaiting fulfillment</span>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
            <div class="flex items-center justify-between text-stone-400 text-xs font-semibold mb-2">
                <span>Catalog Items</span>
                <span>🥦</span>
            </div>
            <span class="text-2xl font-extrabold text-stone-900">{{ $metrics['active_products'] }}</span>
            <span class="text-[10px] text-stone-500 block mt-1 font-medium">Across {{ $metrics['categories_count'] }} categories</span>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
            <div class="flex items-center justify-between text-stone-400 text-xs font-semibold mb-2">
                <span>Stock Alerts</span>
                <span>⚠️</span>
            </div>
            <span class="text-2xl font-extrabold {{ $metrics['low_stock_count'] > 0 ? 'text-amber-600' : 'text-stone-900' }}">
                {{ $metrics['low_stock_count'] }}
            </span>
            <span class="text-[10px] text-stone-500 block mt-1 font-medium">Items low or out of stock</span>
        </div>
    </div>

    <!-- Two-Column Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <!-- Left: Recent Orders (2 cols) -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-stone-200 p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-stone-100">
                <h2 class="font-display text-lg font-bold text-stone-900">Recent Customer Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-emerald-700 hover:underline">
                    View All →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-stone-400 uppercase tracking-wider font-semibold border-b border-stone-100">
                        <tr>
                            <th class="pb-3 px-2">Order #</th>
                            <th class="pb-3 px-2">Customer</th>
                            <th class="pb-3 px-2">Scheduled</th>
                            <th class="pb-3 px-2">Total</th>
                            <th class="pb-3 px-2">Status</th>
                            <th class="pb-3 px-2 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-stone-50/70 transition">
                                <td class="py-3 px-2 font-mono font-bold text-stone-900">
                                    {{ $order->order_number }}
                                </td>
                                <td class="py-3 px-2">
                                    <strong class="text-stone-800 block">{{ $order->customer_name }}</strong>
                                    <span class="text-[10px] text-stone-400">{{ $order->city }}</span>
                                </td>
                                <td class="py-3 px-2 text-stone-600">
                                    {{ $order->delivery_date->format('M d') }}
                                    <span class="block text-[10px] text-stone-400">{{ $order->deliverySlot?->name ?? 'Standard' }}</span>
                                </td>
                                <td class="py-3 px-2 font-bold text-stone-900">
                                    ${{ number_format($order->total_amount, 2) }}
                                </td>
                                <td class="py-3 px-2">
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-stone-100 text-stone-700">
                                        {{ str_replace('_', ' ', $order->status) }}
                                    </span>
                                </td>
                                <td class="py-3 px-2 text-right">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-emerald-700 hover:underline font-bold text-xs">
                                        Inspect
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-stone-400">No orders placed yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right: Low Stock Alerts (1 col) -->
        <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-stone-100">
                <h2 class="font-display text-lg font-bold text-stone-900 flex items-center gap-2">
                    <span>⚠️</span>
                    <span>Low Stock Produce</span>
                </h2>
                <a href="{{ route('admin.products.index', ['stock_status' => 'low']) }}" class="text-xs font-bold text-emerald-700 hover:underline">
                    Filter
                </a>
            </div>

            <div class="space-y-3">
                @forelse($lowStockProducts as $prod)
                    <div class="p-3 rounded-2xl bg-stone-50 border border-stone-200 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-3">
                            <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" class="w-10 h-10 rounded-lg object-cover">
                            <div>
                                <strong class="text-stone-900 block truncate max-w-[120px]">{{ $prod->name }}</strong>
                                <span class="text-stone-400 text-[10px]">{{ $prod->category->name }}</span>
                            </div>
                        </div>

                        <div class="text-right">
                            <span class="font-extrabold text-amber-700 block">
                                {{ (int)$prod->stock_quantity }} {{ $prod->unit_type }}s
                            </span>
                            <a href="{{ route('admin.products.edit', $prod->id) }}" class="text-[10px] text-emerald-700 hover:underline font-bold">
                                Restock →
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 text-stone-400 text-xs">
                        ✓ All organic produce is healthy in stock!
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection

