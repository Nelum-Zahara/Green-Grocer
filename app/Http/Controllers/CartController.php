<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display shopping basket.
     */
    public function index(): View
    {
        $cart = session()->get('cart', []);
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $deliveryFee = $subtotal > 35 || empty($cart) ? 0.00 : 4.50;
        $total = $subtotal + $deliveryFee;

        return view('cart.index', compact('cart', 'subtotal', 'deliveryFee', 'total'));
    }

    /**
     * Add item to cart.
     */
    public function add(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|numeric|min:0.1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = (float) ($request->quantity ?? $product->min_quantity ?? 1.0);

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => $product->effective_price,
                'unit_type' => $product->unit_type,
                'step_quantity' => (float) $product->step_quantity,
                'quantity' => $quantity,
                'image_url' => $product->image_url,
                'farm_origin' => $product->farm_origin,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', "{$product->name} added to your organic basket!");
    }

    /**
     * Update quantity of an item in the cart.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0',
        ]);

        $cart = session()->get('cart', []);
        $productId = $request->product_id;
        $quantity = (float) $request->quantity;

        if (isset($cart[$productId])) {
            if ($quantity <= 0) {
                unset($cart[$productId]);
            } else {
                $cart[$productId]['quantity'] = $quantity;
            }
            session()->put('cart', $cart);
        }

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
