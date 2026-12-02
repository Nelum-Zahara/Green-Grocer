<!DOCTYPE html>
<html lang="en" class="h-full bg-stone-950 text-stone-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Portal Sign In — GreenGrocer Operations</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        .font-display { font-family: 'Playfair Display', Georgia, serif; }
    </style>
</head>
<body class="min-h-full flex items-center justify-center bg-stone-950 px-4 py-12 antialiased selection:bg-emerald-500 selection:text-white">
    <div class="w-full max-w-md">

        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-2xl bg-emerald-600 flex items-center justify-center text-white text-3xl mx-auto mb-4 shadow-lg shadow-emerald-950/50">
                🛡️
            </div>
            <span class="text-[10px] uppercase font-bold tracking-widest text-emerald-400 block mb-1">Restricted Access</span>
            <h1 class="font-display text-3xl font-bold text-white">GreenGrocer Admin Portal</h1>
            <p class="text-xs text-stone-400 mt-1.5">Sign in with your administrator credentials to manage produce and orders.</p>
        </div>

        @if(session('success'))
            <div class="mb-4 rounded-2xl bg-emerald-950/80 border border-emerald-700 text-emerald-200 px-4 py-3 text-xs font-semibold">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 rounded-2xl bg-rose-950/80 border border-rose-700 text-rose-200 px-4 py-3 text-xs font-semibold">
                ⚠ {{ session('error') }}
            </div>
        @endif

        <div class="bg-stone-900 rounded-3xl border border-stone-800 p-8 shadow-2xl space-y-6">
            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-stone-300 uppercase tracking-wider mb-1.5">
                        Admin Email
                    </label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="admin@greengrocer.local"
                        class="w-full bg-stone-950 border border-stone-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-stone-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"
                    >
                    @error('email')
                        <span class="text-rose-400 text-xs block mt-1 font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-stone-300 uppercase tracking-wider">
                            Password
                        </label>
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-emerald-400 hover:text-emerald-300 hover:underline transition">
                            Forgot password?
                        </a>
                    </div>
                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="••••••••"
                        class="w-full bg-stone-950 border border-stone-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-stone-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"
                    >
                    @error('password')
                        <span class="text-rose-400 text-xs block mt-1 font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer font-medium text-stone-400">
                        <input type="checkbox" name="remember" class="rounded bg-stone-950 border-stone-700 text-emerald-600 focus:ring-emerald-500">
                        <span>Keep admin session active</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3 px-4 rounded-xl text-sm transition shadow-sm flex items-center justify-center gap-2"
                >
                    <span>Access Admin Dashboard</span>
                    <span>→</span>
                </button>
            </form>

            <div class="pt-4 border-t border-stone-800 text-center text-xs text-stone-500">
                <a href="{{ route('catalog.index') }}" class="hover:text-emerald-400 transition">
                    ← Return to Customer Storefront
                </a>
            </div>
        </div>

    </div>
</body>
</html>
