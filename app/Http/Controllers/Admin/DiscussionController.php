<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discussion;
use App\Models\DiscussionReply;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DiscussionController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');
        if (!in_array($status, ['all', 'open', 'closed', 'pinned'], true)) {
            $status = 'all';
        }

        $query = Discussion::query()
            ->with(['user', 'competition', 'replies.user'])
            ->withCount('replies');

        if ($status === 'open') {
            $query->where('status', Discussion::STATUS_OPEN);
        } elseif ($status === 'closed') {
            $query->where('status', Discussion::STATUS_CLOSED);
        } elseif ($status === 'pinned') {
            $query->where('is_pinned', true);
        }

        $discussions = $query
            ->orderByDesc('is_pinned')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.discussions.index', [
            'title' => 'Discussions Moderation',
            'discussions' => $discussions,
            'status' => $status,
        ]);
    }

    public function close(Discussion $discussion): RedirectResponse
    {
        $discussion->status = Discussion::STATUS_CLOSED;
        $discussion->save();

        return back()->with('success', 'Discussion closed.');
    }

    public function reopen(Discussion $discussion): RedirectResponse
    {
        $discussion->status = Discussion::STATUS_OPEN;
        $discussion->save();

        return back()->with('success', 'Discussion reopened.');
    }

    public function pin(Discussion $discussion): RedirectResponse
    {
        $discussion->is_pinned = true;
        $discussion->save();

        return back()->with('success', 'Discussion pinned.');
    }

    public function unpin(Discussion $discussion): RedirectResponse
    {
        $discussion->is_pinned = false;
        $discussion->save();

        return back()->with('success', 'Discussion unpinned.');
    }

    public function destroy(Discussion $discussion): RedirectResponse
    {
        DB::transaction(function () use ($discussion) {
            $discussion->replies()->delete();
            $discussion->delete();
        });

        return back()->with('success', 'Discussion deleted.');
    }

    public function destroyReply(Discussion $discussion, DiscussionReply $reply): RedirectResponse
    {
        if ((int) $reply->discussion_id !== (int) $discussion->id) {
            abort(404);
        }

        $reply->delete();

        return back()->with('success', 'Reply deleted.');
    }
}
