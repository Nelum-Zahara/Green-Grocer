@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 lg:px-8 py-8">
    
    <!-- Breadcrumbs -->
    <nav class="flex items-center gap-2 text-xs text-stone-500 mb-6">
        <a href="{{ route('catalog.index') }}" class="hover:text-emerald-700 transition">Storefront</a>
        <span>/</span>
        <a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}" class="hover:text-emerald-700 transition">
            {{ $product->category->name }}
        </a>
        <span>/</span>
        <span class="text-stone-800 font-semibold truncate">{{ $product->name }}</span>
    </nav>

    <!-- Main Product Card -->
    <div class="bg-white rounded-3xl border border-stone-200 p-6 lg:p-10 shadow-xs mb-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 items-start">
            
            <!-- Product Gallery / Image -->
            <div class="relative rounded-2xl overflow-hidden bg-stone-100 aspect-4/3 lg:aspect-square">
                <img 
                    src="{{ $product->image_url ?? 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=800&q=80' }}" 
                    alt="{{ $product->name }}" 
                    class="w-full h-full object-cover"
                >
                <div class="absolute top-4 left-4 flex flex-col gap-2">
                    @if($product->is_organic)
                        <span class="bg-emerald-900/90 text-emerald-100 text-xs font-bold px-3 py-1 rounded-full backdrop-blur">
                            🌱 100% Certified Organic
                        </span>
                    @endif
                    @if($product->sale_price)
                        <span class="bg-rose-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-xs">
                            Seasonal Discount
                        </span>
                    @endif
                </div>
            </div>

            <!-- Details Column -->
            <div class="flex flex-col">
                <div class="mb-2">
                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-100">
                        {{ $product->category->name }}
                    </span>
                </div>

                <h1 class="font-display text-3xl sm:text-4xl font-bold text-stone-900 mb-3">
                    {{ $product->name }}
                </h1>

                <div class="flex items-baseline gap-3 mb-6">
                    <span class="text-3xl font-extrabold text-stone-900">
                        ${{ number_format($product->effective_price, 2) }}
                    </span>
                    <span class="text-sm text-stone-500 font-semibold">/ per {{ $product->unit_type }}</span>
                    @if($product->sale_price)
                        <span class="text-base text-stone-400 line-through">${{ number_format($product->price, 2) }}</span>
                    @endif
                </div>

                <!-- Farm & Freshness Info Box -->
                <div class="grid grid-cols-2 gap-4 p-4 rounded-xl bg-stone-50 border border-stone-200 mb-6 text-xs">
                    <div>
                        <span class="text-stone-400 block font-medium">Farm Origin</span>
                        <strong class="text-stone-800 text-sm">🚜 {{ $product->farm_origin ?? 'Certified Bio-Farm' }}</strong>
                    </div>
                    <div>
                        <span class="text-stone-400 block font-medium">Certification</span>
                        <strong class="text-emerald-700 text-sm">✓ {{ $product->organic_certification ?? 'USDA Certified Bio' }}</strong>
                    </div>
                    <div>
                        <span class="text-stone-400 block font-medium">Harvest Date</span>
                        <strong class="text-stone-800">{{ $product->harvest_date ? $product->harvest_date->format('M d, Y') : 'Fresh This Week' }}</strong>
                    </div>
                    <div>
                        <span class="text-stone-400 block font-medium">Availability</span>
                        <strong class="text-emerald-600">In Stock ({{ (int)$product->stock_quantity }} {{ $product->unit_type }}s)</strong>
                    </div>
                </div>

                <!-- Description -->
                <div class="prose prose-sm text-stone-600 mb-8 leading-relaxed">
                    <p>{{ $product->description ?? $product->short_description }}</p>
                </div>

                <!-- Add to Cart Form -->
                <form action="{{ route('cart.add') }}" method="POST" class="p-5 rounded-2xl bg-emerald-50/70 border border-emerald-200">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    <label class="block text-xs font-bold text-emerald-950 uppercase tracking-wider mb-2">
                        Select Order Quantity ({{ $product->unit_type }})
                    </label>

                    <div class="flex flex-col sm:flex-row gap-3">
                        @if(in_array($product->unit_type, ['kg', 'g']))
                            <select 
                                name="quantity" 
                                class="bg-white border border-emerald-300 rounded-xl px-4 py-3 text-sm font-semibold text-stone-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                            >
                                <option value="0.5">0.5 {{ $product->unit_type }} (${{ number_format($product->effective_price * 0.5, 2) }})</option>
                                <option value="1.0" selected>1.0 {{ $product->unit_type }} (${{ number_format($product->effective_price * 1.0, 2) }})</option>
                                <option value="1.5">1.5 {{ $product->unit_type }} (${{ number_format($product->effective_price * 1.5, 2) }})</option>
                                <option value="2.0">2.0 {{ $product->unit_type }} (${{ number_format($product->effective_price * 2.0, 2) }})</option>
                                <option value="3.0">3.0 {{ $product->unit_type }} (${{ number_format($product->effective_price * 3.0, 2) }})</option>
                            </select>
                        @else
                            <select 
                                name="quantity" 
                                class="bg-white border border-emerald-300 rounded-xl px-4 py-3 text-sm font-semibold text-stone-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                            >
                                <option value="1" selected>1 {{ $product->unit_type }} (${{ number_format($product->effective_price * 1, 2) }})</option>
                                <option value="2">2 {{ $product->unit_type }}s (${{ number_format($product->effective_price * 2, 2) }})</option>
                                <option value="3">3 {{ $product->unit_type }}s (${{ number_format($product->effective_price * 3, 2) }})</option>
                                <option value="5">5 {{ $product->unit_type }}s (${{ number_format($product->effective_price * 5, 2) }})</option>
                            </select>
                        @endif

                        <button 
                            type="submit" 
                            class="flex-1 bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-3 px-6 rounded-xl transition shadow-sm hover:shadow flex items-center justify-center gap-2"
                        >
                            <span class="text-lg">🛒</span>
                            <span>Add to Organic Basket</span>
                        </button>
                    </div>

                    <p class="text-[11px] text-emerald-800 mt-2.5 flex items-center gap-1.5 font-medium">
                        <span>🚚</span> Packaged fresh in biodegradable chilled totes. Free delivery above $35.
                    </p>
                </form>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
        <div>
            <h3 class="font-display text-2xl font-bold text-stone-900 mb-6">More from {{ $product->category->name }}</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $rel)
                    <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:shadow-md transition">
                        <div class="aspect-4/3 bg-stone-100 overflow-hidden relative">
                            <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" class="w-full h-full object-cover">
                        </div>
                        <div class="p-4">
                            <a href="{{ route('catalog.show', $rel->slug) }}" class="font-bold text-sm text-stone-900 hover:text-emerald-700 line-clamp-1">
                                {{ $rel->name }}
                            </a>
                            <span class="text-xs text-stone-500 block mt-1">${{ number_format($rel->effective_price, 2) }} / {{ $rel->unit_type }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

