<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CartService
{
    /**
     * Synchronize the session cart against live database products and calculate totals.
     *
     * @return array{cart: array<int, array<string, mixed>>, subtotal: float, deliveryFee: float, total: float, adjusted: bool}
     */
    public static function syncAndSummarize(): array
    {
        $sessionCart = session()->get('cart', []);

        if (empty($sessionCart)) {
            return [
                'cart' => [],
                'subtotal' => 0.0,
                'deliveryFee' => 0.0,
                'total' => 0.0,
                'adjusted' => false,
            ];
        }

        /** @var Collection<int, Product> $products */
        $products = Product::whereIn('id', array_keys($sessionCart))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $syncedCart = [];
        $adjusted = false;
        $subtotal = 0.0;

        foreach ($sessionCart as $productId => $item) {
            $product = $products->get((int) $productId);
            if (! $product || ! $product->isInStock()) {
                $adjusted = true;
                continue;
            }

            $qty = min((float) $item['quantity'], (float) $product->stock_quantity);
            $qty = max($qty, (float) $product->min_quantity);
            if ($qty > (float) $product->stock_quantity) {
                $adjusted = true;
                continue;
            }

            if ($qty !== (float) $item['quantity'] || (float) ($item['price'] ?? 0) !== $product->effective_price) {
                $adjusted = true;
            }

            $syncedCart[$product->id] = self::formatCartItem($product, $qty);
            $subtotal += $product->effective_price * $qty;
        }

        if ($adjusted) {
            session()->put('cart', $syncedCart);
        }

        $deliveryFee = $subtotal > 35 || empty($syncedCart) ? 0.00 : 4.50;

        return [
            'cart' => $syncedCart,
            'subtotal' => round($subtotal, 2),
            'deliveryFee' => $deliveryFee,
            'total' => round($subtotal + $deliveryFee, 2),
            'adjusted' => $adjusted,
        ];
    }

    /**
     * Format a product and quantity into the session cart payload.
     *
     * @return array<string, mixed>
     */
    public static function formatCartItem(Product $product, float $quantity): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => $product->effective_price,
            'unit_type' => $product->unit_type,
            'step_quantity' => (float) $product->step_quantity,
            'min_quantity' => (float) $product->min_quantity,
            'stock_quantity' => (float) $product->stock_quantity,
            'quantity' => $quantity,
            'image_url' => $product->image_url,
            'farm_origin' => $product->farm_origin,
        ];
    }
}
