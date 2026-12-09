@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 lg:px-8 py-10">
    <div class="max-w-4xl mx-auto space-y-8">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl border border-stone-200 p-6 sm:p-8 shadow-xs">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-emerald-700 text-white flex items-center justify-center font-bold text-2xl shadow-sm">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h1 class="font-display text-2xl font-bold text-stone-900">{{ $user->name }}</h1>
                    <p class="text-xs text-stone-500 mt-0.5">{{ $user->email }} • Member since {{ $user->created_at->format('M Y') }}</p>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="inline-block bg-emerald-50 text-emerald-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full border border-emerald-200">
                            {{ $user->isAdmin() ? '🛡️ Admin Account' : '👤 User Account' }}
                        </span>
                        @if($user->hasVerifiedEmail())
                            <span class="inline-block bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                ✓ Email Verified
                            </span>
                        @else
                            <a href="{{ route('verification.notice') }}" class="inline-block bg-amber-100 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded-full hover:bg-amber-200 transition">
                                ⚠ Verify Email
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @if($user->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-bold transition shadow-xs">
                        🛡️ Admin Console
                    </a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl text-xs font-bold transition">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>

        <!-- 2 Column Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            
            <!-- Left: Profile Details / Update (1 col) -->
            <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-xs text-xs space-y-4">
                <h2 class="font-display text-base font-bold text-stone-900 pb-2 border-b border-stone-100 flex items-center gap-2">
                    <span>⚙️</span> Account Settings
                </h2>

                <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Full Name</label>
                        <input 
                            type="text" 
                            name="name" 
                            value="{{ old('name', $user->name) }}" 
                            required 
                            class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600"
                        >
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Email Address</label>
                        <input 
                            type="email" 
                            name="email" 
                            value="{{ old('email', $user->email) }}" 
                            required 
                            class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600"
                        >
                    </div>

                    <button 
                        type="submit" 
                        class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-2.5 px-4 rounded-xl transition text-xs shadow-xs"
                    >
                        Update Account
                    </button>
                </form>
            </div>

            <!-- Right: Order History (2 cols) -->
            <div class="lg:col-span-2 bg-white rounded-3xl border border-stone-200 p-6 shadow-xs">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-stone-100">
                    <h2 class="font-display text-base font-bold text-stone-900 flex items-center gap-2">
                        <span>📦</span> My Organic Deliveries ({{ $orders->total() }})
                    </h2>
                    <a href="{{ route('orders.track') }}" class="text-xs font-bold text-emerald-700 hover:underline">
                        Quick Ref Tracker →
                    </a>
                </div>

                @if($orders->isEmpty())
                    <div class="text-center py-12 text-stone-400 text-xs">
                        <span class="text-3xl block mb-2">🧺</span>
                        You have not placed any orders yet.
                        <a href="{{ route('catalog.index') }}" class="block text-emerald-700 font-bold underline mt-2">
                            Explore Fresh Harvests
                        </a>
                    </div>
                @else
                    <div class="divide-y divide-stone-100">
                        @foreach($orders as $ord)
                            <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <a href="{{ route('orders.show', $ord->order_number) }}" class="font-mono font-bold text-emerald-800 hover:underline text-sm">
                                            {{ $ord->order_number }}
                                        </a>
                                        @php
                                            $badgeColors = [
                                                'pending' => 'bg-amber-100 text-amber-800',
                                                'confirmed' => 'bg-blue-100 text-blue-800',
                                                'packing' => 'bg-purple-100 text-purple-800',
                                                'out_for_delivery' => 'bg-indigo-100 text-indigo-800',
                                                'delivered' => 'bg-emerald-100 text-emerald-800',
                                                'cancelled' => 'bg-rose-100 text-rose-800',
                                            ];
                                        @endphp
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $badgeColors[$ord->status] ?? 'bg-stone-100 text-stone-800' }}">
                                            {{ str_replace('_', ' ', $ord->status) }}
                                        </span>
                                    </div>
                                    <span class="text-stone-500 block">
                                        Scheduled: {{ $ord->delivery_date->format('M d, Y') }} • {{ $ord->deliverySlot?->name ?? 'Standard Slot' }}
                                    </span>
                                    <span class="text-stone-400 text-[10px]">
                                        {{ $ord->items->count() }} produce items
                                    </span>
                                </div>

                                <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-center gap-2">
                                    <span class="font-bold text-stone-900 text-sm">
                                        ${{ number_format($ord->total_amount, 2) }}
                                    </span>
                                    <a href="{{ route('orders.show', $ord->order_number) }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 hover:underline">
                                        Track Order →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($orders->hasPages())
                        <div class="mt-4 pt-4 border-t border-stone-100">
                            {{ $orders->links() }}
                        </div>
                    @endif
                @endif
            </div>

        </div>

    </div>
</div>
@endsection
