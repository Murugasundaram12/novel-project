<?php

namespace App\Services;

use App\Models\Post;
use App\Models\PostPageview;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class ViewTrackingService
{
    /**
     * Record a unique daily view for a post and increment lifetime pageviews.
     */
    public function recordPostView(Post $post, Request $request): bool
    {
        $viewDate = Carbon::today()->toDateString();
        $viewerKey = $this->resolveViewerKey($request);
        $sessionKey = 'viewed_post_' . $post->id . '_' . $viewDate;

        if ($request->hasSession() && $request->session()->get($sessionKey)) {
            return false;
        }

        $alreadyRecorded = PostPageview::query()
            ->where('post_id', $post->id)
            ->where('viewer_key', $viewerKey)
            ->where('view_date', $viewDate)
            ->exists();

        if ($alreadyRecorded) {
            if ($request->hasSession()) {
                $request->session()->put($sessionKey, true);
            }
            return false;
        }

        try {
            PostPageview::create([
                'post_id' => $post->id,
                'post_user_id' => $post->user_id ?: 1,
                'user_id' => Auth::id(),
                'ip_address' => substr((string) ($request->ip() ?? ''), 0, 45) ?: null,
                'user_agent_hash' => hash('sha256', substr((string) $request->userAgent(), 0, 255)),
                'viewer_key' => $viewerKey,
                'view_date' => $viewDate,
            ]);
        } catch (QueryException $e) {
            if ($request->hasSession()) {
                $request->session()->put($sessionKey, true);
            }
            return false;
        }

        $post->increment('pageviews');

        if ($request->hasSession()) {
            $request->session()->put($sessionKey, true);
        }

        return true;
    }

    protected function resolveViewerKey(Request $request): string
    {
        if (Auth::check()) {
            return 'u:' . Auth::id();
        }

        $ip = (string) ($request->ip() ?? '0.0.0.0');
        $ua = substr((string) $request->userAgent(), 0, 255);

        return 'g:' . hash('sha256', $ip . '|' . $ua);
    }
}
