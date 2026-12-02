<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display customer account profile & recent orders.
     */
    public function show(): View|RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('info', 'Please sign in to view your profile.');
        }

        $user = Auth::user();

        // Fetch orders associated with user_id or matching customer_email
        $orders = Order::with(['items', 'deliverySlot'])
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('customer_email', $user->email);
            })
            ->latest()
            ->paginate(10);

        return view('profile.show', compact('user', 'orders'));
    }

    /**
     * Update user profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile information updated successfully.');
    }
}
