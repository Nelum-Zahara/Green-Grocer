<?php

namespace App\Http\Controllers;

use App\Models\DeliverySlot;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Show checkout form with synchronized cart and active delivery slots.
     */
    public function index(): View|RedirectResponse
    {
        $summary = CartService::syncAndSummarize();

        if (empty($summary['cart'])) {
            return redirect()->route('catalog.index')->with('error', 'Your basket is currently empty.');
        }

        $slots = DeliverySlot::where('is_active', true)->get();
        $minDate = Carbon::today()->format('Y-m-d');
        $maxDate = Carbon::today()->addDays(7)->format('Y-m-d');

        return view('checkout.index', [
            'cart' => $summary['cart'],
            'subtotal' => $summary['subtotal'],
            'deliveryFee' => $summary['deliveryFee'],
            'total' => $summary['total'],
            'slots' => $slots,
            'minDate' => $minDate,
            'maxDate' => $maxDate,
        ]);
    }

    /**
     * Process checkout submission with locked stock verification, live pricing, and slot capacity check.
     */
    public function store(Request $request): RedirectResponse
    {
        $sessionCart = session()->get('cart', []);

        if (empty($sessionCart)) {
            return redirect()->route('catalog.index')->with('error', 'Your basket is empty.');
        }

        $minDate = Carbon::today()->format('Y-m-d');
        $maxDate = Carbon::today()->addDays(7)->format('Y-m-d');

        $validated = $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_email' => 'required|email|max:150',
            'customer_phone' => 'required|string|max:30',
            'delivery_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'delivery_date' => "required|date|after_or_equal:{$minDate}|before_or_equal:{$maxDate}",
            'delivery_slot_id' => 'required|exists:delivery_slots,id',
            'delivery_notes' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cod,card',
        ]);

        try {
            $order = DB::transaction(function () use ($validated, $sessionCart) {
                $slot = DeliverySlot::where('id', $validated['delivery_slot_id'])
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if (! $slot) {
                    throw ValidationException::withMessages([
                        'delivery_slot_id' => 'The selected delivery slot is currently unavailable.',
                    ]);
                }

                $bookedCount = Order::where('delivery_slot_id', $slot->id)
                    ->whereDate('delivery_date', $validated['delivery_date'])
                    ->where('status', '!=', 'cancelled')
                    ->count();

                if ($bookedCount >= $slot->max_orders) {
                    throw ValidationException::withMessages([
                        'delivery_slot_id' => 'This delivery time slot is fully booked for the selected date. Please pick another slot or date.',
                    ]);
                }

                $productIds = array_map('intval', array_keys($sessionCart));
                $products = Product::whereIn('id', $productIds)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $lineItems = [];
                $subtotal = 0.0;

                foreach ($sessionCart as $productId => $item) {
                    $product = $products->get((int) $productId);
                    $qty = round((float) ($item['quantity'] ?? 0), 2);

                    if (! $product || ! $product->isInStock()) {
                        $name = $item['name'] ?? 'One of the items';
                        throw ValidationException::withMessages([
                            'cart' => "{$name} is no longer available or is out of stock.",
                        ]);
                    }

                    if ($qty < (float) $product->min_quantity) {
                        throw ValidationException::withMessages([
                            'cart' => "Minimum order quantity for {$product->name} is {$product->formatQuantity((float) $product->min_quantity)}.",
                        ]);
                    }

                    if ($qty > (float) $product->stock_quantity) {
                        throw ValidationException::withMessages([
                            'cart' => "Insufficient stock for {$product->name}. Only {$product->formatQuantity((float) $product->stock_quantity)} available.",
                        ]);
                    }

                    $unitPrice = $product->effective_price;
                    $lineSubtotal = round($unitPrice * $qty, 2);
                    $subtotal += $lineSubtotal;

                    $lineItems[] = [
                        'product' => $product,
                        'quantity' => $qty,
                        'unit_price' => $unitPrice,
                        'subtotal' => $lineSubtotal,
                    ];
                }

                $subtotal = round($subtotal, 2);
                $deliveryFee = $subtotal > 35 ? 0.00 : 4.50;
                $total = round($subtotal + $deliveryFee, 2);

                do {
                    $orderNumber = 'GG-' . strtoupper(Str::random(4)) . '-' . rand(1000, 9999);
                } while (Order::where('order_number', $orderNumber)->exists());

                $order = Order::create([
                    'order_number' => $orderNumber,
                    'user_id' => auth()->id(),
                    'delivery_slot_id' => $slot->id,
                    'customer_name' => $validated['customer_name'],
                    'customer_email' => $validated['customer_email'],
                    'customer_phone' => $validated['customer_phone'],
                    'delivery_address' => $validated['delivery_address'],
                    'city' => $validated['city'],
                    'delivery_date' => $validated['delivery_date'],
                    'delivery_notes' => $validated['delivery_notes'] ?? null,
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => 'pending',
                    'status' => 'confirmed',
                    'subtotal' => $subtotal,
                    'delivery_fee' => $deliveryFee,
                    'discount' => 0.00,
                    'total_amount' => $total,
                ]);

                foreach ($lineItems as $line) {
                    /** @var Product $product */
                    $product = $line['product'];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'unit_type' => $product->unit_type,
                        'unit_price' => $line['unit_price'],
                        'quantity' => $line['quantity'],
                        'subtotal' => $line['subtotal'],
                    ]);

                    $product->decrement('stock_quantity', $line['quantity']);
                }

                return $order;
            });
        } catch (ValidationException $e) {
            $cartError = $e->errors()['cart'][0] ?? null;
            if ($cartError) {
                CartService::syncAndSummarize();

                return redirect()->route('cart.index')->with('error', $cartError);
            }

            throw $e;
        }

        session()->forget('cart');
        session()->push('placed_orders', $order->order_number);

        return redirect()->route('orders.show', $order->order_number)
            ->with('success', 'Your organic order has been successfully placed!');
    }
}
