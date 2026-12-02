@extends('layouts.admin')

@section('admin_content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-stone-900">Order Fulfillment Hub</h1>
            <p class="text-xs text-stone-500 mt-1">Manage farm orders, packing pipelines, and courier dispatches.</p>
        </div>
    </div>

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
            <span class="text-stone-400 text-xs font-medium block">Total Orders</span>
            <span class="text-2xl font-bold text-stone-900 mt-1 block">{{ $metrics['total_orders'] }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
            <span class="text-amber-600 text-xs font-medium block">Active Fulfillment</span>
            <span class="text-2xl font-bold text-amber-700 mt-1 block">{{ $metrics['pending_orders'] }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
            <span class="text-emerald-600 text-xs font-medium block">Delivered Fresh</span>
            <span class="text-2xl font-bold text-emerald-700 mt-1 block">{{ $metrics['delivered_orders'] }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
            <span class="text-stone-400 text-xs font-medium block">Gross Revenue</span>
            <span class="text-2xl font-bold text-stone-900 mt-1 block">${{ number_format($metrics['total_revenue'], 2) }}</span>
        </div>
    </div>

    <!-- Filter Tabs & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-3 rounded-2xl border border-stone-200 shadow-xs">
        <div class="flex items-center gap-1.5 overflow-x-auto text-xs font-semibold scrollbar-none">
            <a 
                href="{{ route('admin.orders.index') }}" 
                class="px-3 py-1.5 rounded-lg border transition {{ !request('status') ? 'bg-emerald-800 text-white border-emerald-800' : 'bg-stone-50 text-stone-700 hover:bg-stone-100 border-stone-200' }}"
            >
                All
            </a>
            @foreach(['pending' => 'Pending', 'confirmed' => 'Confirmed', 'packing' => 'Packing', 'out_for_delivery' => 'Out for Delivery', 'delivered' => 'Delivered'] as $st => $label)
                <a 
                    href="{{ route('admin.orders.index', ['status' => $st]) }}" 
                    class="px-3 py-1.5 rounded-lg border transition {{ request('status') === $st ? 'bg-emerald-800 text-white border-emerald-800' : 'bg-stone-50 text-stone-700 hover:bg-stone-100 border-stone-200' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex items-center gap-2">
            @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Search order ref or customer..." 
                class="text-xs bg-stone-50 border border-stone-200 rounded-lg px-3 py-1.5 text-stone-800 focus:outline-none focus:border-emerald-600"
            >
            <button type="submit" class="bg-stone-800 hover:bg-stone-900 text-white text-xs font-bold px-3 py-1.5 rounded-lg transition">
                Search
            </button>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-3xl border border-stone-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-stone-50 text-stone-500 uppercase tracking-wider font-semibold border-b border-stone-200">
                    <tr>
                        <th class="py-3.5 px-4">Order Ref</th>
                        <th class="py-3.5 px-4">Customer</th>
                        <th class="py-3.5 px-4">Slot & Date</th>
                        <th class="py-3.5 px-4">Items</th>
                        <th class="py-3.5 px-4">Amount</th>
                        <th class="py-3.5 px-4">Current Status</th>
                        <th class="py-3.5 px-4 text-right">Update Pipeline</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-stone-50/70 transition">
                            <td class="py-4 px-4 font-mono font-bold text-stone-900">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-emerald-700 hover:underline">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td class="py-4 px-4">
                                <strong class="text-stone-900 block">{{ $order->customer_name }}</strong>
                                <span class="text-stone-400 text-[10px]">{{ $order->customer_phone }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="font-medium text-stone-800 block">{{ $order->delivery_date->format('M d, Y') }}</span>
                                <span class="text-[10px] text-stone-500">{{ $order->deliverySlot?->name ?? 'Standard' }}</span>
                            </td>
                            <td class="py-4 px-4 font-medium text-stone-700">
                                {{ $order->items->count() }} items
                            </td>
                            <td class="py-4 px-4 font-bold text-stone-900">
                                ${{ number_format($order->total_amount, 2) }}
                                <span class="block text-[10px] uppercase font-normal text-stone-400">{{ $order->payment_method }}</span>
                            </td>
                            <td class="py-4 px-4">
                                @php
                                    $badgeColors = [
                                        'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
                                        'confirmed' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        'packing' => 'bg-purple-100 text-purple-800 border-purple-200',
                                        'out_for_delivery' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                                        'delivered' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                        'cancelled' => 'bg-rose-100 text-rose-800 border-rose-200',
                                    ];
                                @endphp
                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold border uppercase {{ $badgeColors[$order->status] ?? 'bg-stone-100 text-stone-800' }}">
                                    {{ str_replace('_', ' ', $order->status) }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-right">
                                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="inline-flex items-center gap-1">
                                    @csrf
                                    <select 
                                        name="status" 
                                        class="text-xs bg-stone-50 border border-stone-200 rounded-lg px-2 py-1 text-stone-800 focus:outline-none focus:border-emerald-600"
                                    >
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                        <option value="packing" {{ $order->status == 'packing' ? 'selected' : '' }}>Packing</option>
                                        <option value="out_for_delivery" {{ $order->status == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    <button type="submit" class="bg-stone-800 hover:bg-stone-900 text-white font-bold px-2.5 py-1 rounded-lg text-[10px] transition">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-stone-400">
                                No orders matching the selected filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-stone-200">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
