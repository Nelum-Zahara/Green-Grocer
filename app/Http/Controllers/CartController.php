<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display shopping basket synchronized with live product prices & stock.
     */
    public function index(): View
    {
        $summary = CartService::syncAndSummarize();

        if ($summary['adjusted']) {
            session()->flash('info', 'Your basket was refreshed with latest product availability and pricing.');
        }

        return view('cart.index', [
            'cart' => $summary['cart'],
            'subtotal' => $summary['subtotal'],
            'deliveryFee' => $summary['deliveryFee'],
            'total' => $summary['total'],
        ]);
    }

    /**
     * Add item to cart after verifying active status and stock.
     */
    public function add(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|numeric|min:0.1',
        ]);

        $product = Product::where('id', $request->product_id)
            ->where('is_active', true)
            ->first();

        if (! $product || ! $product->isInStock()) {
            return back()->with('error', 'This product is currently unavailable or out of stock.');
        }

        $quantity = round((float) ($request->quantity ?? $product->min_quantity ?? 1.0), 2);
        $minQty = (float) $product->min_quantity;

        if ($quantity < $minQty) {
            return back()->with('error', "Minimum order quantity for {$product->name} is {$product->formatQuantity($minQty)}.");
        }

        $cart = session()->get('cart', []);
        $existingQty = isset($cart[$product->id]) ? (float) $cart[$product->id]['quantity'] : 0.0;
        $newQty = round($existingQty + $quantity, 2);

        if ($newQty > (float) $product->stock_quantity) {
            return back()->with('error', "Only {$product->formatQuantity((float) $product->stock_quantity)} of {$product->name} available in stock.");
        }

        $cart[$product->id] = CartService::formatCartItem($product, $newQty);
        session()->put('cart', $cart);

        return back()->with('success', "{$product->name} added to your organic basket!");
    }

    /**
     * Update quantity of an item in the cart with stock and min-quantity validation.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0',
        ]);

        $cart = session()->get('cart', []);
        $productId = (int) $request->product_id;
        $quantity = round((float) $request->quantity, 2);

        if (! isset($cart[$productId])) {
            return back();
        }

        if ($quantity <= 0) {
            unset($cart[$productId]);
            session()->put('cart', $cart);

            return back()->with('success', 'Item removed from basket.');
        }

        $product = Product::where('id', $productId)->where('is_active', true)->first();

        if (! $product || ! $product->isInStock()) {
            unset($cart[$productId]);
            session()->put('cart', $cart);

            return back()->with('error', 'Item was removed because it is no longer available.');
        }

        $minQty = (float) $product->min_quantity;
        if ($quantity < $minQty) {
            return back()->with('error', "Minimum order quantity for {$product->name} is {$product->formatQuantity($minQty)}.");
        }

        if ($quantity > (float) $product->stock_quantity) {
            return back()->with('error', "Only {$product->formatQuantity((float) $product->stock_quantity)} of {$product->name} available in stock.");
        }

        $cart[$productId] = CartService::formatCartItem($product, $quantity);
        session()->put('cart', $cart);

        return back()->with('success', 'Basket updated successfully.');
    }

    /**
     * Remove item from cart.
     */
    public function remove(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required',
        ]);

        $cart = session()->get('cart', []);
        $productId = $request->product_id;

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Item removed from basket.');
    }

    /**
     * Empty entire basket.
     */
    public function clear(): RedirectResponse
    {
        session()->forget('cart');

        return back()->with('success', 'Basket cleared.');
    }
}
