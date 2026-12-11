<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $email = mb_strtolower(trim($validated['email']));

        $existing = NewsletterSubscriber::where('email', $email)->first();

        if ($existing) {
            if (! $existing->is_active) {
                $existing->is_active = true;
                $existing->subscribed_at = now();
                $existing->save();

                $message = 'Welcome back! Your newsletter subscription has been reactivated.';

                return $request->expectsJson()
                    ? response()->json(['status' => 'subscribed', 'message' => $message])
                    : back()->with('newsletter_success', $message);
            }

            $message = 'This email is already subscribed to our newsletter.';

            return $request->expectsJson()
                ? response()->json(['status' => 'duplicate', 'message' => $message], 409)
                : back()->with('newsletter_info', $message)->withInput();
        }

        $subscriber = new NewsletterSubscriber(['email' => $email]);
        $subscriber->is_active = true;
        $subscriber->subscribed_at = now();
        $subscriber->save();

        $message = 'Thank you for subscribing to our newsletter!';

        return $request->expectsJson()
            ? response()->json(['status' => 'subscribed', 'message' => $message], 201)
            : back()->with('newsletter_success', $message);
    }
}
