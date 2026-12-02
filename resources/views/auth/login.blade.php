@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 lg:px-8 py-14 flex items-center justify-center">
    <div class="w-full max-w-md">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-2xl bg-emerald-600 flex items-center justify-center text-white text-3xl mx-auto mb-4 shadow-sm">
                🌿
            </div>
            <h1 class="font-display text-3xl font-bold text-stone-900">Welcome Back</h1>
            <p class="text-xs text-stone-500 mt-1.5">Sign in to manage your organic grocery orders and deliveries.</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-3xl border border-stone-200 p-8 shadow-xs space-y-6">
            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf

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
                        autofocus
                        placeholder="you@example.com"
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                    >
                    @error('email')
                        <span class="text-rose-600 text-xs block mt-1 font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider">
                            Password
                        </label>
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 hover:underline transition">
                            Forgot password?
                        </a>
                    </div>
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

                <!-- Remember Me -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer font-medium text-stone-600">
                        <input type="checkbox" name="remember" class="rounded text-emerald-600 focus:ring-emerald-500">
                        <span>Remember me on this device</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-3 px-4 rounded-xl text-sm transition shadow-sm hover:shadow flex items-center justify-center gap-2"
                >
                    <span>Sign In to GreenGrocer</span>
                    <span>→</span>
                </button>
            </form>

            <!-- Footer Link -->
            <div class="pt-4 border-t border-stone-100 text-center text-xs text-stone-500">
                Don't have an account yet? 
                <a href="{{ route('register') }}" class="font-bold text-emerald-700 hover:text-emerald-800 transition">
                    Create an account here
                </a>
            </div>
        </div>

    </div>
</div>
@endsection

