<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? $competition->title }}</title>
  <base href="{{ asset('/') }}">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
  <div class="app-container" style="min-height: 100vh; display: flex; flex-direction: column;">
    @include('components.frontend-header')

    <main class="main-wrapper" style="padding-top: 2rem; padding-bottom: 4rem; flex: 1;">
      <section style="background: linear-gradient(135deg, rgba(30,27,75,0.78), rgba(15,23,42,0.9)); border: 1px solid var(--border-glass); border-radius: 20px; padding: 2rem; margin-bottom: 2rem; overflow: hidden;">
        @if (!empty($competition->cover_image))
          <div style="margin-bottom: 1.35rem; border-radius: 14px; overflow: hidden; border: 1px solid var(--border-glass); max-height: 280px;">
            <img src="{{ asset($competition->cover_image) }}" alt="{{ $competition->title }}" style="width: 100%; max-height: 280px; object-fit: cover; display: block;">
          </div>
        @endif
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
          <div>
            <span style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #f43f5e; background: rgba(244,63,94,0.14); padding: 0.25rem 0.65rem; border-radius: 999px;">
              {{ $competition->badge_text ?: ucfirst($competition->status) }}
            </span>
            <h1 style="font-size: 2rem; font-weight: 800; color: #fff; margin: 0.6rem 0 0.4rem;">{{ $competition->title }}</h1>
            @if ($competition->description)
              <p style="font-size: 0.95rem; color: var(--text-muted); max-width: 760px;">{{ $competition->description }}</p>
            @endif
          </div>
          <a href="{{ route('competitions.entry_request') }}" class="action-btn btn-primary" style="text-decoration: none;">
            Submit Entry Request
          </a>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 1.5rem; margin-top: 1.25rem; font-size: 0.88rem; color: var(--text-main);">
          <span>Status: <strong style="text-transform: capitalize;">{{ $competition->status }}</strong> ({{ $competition->daysLeftLabel() }})</span>
          <span>Prize Pool: <strong>{{ $competition->formattedPrizePool() }}</strong></span>
          <span>Participants: <strong>{{ $competition->participants_count ?? 0 }}</strong></span>
          @if ($competition->start_date || $competition->end_date)
            <span>Dates: <strong>{{ optional($competition->start_date)->format('j M Y') }} – {{ optional($competition->end_date)->format('j M Y') }}</strong></span>
          @endif
        </div>
      </section>

      @if (!empty($competition->rules))
        <section style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 1.5rem; margin-bottom: 2rem;">
          <h2 style="font-size: 1.2rem; font-weight: 700; color: #fff; margin: 0 0 0.75rem;">Competition Rules</h2>
          <div style="color: var(--text-muted); font-size: 0.92rem; line-height: 1.7;">{!! $competition->rules !!}</div>
        </section>
      @endif

      @if ($winners->count() > 0)
        <section style="margin-bottom: 2rem;">
          <h2 style="font-size: 1.35rem; font-weight: 700; color: #fbbf24; margin-bottom: 1rem;">Winners</h2>
          <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1rem;">
            @foreach ($winners as $winner)
              @php $wPrize = $winner->resolvedPrizeDisplay(); @endphp
              <div style="background: linear-gradient(135deg, rgba(245,158,11,0.14), rgba(15,23,42,0.8)); border: 1px solid rgba(245,158,11,0.4); border-radius: 16px; padding: 1.25rem;">
                <div style="font-size: 0.8rem; font-weight: 800; color: #fbbf24; margin-bottom: 0.35rem; display: flex; justify-content: space-between; gap: 0.5rem;">
                  <span>★ #{{ $wPrize->position ?? $winner->winner_rank ?? 1 }} {{ $wPrize->title ?: 'Winner' }}</span>
                  @if (!empty($wPrize->formatted))
                    <span style="color: #6ee7b7;">{{ $wPrize->formatted }}</span>
                  @endif
                </div>
                @if ($winner->post)
                  <a href="{{ route('frontend.post.show', $winner->post->title_slug) }}" style="font-size: 1.05rem; font-weight: 700; color: #fff; text-decoration: none;">
                    {{ $winner->post->title }}
                  </a>
                @endif
                <div style="font-size: 0.82rem; color: var(--text-muted); margin-top: 0.35rem;">
                  By {{ $winner->author?->name ?: $winner->author?->username }}
                </div>
              </div>
            @endforeach
          </div>
        </section>
      @endif

      <section style="margin-bottom: 2rem;">
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 1rem;">
          <div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #fff; margin: 0 0 0.25rem;">
              Competition Leaderboard
              @if ($competition->isFrozen())
                <span style="margin-left: 0.5rem; font-size: 0.72rem; font-weight: 700; background: rgba(99,102,241,0.2); color: #a5b4fc; padding: 0.2rem 0.6rem; border-radius: 999px; vertical-align: middle;">
                  Final Frozen Rankings • {{ $competition->frozen_at->format('j M Y, H:i') }}
                </span>
              @endif
            </h2>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0;">
              Normalized score out of 100 across approved entries — <strong>Views: 60%</strong> • <strong>Comments: 20%</strong> • <strong>Reactions: 20%</strong>
            </p>
          </div>
        </div>

        @if (isset($leaderboard) && $leaderboard->count() > 0)
          <div style="display: flex; flex-direction: column; gap: 0.85rem;">
            @foreach ($leaderboard as $row)
              @php
                $story = $row->post;
                $cover = $story?->image_default
                    ? asset($story->image_default)
                    : ($story?->image_url ?: ($story?->image_big ? asset($story->image_big) : asset('assets/covers/en_mogath_theeye.svg')));
                $authorName = $row->author?->name ?: ($row->author?->username ?: 'Author');
                $rankColor = match ($row->rank) {
                    1 => '#f59e0b',
                    2 => '#cbd5e1',
                    3 => '#d97706',
                    default => 'var(--primary-light)',
                };
              @endphp
              <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 1rem 1.25rem;">
                <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
                  <div style="width: 42px; height: 42px; border-radius: 12px; background: rgba(255,255,255,0.06); border: 1px solid var(--border-glass); display: flex; align-items: center; justify-content: center; font-weight: 800; color: {{ $rankColor }}; flex-shrink: 0;">
                    #{{ $row->rank }}
                  </div>

                  @if ($story)
                    <a href="{{ route('frontend.post.show', $story->title_slug) }}" style="flex-shrink: 0;">
                      <img src="{{ $cover }}" alt="{{ $story->title }}" style="width: 54px; height: 72px; object-fit: cover; border-radius: 10px; border: 1px solid var(--border-glass);">
                    </a>
                  @endif

                  <div style="flex: 1; min-width: 200px;">
                    @if ($story)
                      <h3 style="font-size: 1.02rem; font-weight: 700; margin: 0 0 0.25rem;">
                        <a href="{{ route('frontend.post.show', $story->title_slug) }}" style="color: #fff; text-decoration: none;">{{ $story->title }}</a>
                      </h3>
                    @endif
                    <div style="font-size: 0.8rem; color: var(--text-muted);">
                      By {{ $authorName }} • {{ number_format($row->raw_views) }} Views • {{ number_format($row->raw_comments) }} Comments • {{ number_format($row->raw_reactions) }} Reactions
                    </div>
                  </div>

                  <div style="text-align: right; margin-left: auto; flex-shrink: 0;">
                    <div style="font-size: 1.25rem; font-weight: 800; color: #fbbf24;">{{ number_format($row->final_score, 1) }} <span style="font-size: 0.78rem; color: var(--text-dim); font-weight: 600;">/ 100</span></div>
                    <div style="font-size: 0.72rem; color: var(--text-dim);">Computed Score</div>
                  </div>
                </div>

                <details style="margin-top: 0.8rem; padding-top: 0.7rem; border-top: 1px solid rgba(255,255,255,0.07);">
                  <summary style="cursor: pointer; font-size: 0.8rem; font-weight: 600; color: var(--primary-light); user-select: none;">
                    Score Breakdown
                  </summary>
                  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 0.75rem; margin-top: 0.75rem; font-size: 0.8rem;">
                    <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--border-glass); border-radius: 10px; padding: 0.65rem 0.85rem;">
                      <div style="color: var(--text-dim); font-size: 0.72rem;">Views (60% Weight)</div>
                      <div style="color: #fff; font-weight: 700; margin-top: 0.15rem;">{{ number_format($row->raw_views) }} raw • {{ number_format($row->views_scaled, 1) }} scaled</div>
                      <div style="color: var(--primary-light); font-weight: 700; margin-top: 0.1rem;">Contribution: {{ number_format($row->views_score, 1) }} pts</div>
                    </div>
                    <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--border-glass); border-radius: 10px; padding: 0.65rem 0.85rem;">
                      <div style="color: var(--text-dim); font-size: 0.72rem;">Comments (20% Weight)</div>
                      <div style="color: #fff; font-weight: 700; margin-top: 0.15rem;">{{ number_format($row->raw_comments) }} raw • {{ number_format($row->comments_scaled, 1) }} scaled</div>
                      <div style="color: var(--primary-light); font-weight: 700; margin-top: 0.1rem;">Contribution: {{ number_format($row->comments_score, 1) }} pts</div>
                    </div>
                    <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--border-glass); border-radius: 10px; padding: 0.65rem 0.85rem;">
                      <div style="color: var(--text-dim); font-size: 0.72rem;">Reactions (20% Weight)</div>
                      <div style="color: #fff; font-weight: 700; margin-top: 0.15rem;">{{ number_format($row->raw_reactions) }} raw • {{ number_format($row->reactions_scaled, 1) }} scaled</div>
                      <div style="color: var(--primary-light); font-weight: 700; margin-top: 0.1rem;">Contribution: {{ number_format($row->reactions_score, 1) }} pts</div>
                    </div>
                  </div>
                </details>
              </div>
            @endforeach
          </div>
        @else
          <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 14px; padding: 1.5rem; color: var(--text-muted);">
            No eligible approved entries to rank yet.
          </div>
        @endif
      </section>

      <section style="margin-bottom: 2rem;">
        <h2 style="font-size: 1.35rem; font-weight: 700; color: #fff; margin-bottom: 1rem;">Approved Entries ({{ $entries->count() }})</h2>
        @if ($entries->count() > 0)
          <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.1rem;">
            @foreach ($entries as $entry)
              @if ($entry->post)
                <a href="{{ route('frontend.post.show', $entry->post->title_slug) }}" style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 14px; padding: 1.1rem; text-decoration: none; color: inherit; display: block;">
                  <div style="font-size: 0.74rem; color: var(--primary-light); font-weight: 600; margin-bottom: 0.25rem;">
                    {{ $entry->post->category?->name ?? 'Story' }}
                  </div>
                  <h3 style="font-size: 1.02rem; font-weight: 700; color: #fff; margin: 0 0 0.4rem;">{{ $entry->post->title }}</h3>
                  <div style="font-size: 0.8rem; color: var(--text-muted);">
                    By {{ $entry->author?->name ?: $entry->author?->username }} • {{ number_format((int) $entry->post->pageviews) }} Views
                  </div>
                </a>
              @endif
            @endforeach
          </div>
        @else
          <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 14px; padding: 1.5rem; color: var(--text-muted);">
            No approved entries yet.
          </div>
        @endif
      </section>
    </main>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>if (typeof lucide !== 'undefined') lucide.createIcons();</script>
</body>
</html>
