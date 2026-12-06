@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 lg:px-8 py-10">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="font-display text-3xl font-bold text-stone-900">Your Fresh Basket</h1>
            <p class="text-xs text-stone-500 mt-1">Review your selected farm-fresh produce before scheduling delivery.</p>
        </div>

        @if(!empty($cart))
            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Are you sure you want to empty your basket?');">
                @csrf
                <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800 transition">
                    Empty Basket
                </button>
            </form>
        @endif
    </div>

    @if(empty($cart))
        <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-stone-300 p-8">
            <span class="text-5xl block mb-4">🧺</span>
            <h2 class="text-xl font-bold text-stone-900 mb-2">Your basket is feeling empty</h2>
            <p class="text-sm text-stone-500 max-w-md mx-auto mb-6">
                Discover crisp seasonal fruits, pesticide-free greens, and artisan kitchen essentials straight from the farm.
            </p>
            <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition">
                <span>Start Shopping Fresh</span>
                <span>→</span>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            
            <!-- Items Table/List -->
            <div class="lg:col-span-2 space-y-4">
                
                <!-- Free Shipping Progress -->
                @if($subtotal < 35)
                    <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 flex items-center justify-between text-xs text-emerald-900">
                        <div class="flex items-center gap-2 font-medium">
                            <span>🚚</span>
                            <span>Add <strong>${{ number_format(35 - $subtotal, 2) }}</strong> more to qualify for <strong>Free Eco-Delivery</strong>!</span>
                        </div>
                        <a href="{{ route('catalog.index') }}" class="font-bold underline hover:text-emerald-700">Add Items</a>
                    </div>
                @else
                    <div class="bg-emerald-100 border border-emerald-300 rounded-2xl p-4 flex items-center gap-2 text-xs font-bold text-emerald-900">
                        <span>🎉</span>
                        <span>Congratulations! You qualify for <strong>Free Doorstep Eco-Delivery</strong>!</span>
                    </div>
                @endif

                <div class="bg-white rounded-3xl border border-stone-200 overflow-hidden divide-y divide-stone-100 shadow-xs">
                    @foreach($cart as $id => $item)
                        <div class="p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <img 
                                    src="{{ $item['image_url'] ?? 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=200&q=80' }}" 
                                    alt="{{ $item['name'] }}" 
                                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl object-cover bg-stone-100"
                                >
                                <div>
                                    <h3 class="font-bold text-stone-900 text-sm sm:text-base">
                                        {{ $item['name'] }}
                                    </h3>
                                    <span class="text-xs text-stone-500 block">
                                        ${{ number_format($item['price'], 2) }} / {{ $item['unit_type'] }}
                                    </span>
                                    @if(!empty($item['farm_origin']))
                                        <span class="text-[10px] text-emerald-700 block mt-0.5">
                                            🚜 {{ $item['farm_origin'] }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-6">
                                <!-- Quantity Control -->
                                @php
                                    $step = (float) ($item['step_quantity'] ?? 1);
                                    $minQty = (float) ($item['min_quantity'] ?? $step);
                                    $stockQty = (float) ($item['stock_quantity'] ?? 999999);
                                    $prevQty = round($item['quantity'] - $step, 2);
                                    $prevValue = $prevQty < $minQty ? 0 : $prevQty;
                                    $nextQty = round($item['quantity'] + $step, 2);
                                    $canIncrement = $nextQty <= $stockQty;
                                @endphp
                                <form action="{{ route('cart.update') }}" method="POST" class="flex items-center border border-stone-200 rounded-lg overflow-hidden bg-stone-50">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $id }}">
                                    
                                    <button 
                                        type="submit" 
                                        name="quantity" 
                                        value="{{ $prevValue }}" 
                                        title="{{ $prevValue === 0 ? 'Remove item' : 'Decrease quantity' }}"
                                        class="px-3 py-1.5 text-stone-600 hover:bg-stone-200 transition font-bold text-sm"
                                    >
                                        -
                                    </button>
                                    
                                    <span class="px-3 py-1.5 text-xs font-bold text-stone-900 min-w-16 text-center">
                                        {{ $item['quantity'] }} {{ $item['unit_type'] }}
                                    </span>

                                    <button 
                                        type="submit" 
                                        name="quantity" 
                                        value="{{ $nextQty }}" 
                                        @if(!$canIncrement) disabled @endif
                                        title="{{ $canIncrement ? 'Increase quantity' : 'Maximum stock reached' }}"
                                        class="px-3 py-1.5 text-stone-600 hover:bg-stone-200 transition font-bold text-sm disabled:opacity-40 disabled:cursor-not-allowed"
                                    >
                                        +
                                    </button>
                                </form>

                                <!-- Line Total -->
                                <div class="text-right min-w-20">
                                    <span class="text-sm sm:text-base font-extrabold text-stone-900 block">
                                        ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                    </span>
                                </div>

                                <!-- Remove -->
                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $id }}">
                                    <button type="submit" class="text-stone-400 hover:text-rose-600 transition p-1" title="Remove item">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-xs">
                <h3 class="font-display text-xl font-bold text-stone-900 mb-4 pb-3 border-b border-stone-100">
                    Order Summary
                </h3>

                <div class="space-y-3 text-sm text-stone-600 mb-6">
                    <div class="flex justify-between">
                        <span>Produce Subtotal</span>
                        <span class="font-bold text-stone-900">${{ number_format($subtotal, 2) }}</span>
                    </div>

                    <div class="flex justify-between items-center">
                        <div>
                            <span>Eco-Friendly Delivery</span>
                            <span class="block text-[10px] text-stone-400">Chilled reusable insulated totes</span>
                        </div>
                        <span class="font-bold {{ $deliveryFee == 0 ? 'text-emerald-700' : 'text-stone-900' }}">
                            {{ $deliveryFee == 0 ? 'FREE' : '$' . number_format($deliveryFee, 2) }}
                        </span>
                    </div>

                    <div class="border-t border-stone-100 pt-3 flex justify-between text-base">
                        <strong class="text-stone-900">Total</strong>
                        <strong class="text-emerald-800 text-xl font-extrabold">${{ number_format($total, 2) }}</strong>
                    </div>
                </div>

                <a 
                    href="{{ route('checkout.index') }}" 
                    class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-3.5 px-6 rounded-xl transition text-center block shadow-sm hover:shadow"
                >
                    Proceed to Delivery Slots →
                </a>

                <div class="mt-4 pt-4 border-t border-stone-100 text-center text-xs text-stone-400 flex items-center justify-center gap-2">
                    <span>🔒</span>
                    <span>Safe & Secure Checkout • Cash & Card Accepted</span>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

