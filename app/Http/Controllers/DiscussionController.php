<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\Discussion;
use App\Models\DiscussionReply;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DiscussionController extends Controller
{
    protected function sanitizeInput(?string $value): string
    {
        return trim(strip_tags((string) $value));
    }

    protected function canManageDiscussion(Discussion $discussion): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        return (int) $discussion->user_id === (int) $user->id
            || checkUserPermission('manage_comments');
    }

    public function index(): View
    {
        $discussions = Discussion::publiclyVisible()
            ->with(['user', 'competition'])
            ->withCount('replies')
            ->orderByDesc('is_pinned')
            ->orderByDesc('id')
            ->paginate(15);

        $competitions = Auth::check()
            ? Competition::orderByDesc('id')->get()
            : collect();

        return view('pages.frontend.discussions.index', [
            'title' => 'Discussions - Tamil Novels Hub',
            'discussions' => $discussions,
            'competitions' => $competitions,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'title' => $this->sanitizeInput($request->input('title')),
            'body' => $this->sanitizeInput($request->input('body')),
        ]);

        $validated = $request->validate([
            'title' => 'required|string|min:3|max:255',
            'competition_id' => 'nullable|integer|exists:competitions,id',
            'body' => 'required|string|min:5|max:5000',
        ]);

        $discussion = Discussion::create([
            'competition_id' => $validated['competition_id'] ?? null,
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => Discussion::generateUniqueSlug($validated['title']),
            'body' => $validated['body'],
            'status' => Discussion::STATUS_OPEN,
        ]);

        return redirect()->route('discussions.show', $discussion->slug)
            ->with('success', 'Discussion topic created.');
    }

    public function show(string $slug): View
    {
        $discussion = Discussion::publiclyVisible()
            ->where('slug', $slug)
            ->with(['user', 'competition', 'replies.user'])
            ->firstOrFail();

        $discussion->increment('views_count');

        return view('pages.frontend.discussions.show', [
            'title' => $discussion->title . ' - Discussions',
            'discussion' => $discussion,
        ]);
    }

    public function update(Request $request, string $slug): RedirectResponse
    {
        $discussion = Discussion::publiclyVisible()
            ->where('slug', $slug)
            ->firstOrFail();

        if (!$this->canManageDiscussion($discussion)) {
            abort(403, 'Unauthorized.');
        }

        $request->merge([
            'title' => $this->sanitizeInput($request->input('title')),
            'body' => $this->sanitizeInput($request->input('body')),
        ]);

        $validated = $request->validate([
            'title' => 'required|string|min:3|max:255',
            'body' => 'required|string|min:5|max:5000',
        ]);

        $newSlug = $validated['title'] !== $discussion->title
            ? Discussion::generateUniqueSlug($validated['title'], $discussion->id)
            : $discussion->slug;

        $discussion->update([
            'title' => $validated['title'],
            'slug' => $newSlug,
            'body' => $validated['body'],
        ]);

        return redirect()->route('discussions.show', $discussion->slug)
            ->with('success', 'Discussion updated.');
    }

    public function destroy(string $slug): RedirectResponse
    {
        $discussion = Discussion::publiclyVisible()
            ->where('slug', $slug)
            ->firstOrFail();

        if (!$this->canManageDiscussion($discussion)) {
            abort(403, 'Unauthorized.');
        }

        DB::transaction(function () use ($discussion) {
            $discussion->replies()->delete();
            $discussion->delete();
        });

        return redirect()->route('discussions.index')
            ->with('success', 'Discussion deleted.');
    }

    public function reply(Request $request, string $slug): RedirectResponse
    {
        $discussion = Discussion::publiclyVisible()
            ->where('slug', $slug)
            ->firstOrFail();

        if ($discussion->status !== Discussion::STATUS_OPEN) {
            return back()->with('error', 'This discussion is closed.');
        }

        $request->merge([
            'body' => $this->sanitizeInput($request->input('body')),
        ]);

        $validated = $request->validate([
            'body' => 'required|string|min:2|max:3000',
        ]);

        DiscussionReply::create([
            'discussion_id' => $discussion->id,
            'user_id' => Auth::id(),
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Reply posted.');
    }

    public function destroyReply(string $slug, DiscussionReply $reply): RedirectResponse
    {
        $discussion = Discussion::publiclyVisible()
            ->where('slug', $slug)
            ->firstOrFail();

        if ((int) $reply->discussion_id !== (int) $discussion->id) {
            abort(404);
        }

        $user = Auth::user();
        if (!$user || ((int) $reply->user_id !== (int) $user->id && !checkUserPermission('manage_comments'))) {
            abort(403, 'Unauthorized.');
        }

        $reply->delete();

        return redirect()->route('discussions.show', $discussion->slug)
            ->with('success', 'Reply deleted.');
    }
}
