@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 lg:px-8 py-10">
    <div class="max-w-4xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('cart.index') }}" class="text-xs text-stone-500 hover:text-emerald-700 transition flex items-center gap-1 mb-2">
                <span>←</span> Back to Basket
            </a>
            <h1 class="font-display text-3xl font-bold text-stone-900">Checkout & Delivery Details</h1>
            <p class="text-xs text-stone-500 mt-1">Specify your doorstep address and preferred fresh delivery window.</p>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                
                <!-- Main Form (2 cols) -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- 1. Customer Information -->
                    <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-xs">
                        <h2 class="font-display text-lg font-bold text-stone-900 mb-4 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 text-xs flex items-center justify-center font-bold">1</span>
                            Customer Contact
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-stone-700 mb-1">Full Name *</label>
                                <input 
                                    type="text" 
                                    name="customer_name" 
                                    required 
                                    value="{{ old('customer_name', auth()->user()?->name ?? '') }}" 
                                    placeholder="e.g. Jane Doe"
                                    class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                                >
                                @error('customer_name') <span class="text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Email Address *</label>
                                <input 
                                    type="email" 
                                    name="customer_email" 
                                    required 
                                    value="{{ old('customer_email', auth()->user()?->email ?? '') }}" 
                                    placeholder="jane@example.com"
                                    class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                                >
                                @error('customer_email') <span class="text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Phone Number (For Delivery SMS) *</label>
                                <input 
                                    type="tel" 
                                    name="customer_phone" 
                                    required 
                                    value="{{ old('customer_phone') }}" 
                                    placeholder="+1 (555) 019-2834"
                                    class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                                >
                                @error('customer_phone') <span class="text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- 2. Delivery Address -->
                    <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-xs">
                        <h2 class="font-display text-lg font-bold text-stone-900 mb-4 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 text-xs flex items-center justify-center font-bold">2</span>
                            Delivery Location
                        </h2>

                        <div class="space-y-4 text-xs">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Street Address & Apartment / Unit *</label>
                                <textarea 
                                    name="delivery_address" 
                                    rows="2" 
                                    required 
                                    placeholder="e.g. 742 Evergreen Terrace, Apt 4B"
                                    class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                                >{{ old('delivery_address') }}</textarea>
                                @error('delivery_address') <span class="text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-semibold text-stone-700 mb-1">City / Area *</label>
                                    <input 
                                        type="text" 
                                        name="city" 
                                        required 
                                        value="{{ old('city', 'Metropolis') }}" 
                                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                                    >
                                    @error('city') <span class="text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block font-semibold text-stone-700 mb-1">Special Delivery Instructions</label>
                                    <input 
                                        type="text" 
                                        name="delivery_notes" 
                                        value="{{ old('delivery_notes') }}" 
                                        placeholder="e.g. Ring bell or leave with concierge"
                                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Delivery Slot & Schedule -->
                    <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-xs">
                        <h2 class="font-display text-lg font-bold text-stone-900 mb-4 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 text-xs flex items-center justify-center font-bold">3</span>
                            Preferred Fresh Delivery Window
                        </h2>

                        <div class="space-y-4 text-xs">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Delivery Date *</label>
                                <input 
                                    type="date" 
                                    name="delivery_date" 
                                    min="{{ $minDate }}" 
                                    max="{{ $maxDate }}" 
                                    value="{{ old('delivery_date', $minDate) }}" 
                                    required 
                                    class="w-full sm:w-auto bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600"
                                >
                                @error('delivery_date') <span class="text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-2">Available Time Slot *</label>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    @foreach($slots as $index => $slot)
                                        <label class="relative flex flex-col p-3 border border-stone-200 rounded-xl cursor-pointer hover:border-emerald-500 hover:bg-emerald-50/30 transition has-checked:border-emerald-600 has-checked:bg-emerald-50">
                                            <input 
                                                type="radio" 
                                                name="delivery_slot_id" 
                                                value="{{ $slot->id }}" 
                                                class="sr-only" 
                                                {{ ($index === 0 && !old('delivery_slot_id')) || old('delivery_slot_id') == $slot->id ? 'checked' : '' }}
                                            >
                                            <span class="font-bold text-stone-900 text-xs">{{ $slot->name }}</span>
                                            <span class="text-[10px] text-stone-500 mt-1">Direct from morning harvest</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('delivery_slot_id') <span class="text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- 4. Payment Method -->
                    <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-xs">
                        <h2 class="font-display text-lg font-bold text-stone-900 mb-4 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 text-xs flex items-center justify-center font-bold">4</span>
                            Payment Option
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <label class="p-3.5 border border-stone-200 rounded-xl flex items-center gap-3 cursor-pointer hover:border-emerald-500 has-checked:border-emerald-600 has-checked:bg-emerald-50">
                                <input type="radio" name="payment_method" value="cod" {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }} class="text-emerald-600 focus:ring-emerald-500">
                                <div>
                                    <strong class="text-stone-900 block text-xs">💵 Cash on Delivery (COD)</strong>
                                    <span class="text-stone-500 text-[10px]">Inspect fresh produce at doorstep before paying</span>
                                </div>
                            </label>

                            <label class="p-3.5 border border-stone-200 rounded-xl flex items-center gap-3 cursor-pointer hover:border-emerald-500 has-checked:border-emerald-600 has-checked:bg-emerald-50">
                                <input type="radio" name="payment_method" value="card" {{ old('payment_method') === 'card' ? 'checked' : '' }} class="text-emerald-600 focus:ring-emerald-500">
                                <div>
                                    <strong class="text-stone-900 block text-xs">💳 Card on Delivery / POS</strong>
                                    <span class="text-stone-500 text-[10px]">Pay by debit or credit card when delivered</span>
                                </div>
                            </label>
                        </div>
                        @error('payment_method') <span class="text-rose-600 mt-1 block text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Summary Sidebar (1 col) -->
                <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-xs sticky top-28">
                    <h3 class="font-display text-lg font-bold text-stone-900 mb-4 pb-3 border-b border-stone-100">
                        Order Breakdown
                    </h3>

                    <!-- Mini Cart List -->
                    <div class="space-y-3 max-h-60 overflow-y-auto mb-6 pr-1 divide-y divide-stone-100">
                        @foreach($cart as $item)
                            <div class="pt-2 flex items-center justify-between text-xs">
                                <div class="truncate pr-2">
                                    <span class="font-semibold text-stone-800 block truncate">{{ $item['name'] }}</span>
                                    <span class="text-stone-400 text-[10px]">{{ $item['quantity'] }} {{ $item['unit_type'] }} × ${{ number_format($item['price'], 2) }}</span>
                                </div>
                                <span class="font-bold text-stone-900 whitespace-nowrap">
                                    ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-2 text-xs text-stone-600 mb-6 border-t border-stone-100 pt-3">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span class="font-semibold text-stone-800">${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Eco-Delivery</span>
                            <span class="font-semibold {{ $deliveryFee == 0 ? 'text-emerald-700' : 'text-stone-800' }}">
                                {{ $deliveryFee == 0 ? 'FREE' : '$' . number_format($deliveryFee, 2) }}
                            </span>
                        </div>
                        <div class="border-t border-stone-100 pt-3 flex justify-between text-base">
                            <strong class="text-stone-900">Total Due</strong>
                            <strong class="text-emerald-800 text-xl font-extrabold">${{ number_format($total, 2) }}</strong>
                        </div>
                    </div>

                    <button 
                        type="submit" 
                        class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-3.5 px-6 rounded-xl transition text-center shadow-sm hover:shadow flex items-center justify-center gap-2"
                    >
                        <span>Confirm Organic Order</span>
                        <span>✓</span>
                    </button>

                    <p class="text-[10px] text-stone-400 text-center mt-3">
                        By placing this order you agree to GreenGrocer's 100% freshness guarantee policy.
                    </p>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection

