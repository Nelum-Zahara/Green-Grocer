@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 lg:px-8 py-12">
    <div class="max-w-xl mx-auto">
        
        <div class="text-center mb-8">
            <span class="text-4xl block mb-2">🚚</span>
            <h1 class="font-display text-3xl font-bold text-stone-900">Track Your Fresh Delivery</h1>
            <p class="text-xs text-stone-500 mt-1">Enter your GreenGrocer order number from your confirmation receipt.</p>
        </div>

        <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-8 shadow-xs mb-8">
            <form action="{{ route('orders.track') }}" method="GET" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
                        Order Number
                    </label>
                    <div class="flex gap-2">
                        <input 
                            type="text" 
                            name="order_number" 
                            required 
                            value="{{ request('order_number') }}" 
                            placeholder="e.g. GG-ABCD-1234"
                            class="flex-1 bg-stone-50 border border-stone-200 rounded-xl px-4 py-2.5 text-stone-900 font-mono text-sm focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 uppercase"
                        >
                        <button 
                            type="submit" 
                            class="bg-emerald-700 hover:bg-emerald-800 text-white font-bold px-6 py-2.5 rounded-xl text-xs transition shadow-xs"
                        >
                            Track
                        </button>
                    </div>
                </div>
            </form>

            @if(request()->filled('order_number'))
                <div class="mt-8 pt-6 border-t border-stone-100">
                    @if($order)
                        <div class="bg-emerald-50 rounded-2xl p-5 border border-emerald-200 text-xs">
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <span class="text-stone-400 block text-[10px] uppercase font-bold">Order</span>
                                    <strong class="font-mono text-stone-900 text-sm">{{ $order->order_number }}</strong>
                                </div>
                                <span class="bg-emerald-700 text-white font-bold text-[10px] px-2.5 py-1 rounded-full uppercase">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </div>

                            <p class="text-emerald-950 font-medium mb-1">
                                Delivery to: <strong>{{ $order->customer_name }}</strong> ({{ $order->city }})
                            </p>
                            <p class="text-emerald-800 text-[11px] mb-4">
                                Scheduled for: {{ $order->delivery_date->format('M d, Y') }} • {{ $order->deliverySlot?->name ?? 'Standard Window' }}
                            </p>

                            <a 
                                href="{{ route('orders.show', $order->order_number) }}" 
                                class="inline-block bg-emerald-700 hover:bg-emerald-800 text-white font-bold px-4 py-2 rounded-lg text-xs transition text-center w-full sm:w-auto"
                            >
                                Open Full Milestone Tracker →
                            </a>
                        </div>
                    @else
                        <div class="bg-rose-50 rounded-2xl p-4 border border-rose-200 text-rose-900 text-xs text-center">
                            <strong>Order not found.</strong>
                            <p class="mt-1 text-rose-700">Please check the order number format (e.g. GG-ABCD-1234) and try again.</p>
                        </div>
                    @endif
                </div>
            @endif
        </div>

    </div>
</div>
@endsection

