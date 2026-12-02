@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-b from-emerald-900 via-emerald-800 to-emerald-900 text-white overflow-hidden py-14 lg:py-20 border-b border-emerald-950">
    <div class="absolute inset-0 opacity-15 mix-blend-overlay bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>
    <div class="container mx-auto px-4 lg:px-8 relative z-10">
        <div class="max-w-2xl">
            <div class="inline-flex items-center gap-2 bg-emerald-700/60 border border-emerald-500/40 text-emerald-200 text-xs font-semibold px-3 py-1.5 rounded-full mb-4 backdrop-blur">
                <span>🌱 Farm-to-Kitchen Direct</span>
                <span class="text-emerald-400">•</span>
                <span>Harvested within 24 Hours</span>
            </div>
            <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-white leading-tight mb-5">
                Pure Organic Produce, Delivered Daily.
            </h1>
            <p class="text-emerald-100 text-base sm:text-lg mb-8 leading-relaxed max-w-xl">
                Certified pesticide-free fruits, crisp farm vegetables, raw milk, and daily essentials sourced directly from local regenerative farms.
            </p>
            <div class="flex flex-wrap gap-4 items-center">
                <a href="#produce-grid" class="px-6 py-3 rounded-full bg-emerald-500 hover:bg-emerald-400 text-stone-950 font-bold text-sm transition shadow-lg shadow-emerald-950/20">
                    Explore Today's Harvest
                </a>
                <div class="flex items-center gap-3 text-xs text-emerald-200 font-medium">
                    <span class="flex items-center gap-1">✓ Non-GMO</span>
                    <span class="flex items-center gap-1">✓ Eco-Packaging</span>
                    <span class="flex items-center gap-1">✓ Flexible Weight Orders</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Category Pills / Strip -->
<section class="bg-white border-b border-stone-200 py-6 sticky top-[69px] z-30 shadow-xs">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="flex items-center gap-3 overflow-x-auto pb-2 scrollbar-none">
            <a 
                href="{{ route('catalog.index') }}" 
                class="whitespace-nowrap px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition border {{ !request('category') ? 'bg-emerald-700 text-white border-emerald-700 shadow-sm' : 'bg-stone-50 text-stone-700 hover:bg-stone-100 border-stone-200' }}"
            >
                🌿 All Harvests
            </a>
            @foreach($categories as $category)
                <a 
                    href="{{ route('catalog.index', ['category' => $category->slug]) }}" 
                    class="whitespace-nowrap px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition border flex items-center gap-2 {{ request('category') === $category->slug ? 'bg-emerald-700 text-white border-emerald-700 shadow-sm' : 'bg-stone-50 text-stone-700 hover:bg-stone-100 border-stone-200' }}"
                >
                    <span>{{ $category->icon ?? '🥗' }}</span>
                    <span>{{ $category->name }}</span>
                    <span class="text-[10px] opacity-75 font-normal">({{ $category->products_count }})</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Produce Catalog Grid -->
<div id="produce-grid" class="container mx-auto px-4 lg:px-8 py-10">
    
    <!-- Filter and Sort Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 mb-8 border-b border-stone-200">
        <div>
            <h2 class="font-display text-2xl font-bold text-stone-900">
                @if(request('category'))
                    {{ $categories->firstWhere('slug', request('category'))?->name ?? 'Category Products' }}
                @elseif(request('search'))
                    Search results for "{{ request('search') }}"
                @else
                    Fresh Daily Harvest
                @endif
            </h2>
            <p class="text-xs text-stone-500 mt-1">Showing {{ $products->total() }} organic items ready for fast delivery</p>
        </div>

        <div class="flex items-center gap-3">
            <!-- Organic Filter Toggle -->
            <a 
                href="{{ request()->fullUrlWithQuery(['organic' => request('organic') ? null : '1']) }}" 
                class="px-3 py-1.5 rounded-lg text-xs font-semibold border flex items-center gap-1.5 transition {{ request('organic') ? 'bg-emerald-100 border-emerald-300 text-emerald-800' : 'bg-white border-stone-300 text-stone-600 hover:bg-stone-50' }}"
            >
                <span>🍃</span> 100% Bio-Certified Only
            </a>

            <!-- Sort Dropdown -->
            <form method="GET" action="{{ route('catalog.index') }}" class="flex items-center">
                @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                @if(request('organic')) <input type="hidden" name="organic" value="{{ request('organic') }}"> @endif
                
                <select 
                    name="sort" 
                    onchange="this.form.submit()" 
                    class="text-xs bg-white border border-stone-300 rounded-lg px-3 py-1.5 text-stone-700 focus:outline-none focus:border-emerald-600 font-medium"
                >
                    <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Featured Produce</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Freshest Harvest</option>
                </select>
            </form>
        </div>
    </div>

    @if($products->isEmpty())
        <div class="text-center py-16 bg-white rounded-2xl border border-dashed border-stone-300 p-8">
            <span class="text-4xl block mb-3">🧺</span>
            <h3 class="text-lg font-bold text-stone-800 mb-1">No items found matching your filter</h3>
            <p class="text-xs text-stone-500 mb-4">Try clearing filters or search with another term like "apple", "spinach", or "milk".</p>
            <a href="{{ route('catalog.index') }}" class="inline-block px-4 py-2 bg-emerald-700 text-white text-xs font-semibold rounded-lg hover:bg-emerald-800 transition">
                Reset All Filters
            </a>
        </div>
    @else
        <!-- Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                <div class="group bg-white rounded-2xl border border-stone-200 overflow-hidden hover:shadow-lg hover:border-emerald-300 transition duration-300 flex flex-col justify-between">
                    <div>
                        <!-- Product Image & Badges -->
                        <div class="relative aspect-4/3 bg-stone-100 overflow-hidden">
                            <img 
                                src="{{ $product->image_url ?? 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=600&q=80' }}" 
                                alt="{{ $product->name }}" 
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                loading="lazy"
                            >
                            <!-- Badge -->
                            <div class="absolute top-3 left-3 flex flex-col gap-1 items-start">
                                @if($product->is_organic)
                                    <span class="bg-emerald-800/90 text-white text-[10px] font-bold px-2 py-0.5 rounded-full backdrop-blur">
                                        🌱 100% Organic
                                    </span>
                                @endif
                                @if($product->sale_price)
                                    <span class="bg-rose-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-xs">
                                        Special Offer
                                    </span>
                                @endif
                            </div>

                            @if($product->farm_origin)
                                <div class="absolute bottom-2 left-2 right-2 bg-stone-900/75 text-stone-200 text-[10px] px-2 py-1 rounded backdrop-blur truncate">
                                    🚜 {{ $product->farm_origin }}
                                </div>
                            @endif
                        </div>

                        <!-- Product Content -->
                        <div class="p-4">
                            <span class="text-[11px] font-semibold text-emerald-700 uppercase tracking-wider block mb-1">
                                {{ $product->category->name }}
                            </span>
                            <a href="{{ route('catalog.show', $product->slug) }}" class="block">
                                <h3 class="font-bold text-stone-900 text-base group-hover:text-emerald-700 transition line-clamp-1">
                                    {{ $product->name }}
                                </h3>
                            </a>
                            <p class="text-xs text-stone-500 mt-1 line-clamp-2 leading-relaxed">
                                {{ $product->short_description ?? $product->description }}
                            </p>
                        </div>
                    </div>

                    <!-- Price & Add Action -->
                    <div class="px-4 pb-4 pt-2 border-t border-stone-100 bg-stone-50/50">
                        <div class="flex items-baseline justify-between mb-3">
                            <div>
                                <span class="text-lg font-extrabold text-stone-900">
                                    ${{ number_format($product->effective_price, 2) }}
                                </span>
                                <span class="text-xs text-stone-500 font-medium">/ {{ $product->unit_type }}</span>
                                @if($product->sale_price)
                                    <span class="text-xs text-stone-400 line-through ml-1.5">${{ number_format($product->price, 2) }}</span>
                                @endif
                            </div>
                            <span class="text-[10px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-100">
                                Min {{ $product->min_quantity }} {{ $product->unit_type }}
                            </span>
                        </div>

                        <!-- Add to Basket Form -->
                        <form action="{{ route('cart.add') }}" method="POST" class="flex gap-2 items-center">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            
                            @if(in_array($product->unit_type, ['kg', 'g']))
                                <select 
                                    name="quantity" 
                                    class="text-xs bg-white border border-stone-300 rounded-lg px-2 py-2 font-medium text-stone-700 focus:outline-none focus:border-emerald-600"
                                >
                                    <option value="0.5">0.5 {{ $product->unit_type }}</option>
                                    <option value="1.0" selected>1.0 {{ $product->unit_type }}</option>
                                    <option value="1.5">1.5 {{ $product->unit_type }}</option>
                                    <option value="2.0">2.0 {{ $product->unit_type }}</option>
                                    <option value="3.0">3.0 {{ $product->unit_type }}</option>
                                </select>
                            @else
                                <select 
                                    name="quantity" 
                                    class="text-xs bg-white border border-stone-300 rounded-lg px-2 py-2 font-medium text-stone-700 focus:outline-none focus:border-emerald-600"
                                >
                                    <option value="1" selected>1 {{ $product->unit_type }}</option>
                                    <option value="2">2 {{ $product->unit_type }}s</option>
                                    <option value="3">3 {{ $product->unit_type }}s</option>
                                    <option value="5">5 {{ $product->unit_type }}s</option>
                                </select>
                            @endif

                            <button 
                                type="submit" 
                                class="flex-1 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold py-2 px-3 rounded-lg transition flex items-center justify-center gap-1.5 shadow-xs"
                            >
                                <span>+ Add</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection

