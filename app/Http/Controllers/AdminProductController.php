<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminProductController extends Controller
{
    /**
     * Display listing of products.
     */
    public function index(Request $request): View
    {
        $query = Product::with('category')->latest();

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('farm_origin', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->query('category'));
        }

        if ($request->filled('stock_status')) {
            if ($request->query('stock_status') === 'low') {
                $query->where('stock_quantity', '<=', 15);
            } elseif ($request->query('stock_status') === 'out') {
                $query->where('stock_quantity', '<=', 0);
            }
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * Show form for creating a new product.
     */
    public function create(): View
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:200',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            'sale_price' => 'nullable|numeric|min:0.01|lt:price',
            'unit_type' => 'required|string|in:kg,g,bunch,piece,pack,litre',
            'step_quantity' => 'required|numeric|min:0.05',
            'min_quantity' => 'required|numeric|min:0.05',
            'stock_quantity' => 'required|numeric|min:0',
            'is_organic' => 'boolean',
            'organic_certification' => 'nullable|string|max:150',
            'farm_origin' => 'nullable|string|max:150',
            'harvest_date' => 'nullable|date',
            'image_url' => 'nullable|url|max:500',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }
        $validated['slug'] = $slug;

        $validated['is_organic'] = $request->boolean('is_organic');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active', true);

        // Fallback default image if none provided
        if (empty($validated['image_url'])) {
            $validated['image_url'] = 'https://images.unsplash.com/photo-1619566636858-adf3ef46400b?auto=format&fit=crop&w=600&q=80';
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', "Product '{$validated['name']}' has been created successfully!");
    }

    /**
     * Show form for editing product.
     */
    public function edit(Product $product): View
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update product in storage.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:200',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            'sale_price' => 'nullable|numeric|min:0.01|lt:price',
            'unit_type' => 'required|string|in:kg,g,bunch,piece,pack,litre',
            'step_quantity' => 'required|numeric|min:0.05',
            'min_quantity' => 'required|numeric|min:0.05',
            'stock_quantity' => 'required|numeric|min:0',
            'is_organic' => 'boolean',
            'organic_certification' => 'nullable|string|max:150',
            'farm_origin' => 'nullable|string|max:150',
            'harvest_date' => 'nullable|date',
            'image_url' => 'nullable|url|max:500',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['is_organic'] = $request->boolean('is_organic');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', "Product '{$product->name}' updated successfully.");
    }

    /**
     * Delete product.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', "Product '{$name}' deleted from catalog.");
    }

    /**
     * Quick toggle active status.
     */
    public function toggleStatus(Product $product): RedirectResponse
    {
        $product->update(['is_active' => !$product->is_active]);
        $statusStr = $product->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Product '{$product->name}' has been {$statusStr}.");
    }
}
