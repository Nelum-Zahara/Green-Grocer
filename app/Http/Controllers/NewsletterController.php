<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    /**
     * Persist a newsletter email subscription.
     */
    public function subscribe(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('newsletter', [
            'email' => ['required', 'email', 'max:150'],
        ]);

        $subscriber = NewsletterSubscriber::firstOrCreate([
            'email' => strtolower(trim($validated['email'])),
        ]);

        $message = $subscriber->wasRecentlyCreated
            ? 'Thank you for subscribing to fresh farm harvest updates!'
            : 'You are already subscribed to our fresh harvest updates!';

        return back()->with('success', $message);
    }
}
