@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 lg:px-8 py-14 flex items-center justify-center">
    <div class="w-full max-w-md">

        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-2xl bg-emerald-600 flex items-center justify-center text-white text-3xl mx-auto mb-4 shadow-sm">
                🔑
            </div>
            <h1 class="font-display text-3xl font-bold text-stone-900">Forgot Password?</h1>
            <p class="text-xs text-stone-500 mt-1.5">Enter your email address and we'll send you a link to reset your password.</p>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-3xl border border-stone-200 p-8 shadow-xs space-y-6">
            @if (session('status'))
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold">
                    ✓ {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                @csrf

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

                <button
                    type="submit"
                    class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-3 px-4 rounded-xl text-sm transition shadow-sm hover:shadow flex items-center justify-center gap-2"
                >
                    <span>Send Password Reset Link</span>
                    <span>→</span>
                </button>
            </form>

            <div class="pt-4 border-t border-stone-100 text-center text-xs text-stone-500">
                Remembered your password?
                <a href="{{ route('login') }}" class="font-bold text-emerald-700 hover:text-emerald-800 transition">
                    Back to Sign In
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
