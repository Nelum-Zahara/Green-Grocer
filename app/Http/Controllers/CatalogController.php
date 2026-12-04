<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /**
     * Display storefront home with featured produce, categories & filters.
     */
    public function index(Request $request): View
    {
        $categories = Category::withCount([
            'products' => fn ($q) => $q->where('is_active', true),
        ])->get();

        $query = Product::with('category')->where('is_active', true);

        // Filter by category slug
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->query('category'));
            });
        }

        // Search by keyword
        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('farm_origin', 'like', "%{$search}%");
            });
        }

        // Filter by organic only
        if ($request->boolean('organic')) {
            $query->where('is_organic', true);
        }

        // Sort options
        $sort = $request->query('sort', 'featured');
        switch ($sort) {
            case 'price_low':
                $query->orderByRaw('COALESCE(NULLIF(sale_price, 0), price) ASC');
                break;
            case 'price_high':
                $query->orderByRaw('COALESCE(NULLIF(sale_price, 0), price) DESC');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'featured':
            default:
                $query->orderByDesc('is_featured')->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        $featuredCategories = Category::where('is_featured', true)->take(6)->get();

        return view('catalog.index', compact('categories', 'products', 'featuredCategories'));
    }

    /**
     * Display product details page.
     */
    public function show(string $slug): View
    {
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('catalog.show', compact('product', 'relatedProducts'));
    }
}
