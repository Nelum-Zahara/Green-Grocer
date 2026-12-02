@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 lg:px-8 py-14 flex items-center justify-center">
    <div class="w-full max-w-md">
        
        <div class="text-center mb-8">
            <div class="w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-3xl mx-auto mb-4 shadow-sm">
                ✉️
            </div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-stone-900">Verify Your Email</h1>
            <p class="text-xs text-stone-500 mt-1.5">One final step to secure your GreenGrocer account.</p>
        </div>

        <div class="bg-white rounded-3xl border border-stone-200 p-8 shadow-xs space-y-6 text-xs text-stone-600 leading-relaxed">
            <p>
                Thanks for joining <strong>GreenGrocer</strong>! We've sent an organic account verification link to:
                <strong class="text-stone-900 block mt-1 font-mono text-sm">{{ Auth::user()->email }}</strong>
            </p>

            <p>
                Please check your inbox (and spam/junk folder) and click the verification button to confirm your email.
            </p>

            @if (session('status') == 'verification-link-sent')
                <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 font-semibold text-xs">
                    ✓ A new verification link has been sent to your email address.
                </div>
            @endif

            <div class="pt-4 border-t border-stone-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
                    @csrf
                    <button 
                        type="submit" 
                        class="w-full sm:w-auto px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl font-bold text-xs transition shadow-xs"
                    >
                        Resend Verification Email
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto text-center">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-stone-500 hover:text-stone-800 underline">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

