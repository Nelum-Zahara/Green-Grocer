<?php

namespace App\Http\Controllers;

use App\Models\DeliverySlot;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Show checkout form.
     */
    public function index(): View|RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('catalog.index')->with('error', 'Your basket is currently empty.');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $deliveryFee = $subtotal > 35 ? 0.00 : 4.50;
        $total = $subtotal + $deliveryFee;

        $slots = DeliverySlot::where('is_active', true)->get();
        $minDate = Carbon::today()->format('Y-m-d');
        $maxDate = Carbon::today()->addDays(7)->format('Y-m-d');

        return view('checkout.index', compact('cart', 'subtotal', 'deliveryFee', 'total', 'slots', 'minDate', 'maxDate'));
    }

    /**
     * Process checkout submission.
     */
    public function store(Request $request): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('catalog.index')->with('error', 'Your basket is empty.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_email' => 'required|email|max:150',
            'customer_phone' => 'required|string|max:30',
            'delivery_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'delivery_date' => 'required|date|after_or_equal:today',
            'delivery_slot_id' => 'required|exists:delivery_slots,id',
            'delivery_notes' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cod,card,wallet',
        ]);

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $deliveryFee = $subtotal > 35 ? 0.00 : 4.50;
        $total = $subtotal + $deliveryFee;

        $order = DB::transaction(function () use ($validated, $cart, $subtotal, $deliveryFee, $total) {
            $orderNumber = 'GG-' . strtoupper(Str::random(4)) . '-' . rand(1000, 9999);

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => auth()->id() ?? null,
                'delivery_slot_id' => $validated['delivery_slot_id'],
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'delivery_address' => $validated['delivery_address'],
                'city' => $validated['city'],
                'delivery_date' => $validated['delivery_date'],
                'delivery_notes' => $validated['delivery_notes'] ?? null,
                'payment_method' => $validated['payment_method'],
                'payment_status' => $validated['payment_method'] === 'cod' ? 'pending' : 'paid',
                'status' => 'confirmed',
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'discount' => 0.00,
                'total_amount' => $total,
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'product_name' => $item['name'],
                    'unit_type' => $item['unit_type'],
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);

                // Reduce inventory stock gracefully
                Product::where('id', $item['id'])->decrement('stock_quantity', min($item['quantity'], 100));
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.show', $order->order_number)->with('success', 'Your organic order has been successfully placed!');
    }
}
