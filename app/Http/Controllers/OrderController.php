<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Show order confirmation and live delivery tracker.
     */
    public function show(string $orderNumber): View
    {
        $order = Order::with(['items.product', 'deliverySlot'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        $statuses = [
            'pending' => ['label' => 'Order Received', 'step' => 1, 'desc' => 'We have received your order details.'],
            'confirmed' => ['label' => 'Confirmed by Farm', 'step' => 2, 'desc' => 'Produce is reserved from our farm partners.'],
            'packing' => ['label' => 'Eco-Packing', 'step' => 3, 'desc' => 'Carefully packed in biodegradable temperature-safe bags.'],
            'out_for_delivery' => ['label' => 'Out for Delivery', 'step' => 4, 'desc' => 'Driver is en route to your doorstep.'],
            'delivered' => ['label' => 'Delivered Fresh', 'step' => 5, 'desc' => 'Delivered to your requested drop point.'],
        ];

        return view('orders.show', compact('order', 'statuses'));
    }

    /**
     * Quick tracking lookup page.
     */
    public function track(Request $request): View
    {
        $order = null;
        if ($request->filled('order_number')) {
            $order = Order::with(['items', 'deliverySlot'])
                ->where('order_number', trim($request->order_number))
                ->first();
        }

        return view('orders.track', compact('order'));
    }
}
