@extends('layouts.admin')

@section('admin_content')
<div class="max-w-3xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.products.index') }}" class="text-xs text-stone-500 hover:text-emerald-700 transition flex items-center gap-1 mb-1">
                <span>←</span> Back to Product Catalog
            </a>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-stone-900">Edit: {{ $product->name }}</h1>
            <p class="text-xs text-stone-500 mt-1">Update stock levels, unit pricing, or organic certifications.</p>
        </div>

        <a href="{{ route('catalog.show', $product->slug) }}" target="_blank" class="text-xs font-bold text-emerald-700 hover:underline">
            View Live in Shop ↗
        </a>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- 1. Basic Details -->
        <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-8 shadow-xs space-y-4 text-xs">
            <h2 class="font-display text-base font-bold text-stone-900 mb-2">1. Basic Produce Information</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block font-semibold text-stone-700 mb-1">Product Title *</label>
                    <input 
                        type="text" 
                        name="name" 
                        value="{{ old('name', $product->name) }}" 
                        required 
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600"
                    >
                    @error('name') <span class="text-rose-600 block mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Category *</label>
                    <select 
                        name="category_id" 
                        required
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600"
                    >
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->icon ?? '🥗' }} {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Unit of Measurement *</label>
                    <select 
                        name="unit_type" 
                        required
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600"
                    >
                        @foreach(['kg' => 'Kilogram (kg)', 'g' => 'Gram (g)', 'bunch' => 'Bunch', 'piece' => 'Piece / Each', 'pack' => 'Pack / Punnet', 'litre' => 'Litre'] as $uKey => $uLabel)
                            <option value="{{ $uKey }}" {{ old('unit_type', $product->unit_type) == $uKey ? 'selected' : '' }}>
                                {{ $uLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-semibold text-stone-700 mb-1">Short Tagline</label>
                    <input 
                        type="text" 
                        name="short_description" 
                        value="{{ old('short_description', $product->short_description) }}" 
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-semibold text-stone-700 mb-1">Full Description</label>
                    <textarea 
                        name="description" 
                        rows="3" 
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600"
                    >{{ old('description', $product->description) }}</textarea>
                </div>
            </div>
        </div>

        <!-- 2. Pricing & Quantities -->
        <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-8 shadow-xs space-y-4 text-xs">
            <h2 class="font-display text-base font-bold text-stone-900 mb-2">2. Pricing & Stock Inventory</h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Regular Price ($) *</label>
                    <input 
                        type="number" 
                        step="0.01" 
                        name="price" 
                        value="{{ old('price', $product->price) }}" 
                        required 
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600 font-bold"
                    >
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Special Sale Price ($)</label>
                    <input 
                        type="number" 
                        step="0.01" 
                        name="sale_price" 
                        value="{{ old('sale_price', $product->sale_price) }}" 
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600"
                    >
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Current Stock Quantity *</label>
                    <input 
                        type="number" 
                        step="1" 
                        name="stock_quantity" 
                        value="{{ old('stock_quantity', $product->stock_quantity) }}" 
                        required 
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600 font-bold"
                    >
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Cart Step Quantity *</label>
                    <input 
                        type="number" 
                        step="0.05" 
                        name="step_quantity" 
                        value="{{ old('step_quantity', $product->step_quantity) }}" 
                        required 
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600"
                    >
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Minimum Order Quantity *</label>
                    <input 
                        type="number" 
                        step="0.05" 
                        name="min_quantity" 
                        value="{{ old('min_quantity', $product->min_quantity) }}" 
                        required 
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600"
                    >
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Harvest Date</label>
                    <input 
                        type="date" 
                        name="harvest_date" 
                        value="{{ old('harvest_date', $product->harvest_date ? $product->harvest_date->format('Y-m-d') : '') }}" 
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600"
                    >
                </div>
            </div>
        </div>

        <!-- 3. Farm & Image -->
        <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-8 shadow-xs space-y-4 text-xs">
            <h2 class="font-display text-base font-bold text-stone-900 mb-2">3. Farm Origin & Image</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Farm Origin</label>
                    <input 
                        type="text" 
                        name="farm_origin" 
                        value="{{ old('farm_origin', $product->farm_origin) }}" 
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600"
                    >
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Certification Standard</label>
                    <input 
                        type="text" 
                        name="organic_certification" 
                        value="{{ old('organic_certification', $product->organic_certification) }}" 
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-semibold text-stone-700 mb-1">Image URL</label>
                    <input 
                        type="url" 
                        name="image_url" 
                        value="{{ old('image_url', $product->image_url) }}" 
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600"
                    >
                </div>
            </div>

            <!-- Toggles -->
            <div class="pt-4 border-t border-stone-100 flex flex-wrap gap-6">
                <label class="flex items-center gap-2 cursor-pointer font-semibold text-stone-800">
                    <input type="checkbox" name="is_organic" value="1" {{ old('is_organic', $product->is_organic) ? 'checked' : '' }} class="rounded text-emerald-600 focus:ring-emerald-500">
                    <span>🌱 100% Certified Organic</span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer font-semibold text-stone-800">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded text-emerald-600 focus:ring-emerald-500">
                    <span>⭐ Feature on Homepage</span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer font-semibold text-stone-800">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded text-emerald-600 focus:ring-emerald-500">
                    <span>✓ Active (Visible in Storefront)</span>
                </label>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-xl border border-stone-300 text-stone-700 hover:bg-stone-50 font-bold text-xs transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs transition shadow-xs">
                Update Produce Details
            </button>
        </div>
    </form>

</div>
@endsection

