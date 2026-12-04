@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 lg:px-8 py-10">
    <div class="max-w-3xl mx-auto">
        
        <!-- Confirmation Hero -->
        <div class="text-center mb-10 bg-white rounded-3xl border border-stone-200 p-8 shadow-xs">
            @if($order->status === 'cancelled')
                <div class="w-16 h-16 rounded-full bg-rose-100 text-rose-700 text-2xl flex items-center justify-center mx-auto mb-4">
                    ✕
                </div>
                <span class="text-xs font-bold uppercase tracking-wider text-rose-700 bg-rose-50 px-3 py-1 rounded-full border border-rose-200">
                    Order Cancelled
                </span>
                <h1 class="font-display text-3xl font-bold text-stone-900 mt-3 mb-2">
                    Order Cancelled
                </h1>
                <p class="text-sm text-stone-600 max-w-md mx-auto">
                    This order has been cancelled and will not be dispatched. Contact our support team if you need assistance.
                </p>
            @else
                <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-700 text-2xl flex items-center justify-center mx-auto mb-4">
                    🌿
                </div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-100">
                    Order Confirmed
                </span>
                <h1 class="font-display text-3xl font-bold text-stone-900 mt-3 mb-2">
                    Thank You, {{ $order->customer_name }}!
                </h1>
                <p class="text-sm text-stone-600 max-w-md mx-auto">
                    We've notified our organic farm partners. Your fresh harvest is being prepared for doorstep delivery.
                </p>
            @endif

            <div class="mt-6 inline-flex flex-wrap items-center justify-center gap-4 bg-stone-50 border border-stone-200 px-6 py-3 rounded-2xl text-xs">
                <div>
                    <span class="text-stone-400 block">Order Number</span>
                    <strong class="text-stone-900 font-mono text-sm">{{ $order->order_number }}</strong>
                </div>
                <div class="w-px h-6 bg-stone-200 hidden sm:block"></div>
                <div>
                    <span class="text-stone-400 block">Scheduled Date</span>
                    <strong class="text-stone-900 text-sm">{{ $order->delivery_date->format('M d, Y') }}</strong>
                </div>
                <div class="w-px h-6 bg-stone-200 hidden sm:block"></div>
                <div>
                    <span class="text-stone-400 block">Delivery Window</span>
                    <strong class="text-emerald-700 text-sm">{{ $order->deliverySlot?->name ?? 'Standard Slot' }}</strong>
                </div>
            </div>
        </div>

        <!-- Live Delivery Status Timeline -->
        <div class="bg-white rounded-3xl border border-stone-200 p-6 lg:p-8 shadow-xs mb-8">
            <h2 class="font-display text-lg font-bold text-stone-900 mb-6 flex items-center gap-2">
                <span>🚚</span>
                <span>Live Harvest & Delivery Status</span>
            </h2>

            @if($order->status === 'cancelled')
                <div class="bg-rose-50 rounded-2xl p-4 border border-rose-200 text-xs flex items-start gap-3">
                    <span class="text-xl">⚠️</span>
                    <div>
                        <strong class="text-rose-950 block text-xs">Current Milestone: Cancelled</strong>
                        <p class="text-rose-800 mt-0.5">This order was cancelled and removed from the delivery schedule.</p>
                    </div>
                </div>
            @else
                @php
                    $statusOrder = ['pending', 'confirmed', 'packing', 'out_for_delivery', 'delivered'];
                    $currentIdx = array_search($order->status, $statusOrder);
                    if ($currentIdx === false) $currentIdx = 0;
                @endphp

                <div class="relative">
                    <div class="overflow-hidden mb-6">
                        <div class="grid grid-cols-5 gap-2 text-center">
                            @foreach($statusOrder as $idx => $st)
                                @php
                                    $isCompleted = $idx <= $currentIdx;
                                    $isCurrent = $idx === $currentIdx;
                                @endphp
                                <div class="flex flex-col items-center">
                                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold mb-2 transition {{ $isCurrent ? 'bg-emerald-600 text-white ring-4 ring-emerald-100' : ($isCompleted ? 'bg-emerald-700 text-white' : 'bg-stone-100 text-stone-400') }}">
                                        @if($isCompleted && !$isCurrent)
                                            ✓
                                        @else
                                            {{ $idx + 1 }}
                                        @endif
                                    </div>
                                    <span class="text-[11px] font-bold {{ $isCurrent ? 'text-emerald-800' : ($isCompleted ? 'text-stone-800' : 'text-stone-400') }}">
                                        {{ $statuses[$st]['label'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-emerald-50 rounded-2xl p-4 border border-emerald-100 text-xs flex items-start gap-3">
                        <span class="text-xl">ℹ️</span>
                        <div>
                            <strong class="text-emerald-950 block text-xs">Current Milestone: {{ $statuses[$order->status]['label'] ?? ucfirst($order->status) }}</strong>
                            <p class="text-emerald-800 mt-0.5">{{ $statuses[$order->status]['desc'] ?? 'Your delivery is being handled with care.' }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Order Items Breakdown -->
        <div class="bg-white rounded-3xl border border-stone-200 p-6 lg:p-8 shadow-xs mb-8">
            <h2 class="font-display text-lg font-bold text-stone-900 mb-4 pb-3 border-b border-stone-100">
                Produce & Essentials in This Delivery
            </h2>

            <div class="divide-y divide-stone-100">
                @foreach($order->items as $item)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-bold text-stone-900 block text-sm">{{ $item->product_name }}</span>
                            <span class="text-stone-500">{{ $item->quantity }} {{ $item->unit_type }} × ${{ number_format($item->unit_price, 2) }}</span>
                        </div>
                        <span class="font-bold text-stone-900 text-sm">
                            ${{ number_format($item->subtotal, 2) }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-stone-200 pt-4 mt-4 space-y-2 text-xs">
                <div class="flex justify-between text-stone-600">
                    <span>Subtotal</span>
                    <span>${{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between text-stone-600">
                    <span>Eco-Friendly Delivery</span>
                    <span>{{ $order->delivery_fee == 0 ? 'FREE' : '$' . number_format($order->delivery_fee, 2) }}</span>
                </div>
                <div class="flex justify-between text-base font-extrabold text-stone-900 pt-2 border-t border-stone-100">
                    <span>Total Amount</span>
                    <span class="text-emerald-800">${{ number_format($order->total_amount, 2) }}</span>
                </div>
                <div class="flex justify-between text-xs text-stone-500 pt-1">
                    <span>Payment Method</span>
                    <span class="uppercase font-semibold">{{ $order->payment_method }} ({{ ucfirst($order->payment_status) }})</span>
                </div>
            </div>
        </div>

        <!-- Delivery Address Details -->
        <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-xs mb-8 text-xs text-stone-600">
            <h3 class="font-display text-base font-bold text-stone-900 mb-2">Delivery Drop Location</h3>
            <p class="font-medium text-stone-800">{{ $order->delivery_address }}, {{ $order->city }}</p>
            <p class="text-stone-500 mt-1">Recipient: {{ $order->customer_name }} • Phone: {{ $order->customer_phone }}</p>
            @if($order->delivery_notes)
                <p class="mt-2 text-emerald-800 bg-emerald-50 p-2 rounded-lg border border-emerald-100">
                    Note: "{{ $order->delivery_notes }}"
                </p>
            @endif
        </div>

        <div class="text-center">
            <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition">
                <span>Continue Shopping Farm-Fresh</span>
                <span>→</span>
            </a>
        </div>

    </div>
</div>
@endsection

