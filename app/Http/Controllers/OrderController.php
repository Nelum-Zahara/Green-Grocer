<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Show order confirmation and live delivery tracker for authorized viewers only.
     */
    public function show(string $orderNumber): View|RedirectResponse
    {
        $order = Order::with(['items.product', 'deliverySlot'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        if (! $this->canViewOrder($order)) {
            if (Auth::check()) {
                abort(403, 'You do not have permission to view this order.');
            }

            return redirect()->route('orders.track', ['order_number' => $orderNumber])
                ->with('error', 'Please enter both your order number and email address to view full order details.');
        }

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
     * Quick tracking lookup page requiring order number + matching email verification.
     */
    public function track(Request $request): View
    {
        $order = null;
        $lookupAttempted = $request->filled('order_number') || $request->filled('email');

        if ($request->filled('order_number')) {
            $validated = $request->validate([
                'order_number' => ['required', 'string', 'max:50'],
                'email' => ['required', 'email', 'max:150'],
            ]);

            $order = Order::with(['items', 'deliverySlot'])
                ->where('order_number', trim($validated['order_number']))
                ->whereRaw('LOWER(customer_email) = ?', [strtolower(trim($validated['email']))])
                ->first();

            if ($order) {
                $verified = session()->get('verified_orders', []);
                if (! in_array($order->order_number, $verified, true)) {
                    $verified[] = $order->order_number;
                    session()->put('verified_orders', $verified);
                }
            }
        }

        return view('orders.track', compact('order', 'lookupAttempted'));
    }

    /**
     * Check whether the current visitor is allowed to view full order details.
     */
    protected function canViewOrder(Order $order): bool
    {
        $user = Auth::user();

        if ($user?->isAdmin()) {
            return true;
        }

        if ($user && $order->user_id === $user->id) {
            return true;
        }

        if ($user && $user->hasVerifiedEmail() && $order->user_id === null
            && strcasecmp($order->customer_email, $user->email) === 0) {
            return true;
        }

        $placedOrders = session()->get('placed_orders', []);
        $verifiedOrders = session()->get('verified_orders', []);

        return in_array($order->order_number, $placedOrders, true)
            || in_array($order->order_number, $verifiedOrders, true);
    }
}
