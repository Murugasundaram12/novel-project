<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');
        if (!in_array($status, ['all', 'unread', 'read'], true)) {
            $status = 'all';
        }

        $search = trim((string) $request->query('q', ''));

        $query = ContactMessage::query();

        if ($status === 'unread') {
            $query->unread();
        } elseif ($status === 'read') {
            $query->read();
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('subject', 'like', '%' . $search . '%');
            });
        }

        $messages = $query
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.contact_messages.index', [
            'title' => 'Contact Messages',
            'messages' => $messages,
            'status' => $status,
            'search' => $search,
            'unreadCount' => ContactMessage::unread()->count(),
        ]);
    }

    public function markRead(ContactMessage $message): RedirectResponse
    {
        $message->is_read = true;
        $message->read_at = now();
        $message->save();

        return back()->with('success', 'Message marked as read.');
    }

    public function markUnread(ContactMessage $message): RedirectResponse
    {
        $message->is_read = false;
        $message->read_at = null;
        $message->save();

        return back()->with('success', 'Message marked as unread.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return back()->with('success', 'Contact message deleted.');
    }

    public function bulkDelete(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:contact_messages,id',
        ]);

        DB::transaction(function () use ($validated) {
            ContactMessage::whereIn('id', $validated['ids'])->delete();
        });

        return back()->with('success', 'Selected contact messages deleted.');
    }
}
