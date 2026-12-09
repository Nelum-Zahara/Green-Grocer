<!DOCTYPE html>
<html lang="en" class="h-full bg-stone-100 text-stone-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin Panel — GreenGrocer Operations' }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <!-- Styles -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="min-h-full flex flex-col md:flex-row bg-stone-100 antialiased selection:bg-emerald-200">

    <!-- Admin Sidebar -->
    <aside class="w-full md:w-64 bg-stone-900 text-stone-300 flex-shrink-0 flex flex-col justify-between border-r border-stone-800">
        <div>
            <!-- Branding -->
            <div class="p-6 border-b border-stone-800">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-600 flex items-center justify-center text-white text-xl font-bold shadow-sm">
                        🌿
                    </div>
                    <div>
                        <span class="font-bold text-white tracking-tight text-base block leading-tight">GreenGrocer</span>
                        <span class="text-[10px] uppercase font-bold tracking-widest text-emerald-400 block">Admin Console</span>
                    </div>
                </a>
            </div>

            <!-- Navigation Links -->
            <nav class="p-4 space-y-1.5 text-xs font-semibold">
                <a 
                    href="{{ route('admin.dashboard') }}" 
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-800 text-white font-bold' : 'hover:bg-stone-800 text-stone-400 hover:text-white' }}"
                >
                    <span class="text-base">📊</span>
                    <span>Dashboard & KPIs</span>
                </a>

                <div class="pt-4 pb-1 px-3 text-[10px] uppercase tracking-wider font-bold text-stone-500">
                    Produce & Catalog
                </div>

                <a 
                    href="{{ route('admin.products.index') }}" 
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.products.index') || request()->routeIs('admin.products.edit') ? 'bg-emerald-800 text-white font-bold' : 'hover:bg-stone-800 text-stone-400 hover:text-white' }}"
                >
                    <span class="text-base">🥦</span>
                    <span>All Products</span>
                </a>

                <a 
                    href="{{ route('admin.products.create') }}" 
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.products.create') ? 'bg-emerald-800 text-white font-bold' : 'hover:bg-stone-800 text-stone-400 hover:text-white' }}"
                >
                    <span class="text-base">➕</span>
                    <span>Add New Produce</span>
                </a>

                <div class="pt-4 pb-1 px-3 text-[10px] uppercase tracking-wider font-bold text-stone-500">
                    Fulfillment & Logistics
                </div>

                <a 
                    href="{{ route('admin.orders.index') }}" 
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.orders.*') ? 'bg-emerald-800 text-white font-bold' : 'hover:bg-stone-800 text-stone-400 hover:text-white' }}"
                >
                    <span class="text-base">📦</span>
                    <span>Customer Orders</span>
                </a>

                <div class="pt-4 pb-1 px-3 text-[10px] uppercase tracking-wider font-bold text-stone-500">
                    Accounts & Roles
                </div>

                <a 
                    href="{{ route('admin.users.index') }}" 
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-emerald-800 text-white font-bold' : 'hover:bg-stone-800 text-stone-400 hover:text-white' }}"
                >
                    <span class="text-base">👥</span>
                    <span>Users & Roles</span>
                </a>
            </nav>
        </div>

        <!-- Footer / Storefront link -->
        <div class="p-4 border-t border-stone-800 space-y-2">
            <a 
                href="{{ route('catalog.index') }}" 
                target="_blank"
                class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-stone-800 hover:bg-stone-700 text-emerald-400 text-xs font-semibold transition"
            >
                <span class="flex items-center gap-2">
                    <span>🌐</span> View Storefront
                </span>
                <span>↗</span>
            </a>

            <div class="px-3.5 py-2 text-[11px] text-stone-400 flex items-center justify-between">
                <span class="truncate">{{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-stone-400 hover:text-rose-400 font-semibold transition">Sign Out</button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        
        <!-- Admin Top Navigation Bar -->
        <header class="bg-white border-b border-stone-200 px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2 text-xs text-stone-500">
                <span>GreenGrocer Operations</span>
                <span>/</span>
                <span class="text-stone-900 font-bold capitalize">{{ request()->segment(2) ?? 'Dashboard' }}</span>
            </div>

            <div class="flex items-center gap-4 text-xs">
                <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 px-3 py-1 rounded-full font-semibold">
                    🌿 Organic Verified
                </span>
                <a href="{{ route('catalog.index') }}" class="font-bold text-emerald-700 hover:underline">
                    Back to Shop →
                </a>
            </div>
        </header>

        <!-- Flash messages -->
        @if(session('success'))
            <div class="bg-emerald-50 border-b border-emerald-200 text-emerald-900 px-6 py-3 text-xs font-semibold flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-emerald-600 font-bold">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-700 font-bold">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 border-b border-rose-200 text-rose-900 px-6 py-3 text-xs font-semibold flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-rose-600 font-bold">⚠</span>
                    <span>{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-rose-700 font-bold">&times;</button>
            </div>
        @endif

        <!-- Dynamic Admin Content -->
        <main class="flex-1 p-6 lg:p-8">
            @yield('admin_content')
        </main>
    </div>

</body>
</html>

