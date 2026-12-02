@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 lg:px-8 py-14 flex items-center justify-center">
    <div class="w-full max-w-md">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-2xl bg-emerald-600 flex items-center justify-center text-white text-3xl mx-auto mb-4 shadow-sm">
                🌱
            </div>
            <h1 class="font-display text-3xl font-bold text-stone-900">Join GreenGrocer</h1>
            <p class="text-xs text-stone-500 mt-1.5">Sign up to enjoy farm-to-table organic produce & fast daily deliveries.</p>
        </div>

        <!-- Register Card -->
        <div class="bg-white rounded-3xl border border-stone-200 p-8 shadow-xs space-y-6">
            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Name -->
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">
                        Full Name
                    </label>
                    <input 
                        type="text" 
                        name="name" 
                        value="{{ old('name') }}" 
                        required 
                        autofocus
                        placeholder="e.g. Sarah Jenkins"
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                    >
                    @error('name')
                        <span class="text-rose-600 text-xs block mt-1 font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">
                        Email Address
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        placeholder="you@example.com"
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                    >
                    @error('email')
                        <span class="text-rose-600 text-xs block mt-1 font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">
                        Create Password (min. 8 characters)
                    </label>
                    <input 
                        type="password" 
                        name="password" 
                        required 
                        placeholder="••••••••"
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                    >
                    @error('password')
                        <span class="text-rose-600 text-xs block mt-1 font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">
                        Confirm Password
                    </label>
                    <input 
                        type="password" 
                        name="password_confirmation" 
                        required 
                        placeholder="••••••••"
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                    >
                </div>

                <div class="text-[11px] text-stone-500 pt-1 leading-relaxed">
                    By registering, you agree to receive organic delivery alerts and freshness notifications.
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-3 px-4 rounded-xl text-sm transition shadow-sm hover:shadow flex items-center justify-center gap-2"
                >
                    <span>Create Your Organic Account</span>
                    <span>✓</span>
                </button>
            </form>

            <!-- Footer Link -->
            <div class="pt-4 border-t border-stone-100 text-center text-xs text-stone-500">
                Already have an account? 
                <a href="{{ route('login') }}" class="font-bold text-emerald-700 hover:text-emerald-800 transition">
                    Sign in here
                </a>
            </div>
        </div>

    </div>
</div>
@endsection

