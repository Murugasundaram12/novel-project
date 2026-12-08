<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.frontend.contact', [
            'title' => 'Contact Us - Tamil Novels Hub',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Reject honeypot-filled automated submissions without revealing detection details
        if ($request->filled('website')) {
            return back()->with('error', 'Unable to submit your message. Please try again.');
        }

        $cleanName = $this->sanitizeInput($request->input('name'));
        $cleanEmail = trim((string) $request->input('email'));
        $cleanSubject = $this->sanitizeInput($request->input('subject'));
        $cleanMessage = $this->sanitizeInput($request->input('message'));

        $request->merge([
            'name' => $cleanName,
            'email' => $cleanEmail,
            'subject' => $cleanSubject !== '' ? $cleanSubject : null,
            'message' => $cleanMessage,
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email:rfc|max:255',
            'subject' => 'nullable|string|max:150',
            'message' => 'required|string|min:10|max:5000',
        ]);

        $msg = new ContactMessage();
        $msg->name = $validated['name'];
        $msg->email = $validated['email'];
        $msg->subject = $validated['subject'] ?? null;
        $msg->message = $validated['message'];
        $msg->is_read = false;
        $msg->read_at = null;
        $msg->save();

        return back()->with('success', 'Thank you for contacting us. Your message has been received.');
    }

    protected function sanitizeInput(?string $value): string
    {
        return trim(strip_tags((string) $value));
    }
}
