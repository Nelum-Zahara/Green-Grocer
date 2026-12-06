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
        if (! Auth::check()) {
            return redirect()->route('login')->with('info', 'Please sign in to view your profile.');
        }

        $user = Auth::user();

        // Match authenticated user's own orders, plus guest orders only if email is verified
        $orders = Order::with(['items', 'deliverySlot'])
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id);

                if ($user->hasVerifiedEmail()) {
                    $q->orWhere(function ($guestQuery) use ($user) {
                        $guestQuery->whereNull('user_id')
                            ->where('customer_email', $user->email);
                    });
                }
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

        $emailChanged = strtolower($validated['email']) !== strtolower($user->email);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();

            return back()->with('success', 'Profile updated! Please check your new email address for a verification link.');
        }

        return back()->with('success', 'Profile information updated successfully.');
    }
}
