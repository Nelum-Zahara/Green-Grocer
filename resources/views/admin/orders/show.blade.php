@extends('layouts.admin')

@section('admin_content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <!-- Top Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-stone-500 hover:text-emerald-700 transition flex items-center gap-1 mb-1">
                <span>←</span> Back to All Orders
            </a>
            <div class="flex items-center gap-3">
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-stone-900">
                    Order #{{ $order->order_number }}
                </h1>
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
                <span class="px-3 py-1 rounded-full text-xs font-bold border uppercase {{ $badgeColors[$order->status] ?? 'bg-stone-100 text-stone-800' }}">
                    {{ str_replace('_', ' ', $order->status) }}
                </span>
            </div>
            <p class="text-xs text-stone-500 mt-1">Placed on {{ $order->created_at->format('M d, Y • h:i A') }}</p>
        </div>

        <!-- Quick Status Form -->
        <div class="bg-white p-3 rounded-2xl border border-stone-200 shadow-xs flex items-center gap-2">
            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="flex items-center gap-2">
                @csrf
                <label class="text-[11px] font-bold text-stone-500">Pipeline:</label>
                <select name="status" class="text-xs bg-stone-50 border border-stone-200 rounded-lg px-2.5 py-1.5 font-bold text-stone-800 focus:outline-none focus:border-emerald-600">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="packing" {{ $order->status == 'packing' ? 'selected' : '' }}>Packing</option>
                    <option value="out_for_delivery" {{ $order->status == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white font-bold px-3 py-1.5 rounded-lg text-xs transition">
                    Save Status
                </button>
            </form>
        </div>
    </div>

    <!-- Two-Column Information Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Customer Info -->
        <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-xs text-xs space-y-3">
            <h2 class="font-display text-base font-bold text-stone-900 pb-2 border-b border-stone-100 flex items-center gap-2">
                <span>👤</span> Customer Details
            </h2>

            <div class="grid grid-cols-2 gap-2">
                <div>
                    <span class="text-stone-400 block font-medium">Customer Name</span>
                    <strong class="text-stone-900 text-sm">{{ $order->customer_name }}</strong>
                </div>
                <div>
                    <span class="text-stone-400 block font-medium">Phone Number</span>
                    <strong class="text-stone-900 text-sm">{{ $order->customer_phone }}</strong>
                </div>
                <div class="col-span-2">
                    <span class="text-stone-400 block font-medium">Email Address</span>
                    <strong class="text-stone-900">{{ $order->customer_email }}</strong>
                </div>
            </div>
        </div>

        <!-- Delivery & Timing -->
        <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-xs text-xs space-y-3">
            <h2 class="font-display text-base font-bold text-stone-900 pb-2 border-b border-stone-100 flex items-center gap-2">
                <span>🚚</span> Delivery Logistics
            </h2>

            <div>
                <span class="text-stone-400 block font-medium">Drop Address</span>
                <strong class="text-stone-900 text-sm block">{{ $order->delivery_address }}, {{ $order->city }}</strong>
            </div>

            <div class="grid grid-cols-2 gap-2 pt-1">
                <div>
                    <span class="text-stone-400 block font-medium">Scheduled Date</span>
                    <strong class="text-stone-900">{{ $order->delivery_date->format('l, M d, Y') }}</strong>
                </div>
                <div>
                    <span class="text-stone-400 block font-medium">Time Window</span>
                    <strong class="text-emerald-700">{{ $order->deliverySlot?->name ?? 'Standard Window' }}</strong>
                </div>
            </div>

            @if($order->delivery_notes)
                <div class="bg-amber-50 p-2.5 rounded-xl border border-amber-200 text-amber-900 mt-2">
                    <strong class="block text-[10px] uppercase font-bold">Special Driver Instructions:</strong>
                    "{{ $order->delivery_notes }}"
                </div>
            @endif
        </div>

    </div>

    <!-- Packing Items Table -->
    <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-xs">
        <h2 class="font-display text-base font-bold text-stone-900 mb-4 pb-2 border-b border-stone-100 flex items-center justify-between">
            <span>📦 Packing Checklist ({{ $order->items->count() }} items)</span>
            <button onclick="window.print()" class="text-xs text-stone-500 hover:text-stone-800 font-semibold flex items-center gap-1">
                <span>🖨️</span> Print Packing Slip
            </button>
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-stone-400 uppercase tracking-wider font-semibold border-b border-stone-100">
                    <tr>
                        <th class="py-2.5 px-3">Produce Item</th>
                        <th class="py-2.5 px-3">Farm Sourcing</th>
                        <th class="py-2.5 px-3">Unit Price</th>
                        <th class="py-2.5 px-3">Ordered Qty</th>
                        <th class="py-2.5 px-3 text-right">Line Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="py-3 px-3">
                                <strong class="text-stone-900 text-sm block">{{ $item->product_name }}</strong>
                                <span class="text-[10px] text-stone-400">SKU #PROD-{{ $item->product_id }}</span>
                            </td>
                            <td class="py-3 px-3 text-stone-600">
                                {{ $item->product?->farm_origin ?? 'Organic Partner' }}
                            </td>
                            <td class="py-3 px-3 text-stone-700 font-semibold">
                                ${{ number_format($item->unit_price, 2) }} / {{ $item->unit_type }}
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-1 bg-stone-100 font-bold text-stone-900 rounded-md">
                                    {{ $item->quantity }} {{ $item->unit_type }}s
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right font-extrabold text-stone-900 text-sm">
                                ${{ number_format($item->subtotal, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t border-stone-200 mt-6 pt-4 flex flex-col items-end text-xs space-y-1.5">
            <div class="flex justify-between w-64 text-stone-600">
                <span>Subtotal</span>
                <span>${{ number_format($order->subtotal, 2) }}</span>
            </div>
            <div class="flex justify-between w-64 text-stone-600">
                <span>Eco-Delivery</span>
                <span>{{ $order->delivery_fee == 0 ? 'FREE' : '$' . number_format($order->delivery_fee, 2) }}</span>
            </div>
            <div class="flex justify-between w-64 text-base font-extrabold text-stone-900 pt-2 border-t border-stone-100">
                <span>Total Due</span>
                <span class="text-emerald-800">${{ number_format($order->total_amount, 2) }}</span>
            </div>
            <div class="text-[10px] text-stone-400 pt-1">
                Payment: <strong class="uppercase text-stone-700">{{ $order->payment_method }} ({{ $order->payment_status }})</strong>
            </div>
        </div>
    </div>

</div>
@endsection

