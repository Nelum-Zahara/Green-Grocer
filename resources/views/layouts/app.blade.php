<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-stone-50 text-stone-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'GreenGrocer — Farm Fresh Organic Produce & Daily Essentials' }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <!-- Styles & Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <!-- Fallback CDN for immediate styling if build not yet active -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                            serif: ['"Playfair Display"', 'serif'],
                        },
                        colors: {
                            forest: {
                                50: '#f0fdf4',
                                100: '#dcfce7',
                                500: '#22c55e',
                                600: '#16a34a',
                                700: '#15803d',
                                800: '#166534',
                                900: '#14532d',
                            }
                        }
                    }
                }
            }
        </script>
    @endif

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .font-display {
            font-family: 'Playfair Display', Georgia, serif;
        }
    </style>
</head>
<body class="min-h-full flex flex-col bg-stone-50 text-stone-800 antialiased selection:bg-emerald-200 selection:text-emerald-900">

    <!-- Top Announcement Bar -->
    <div class="bg-emerald-900 text-emerald-100 px-4 py-2 text-xs font-medium border-b border-emerald-800">
        <div class="container mx-auto flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>🌱 <strong>100% Certified Organic</strong> Farm-Fresh Delivery</span>
            </div>
            <div class="flex items-center gap-4 sm:gap-6 text-xs text-emerald-200">
                <span class="hidden md:inline">🚚 Free Eco-Delivery on orders over $35</span>
                <a href="{{ route('orders.track') }}" class="hover:text-white transition">Track Order</a>
                @if(Auth::check() && Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-white transition font-semibold text-emerald-300">Admin Portal</a>
                @endif
                
                @guest
                    <span class="hidden sm:inline text-emerald-400">|</span>
                    <a href="{{ route('login') }}" class="hover:text-white transition font-bold">Sign In</a>
                    <a href="{{ route('register') }}" class="hover:text-white transition hidden sm:inline">Register</a>
                @else
                    <span class="hidden sm:inline text-emerald-400">|</span>
                    <span class="text-white font-bold hidden sm:inline">Hi, {{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-rose-300 transition text-[11px] underline">Logout</button>
                    </form>
                @endguest
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-stone-200 shadow-xs">
        <div class="container mx-auto px-4 lg:px-8 py-3.5 flex items-center justify-between gap-4">
            
            <!-- Logo -->
            <a href="{{ route('catalog.index') }}" class="flex items-center gap-2.5 group">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center text-white text-2xl shadow-sm group-hover:scale-105 transition transform">
                    🌿
                </div>
                <div>
                    <span class="font-display text-2xl font-bold tracking-tight text-emerald-950 block leading-tight">GreenGrocer</span>
                    <span class="text-[10px] uppercase font-bold tracking-widest text-emerald-600 block">Pure Organic Living</span>
                </div>
            </a>

            <!-- Search Bar -->
            <div class="hidden md:flex flex-1 max-w-lg mx-6">
                <form action="{{ route('catalog.index') }}" method="GET" class="w-full relative">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Search organic fruits, vegetables, raw milk, honey..." 
                        class="w-full pl-11 pr-4 py-2 text-sm bg-stone-100 hover:bg-stone-50 focus:bg-white rounded-full border border-stone-200 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100 transition outline-none"
                    >
                    <svg class="w-4 h-4 text-stone-400 absolute left-4 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </form>
            </div>

            <!-- Header Actions -->
            <div class="flex items-center gap-2.5">
                <a href="{{ route('orders.track') }}" class="hidden lg:flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-stone-600 hover:text-emerald-700 rounded-lg hover:bg-stone-100 transition">
                    <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    Track
                </a>

                <!-- Profile Avatar Button (Beside Cart) -->
                @guest
                    <a 
                        href="{{ route('login') }}" 
                        class="w-9 h-9 sm:w-10 sm:h-10 rounded-full border border-stone-200 bg-stone-100 hover:bg-stone-200 text-stone-600 hover:text-emerald-800 flex items-center justify-center transition shadow-2xs"
                        title="Sign In / Account"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </a>
                @else
                    <a 
                        href="{{ route('profile.show') }}" 
                        class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold flex items-center justify-center text-sm shadow-xs transition transform hover:scale-105 ring-2 ring-emerald-100"
                        title="{{ Auth::user()->name }} - My Account"
                    >
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </a>
                @endguest

                <!-- Cart Button -->
                @php
                    $cart = session()->get('cart', []);
                    $cartTotal = 0;
                    foreach ($cart as $item) {
                        $cartTotal += $item['price'] * $item['quantity'];
                    }
                @endphp
                <a href="{{ route('cart.index') }}" class="flex items-center gap-2.5 px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-full font-medium text-sm transition shadow-sm hover:shadow">
                    <span class="text-base">🛒</span>
                    <span class="hidden sm:inline font-semibold">Basket</span>
                    <span class="bg-emerald-900 text-emerald-100 text-xs font-bold px-2 py-0.5 rounded-full">{{ count($cart) }}</span>
                    @if($cartTotal > 0)
                        <span class="hidden md:inline font-bold border-l border-emerald-600 pl-2 text-xs">${{ number_format($cartTotal, 2) }}</span>
                    @endif
                </a>
            </div>
        </div>

        <!-- Mobile Search Bar -->
        <div class="md:hidden px-4 pb-3 flex items-center gap-2">
            <form action="{{ route('catalog.index') }}" method="GET" class="flex-1 relative">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Search organic produce..." 
                    class="w-full pl-10 pr-4 py-2 text-sm bg-stone-100 rounded-full border border-stone-200 focus:outline-none focus:border-emerald-500"
                >
                <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </form>
            @guest
                <a href="{{ route('login') }}" class="text-xs font-bold bg-stone-100 text-emerald-800 px-3 py-2 rounded-full whitespace-nowrap">
                    Sign In
                </a>
            @endguest
        </div>
    </header>

    <!-- Unverified Email Alert Banner -->
    @auth
        @if(!Auth::user()->hasVerifiedEmail() && !request()->routeIs('verification.*'))
            <div class="bg-amber-50 border-b border-amber-200 text-amber-900 px-4 py-2 text-xs">
                <div class="container mx-auto flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span>✉️</span>
                        <span>Please verify your email address (<strong>{{ Auth::user()->email }}</strong>) to confirm your deliveries.</span>
                    </div>
                    <a href="{{ route('verification.notice') }}" class="font-bold underline hover:text-amber-800">
                        Verify Now →
                    </a>
                </div>
            </div>
        @endif
    @endauth

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="bg-emerald-50 border-b border-emerald-200 text-emerald-900 px-4 py-3">
            <div class="container mx-auto flex items-center justify-between">
                <div class="flex items-center gap-2 text-sm font-medium">
                    <span class="text-emerald-600 font-bold">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 font-bold">&times;</button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border-b border-rose-200 text-rose-900 px-4 py-3">
            <div class="container mx-auto flex items-center justify-between">
                <div class="flex items-center gap-2 text-sm font-medium">
                    <span class="text-rose-600 font-bold">⚠</span>
                    <span>{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-rose-700 hover:text-rose-900 font-bold">&times;</button>
            </div>
        </div>
    @endif

    @if(session('info'))
        <div class="bg-amber-50 border-b border-amber-200 text-amber-900 px-4 py-3">
            <div class="container mx-auto flex items-center justify-between">
                <div class="flex items-center gap-2 text-sm font-medium">
                    <span class="text-amber-600 font-bold">ℹ</span>
                    <span>{{ session('info') }}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-amber-700 hover:text-amber-900 font-bold">&times;</button>
            </div>
        </div>
    @endif

    <!-- Main Page Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-stone-900 text-stone-300 mt-20 pt-16 pb-12 border-t border-stone-800">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-2xl">🌿</span>
                        <span class="font-display text-2xl font-bold text-white">GreenGrocer</span>
                    </div>
                    <p class="text-sm text-stone-400 leading-relaxed mb-4">
                        Connecting conscious eaters with certified organic farms. Freshly harvested, ethically transported, and delivered right to your kitchen table.
                    </p>
                    <div class="flex gap-2">
                        <span class="text-xs bg-emerald-950 text-emerald-300 border border-emerald-800 px-2.5 py-1 rounded-md font-medium">100% Bio-Organic</span>
                        <span class="text-xs bg-emerald-950 text-emerald-300 border border-emerald-800 px-2.5 py-1 rounded-md font-medium">Zero Synthetic Chemicals</span>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Categories</h4>
                    <ul class="space-y-2 text-sm text-stone-400">
                        <li><a href="{{ route('catalog.index', ['category' => 'organic-fruits']) }}" class="hover:text-emerald-400 transition">🍎 Organic Fruits</a></li>
                        <li><a href="{{ route('catalog.index', ['category' => 'fresh-vegetables']) }}" class="hover:text-emerald-400 transition">🥕 Fresh Vegetables</a></li>
                        <li><a href="{{ route('catalog.index', ['category' => 'daily-dairy-eggs']) }}" class="hover:text-emerald-400 transition">🥛 Dairy & Pasture Eggs</a></li>
                        <li><a href="{{ route('catalog.index', ['category' => 'pantry-staples']) }}" class="hover:text-emerald-400 transition">🌾 Grains & Cold-Pressed Oils</a></li>
                        <li><a href="{{ route('catalog.index', ['category' => 'bakery-breakfast']) }}" class="hover:text-emerald-400 transition">🍞 Artisan Bakery & Honey</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Customer Care & Account</h4>
                    <ul class="space-y-2 text-sm text-stone-400">
                        @guest
                            <li><a href="{{ route('login') }}" class="hover:text-emerald-400 transition font-semibold text-emerald-400">→ Customer Sign In</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-emerald-400 transition">→ Create New Account</a></li>
                        @else
                            <li><span class="text-stone-300">Signed in as: {{ Auth::user()->email }}</span></li>
                        @endguest
                        <li><a href="{{ route('orders.track') }}" class="hover:text-emerald-400 transition">Live Order Tracking</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Fresh Newsletter</h4>
                    <p class="text-xs text-stone-400 mb-3">Get notifications when fresh seasonal harvests arrive each Tuesday & Friday.</p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="email" name="email" placeholder="Your email address" required class="w-full text-xs bg-stone-800 border border-stone-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500">
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold px-3 py-2 rounded-lg transition">Join</button>
                    </form>
                    @if($errors->newsletter->has('email'))
                        <p class="text-rose-400 text-[11px] mt-1.5 font-semibold">{{ $errors->newsletter->first('email') }}</p>
                    @endif
                </div>
            </div>

            <div class="border-t border-stone-800 pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-stone-500 gap-4">
                <p>&copy; {{ date('Y') }} GreenGrocer Organic Platform. All rights reserved.</p>
                <div class="flex gap-6">
                    @guest
                        <a href="{{ route('login') }}" class="hover:underline">Sign In</a>
                        <a href="{{ route('register') }}" class="hover:underline">Register</a>
                    @else
                        <a href="{{ route('profile.show') }}" class="hover:underline">My Account</a>
                        <a href="{{ route('orders.track') }}" class="hover:underline">Track Order</a>
                    @endguest
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
