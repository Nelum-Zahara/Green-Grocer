@extends('layouts.admin')

@section('admin_content')
<div class="space-y-6">
    
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-stone-900">Manage Farm Produce & Goods</h1>
            <p class="text-xs text-stone-500 mt-1">Control products, stock batches, pricing per unit, and organic certifications.</p>
        </div>

        <a 
            href="{{ route('admin.products.create') }}" 
            class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2 self-start sm:self-auto"
        >
            <span>➕</span>
            <span>Add New Produce</span>
        </a>
    </div>

    <!-- Filters Strip -->
    <div class="bg-white rounded-2xl border border-stone-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.products.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 text-xs">
            <div>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Search product or farm origin..." 
                    class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 text-stone-800 focus:bg-white focus:outline-none focus:border-emerald-600"
                >
            </div>

            <div>
                <select 
                    name="category" 
                    class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 text-stone-800 focus:bg-white focus:outline-none focus:border-emerald-600"
                >
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <select 
                    name="stock_status" 
                    class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 text-stone-800 focus:bg-white focus:outline-none focus:border-emerald-600"
                >
                    <option value="">All Stock Levels</option>
                    <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Low Stock (≤ 15 units)</option>
                    <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Out of Stock (0 units)</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 bg-stone-800 hover:bg-stone-900 text-white font-bold py-2 px-3 rounded-xl transition text-center">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'category', 'stock_status']))
                    <a href="{{ route('admin.products.index') }}" class="px-3 py-2 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl font-bold transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-3xl border border-stone-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-stone-50 text-stone-500 uppercase tracking-wider font-semibold border-b border-stone-200">
                    <tr>
                        <th class="py-3.5 px-4">Produce</th>
                        <th class="py-3.5 px-4">Category</th>
                        <th class="py-3.5 px-4">Pricing</th>
                        <th class="py-3.5 px-4">Stock</th>
                        <th class="py-3.5 px-4">Farm & Cert</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-stone-50/70 transition">
                            <!-- Image + Title -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <img 
                                        src="{{ $product->image_url ?? 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=120&q=80' }}" 
                                        alt="{{ $product->name }}" 
                                        class="w-12 h-12 rounded-xl object-cover bg-stone-100 flex-shrink-0"
                                    >
                                    <div>
                                        <a href="{{ route('catalog.show', $product->slug) }}" target="_blank" class="font-bold text-stone-900 hover:text-emerald-700 transition">
                                            {{ $product->name }}
                                        </a>
                                        <span class="text-[10px] text-stone-400 block">Unit: {{ $product->unit_type }} • Step: {{ $product->step_quantity }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Category -->
                            <td class="py-3.5 px-4 font-semibold text-stone-700">
                                {{ $product->category->name }}
                            </td>

                            <!-- Price -->
                            <td class="py-3.5 px-4">
                                <strong class="text-stone-900">${{ number_format($product->price, 2) }}</strong>
                                <span class="text-stone-400 text-[10px]">/ {{ $product->unit_type }}</span>
                                @if($product->sale_price)
                                    <span class="block text-[10px] text-rose-600 font-bold">Sale: ${{ number_format($product->sale_price, 2) }}</span>
                                @endif
                            </td>

                            <!-- Stock -->
                            <td class="py-3.5 px-4">
                                <span class="font-extrabold {{ $product->stock_quantity <= 15 ? 'text-amber-700' : 'text-stone-900' }}">
                                    {{ (float) $product->stock_quantity }} {{ $product->unit_type }}s
                                </span>
                                @if($product->stock_quantity <= 15)
                                    <span class="block text-[10px] text-amber-600 font-bold">Low Stock</span>
                                @endif
                            </td>

                            <!-- Farm Origin & Organic -->
                            <td class="py-3.5 px-4">
                                @if($product->is_organic)
                                    <span class="inline-block bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded-full mb-1">
                                        🌱 100% Organic
                                    </span>
                                @endif
                                <span class="block text-[10px] text-stone-500 truncate max-w-[150px]">
                                    🚜 {{ $product->farm_origin ?? 'Standard Farm' }}
                                </span>
                            </td>

                            <!-- Status Toggle -->
                            <td class="py-3.5 px-4">
                                <form action="{{ route('admin.products.toggle-status', $product->id) }}" method="POST">
                                    @csrf
                                    <button 
                                        type="submit" 
                                        class="px-2.5 py-1 rounded-full text-[10px] font-bold transition {{ $product->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-stone-100 text-stone-400 border border-stone-200 hover:bg-stone-200' }}"
                                    >
                                        {{ $product->is_active ? '● Active' : '○ Inactive' }}
                                    </button>
                                </form>
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a 
                                        href="{{ route('admin.products.edit', $product->id) }}" 
                                        class="px-2.5 py-1 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-lg font-bold transition text-xs"
                                    >
                                        Edit
                                    </a>

                                    <form 
                                        action="{{ route('admin.products.destroy', $product->id) }}" 
                                        method="POST" 
                                        onsubmit="return confirm('Are you sure you want to delete {{ addslashes($product->name) }}?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button 
                                            type="submit" 
                                            class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg font-bold transition text-xs"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-stone-400">
                                No products found. <a href="{{ route('admin.products.create') }}" class="text-emerald-700 underline font-bold">Add your first produce item</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-4 border-t border-stone-200">
                {{ $products->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

