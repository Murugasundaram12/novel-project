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
     * Known crawler, link-preview, and automated HTTP client User-Agent patterns.
     */
    protected const BOT_UA_PATTERN = '/('
        . '\bbot\b|googlebot|bingbot|yandexbot|baiduspider|duckduckbot|applebot|slurp|mediapartners-google|apis-google|adsbot-google|'
        . 'crawl|spider|facebookexternalhit|facebot|twitterbot|whatsapp|telegrambot|linkedinbot|slackbot|discordbot|pinterest|'
        . 'semrushbot|ahrefsbot|mj12bot|dotbot|petalbot|bytespider|gptbot|claudebot|anthropic-ai|'
        . 'curl\/|wget\/|python-requests|python-urllib|httpx|aiohttp|go-http-client|java\/|okhttp|postmanruntime|'
        . 'headlesschrome|lighthouse|phantomjs|playwright|puppeteer|selenium'
        . ')/i';

    /**
     * Record a unique daily view for a post and increment lifetime pageviews.
     */
    public function recordPostView(Post $post, Request $request): bool
    {
        // 1. Exclude author's own views
        if (Auth::check() && (int) Auth::id() === (int) $post->user_id) {
            return false;
        }

        // 2. Ignore known bots, crawlers, and browser prefetch/prerender requests
        if ($this->isAutomatedOrPrefetchRequest($request)) {
            return false;
        }

        $viewDate = Carbon::today()->toDateString();
        $sessionKey = 'viewed_post_' . $post->id . '_' . $viewDate;

        // 3. Session-level deduplication (also prevents guest -> authenticated double counting on same day)
        if ($request->hasSession() && $request->session()->get($sessionKey)) {
            return false;
        }

        $viewerKey = $this->resolveViewerKey($request);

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
                'ip_address' => null,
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

    /**
     * Detect prefetch/prerender headers and known crawler/automated User-Agents.
     */
    protected function isAutomatedOrPrefetchRequest(Request $request): bool
    {
        foreach (['Purpose', 'X-Purpose', 'Sec-Purpose', 'X-Moz'] as $header) {
            $val = strtolower((string) $request->header($header, ''));
            if ($val !== '' && (str_contains($val, 'prefetch') || str_contains($val, 'prerender'))) {
                return true;
            }
        }

        $userAgent = trim((string) $request->userAgent());
        if ($userAgent === '') {
            return false;
        }

        return preg_match(self::BOT_UA_PATTERN, $userAgent) === 1;
    }

    /**
     * Resolve privacy-conscious daily viewer key:
     * - Authenticated users: keyed by user ID
     * - Guest visitors: keyed by salted IP hash (resistant to User-Agent rotation, no raw IP stored)
     */
    protected function resolveViewerKey(Request $request): string
    {
        if (Auth::check()) {
            return 'u:' . Auth::id();
        }

        $ip = (string) ($request->ip() ?? '0.0.0.0');

        return 'g:' . hash('sha256', $ip . '|' . (string) config('app.key'));
    }
}
