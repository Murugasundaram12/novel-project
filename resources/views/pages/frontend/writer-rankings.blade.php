<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Top Ranked Writers' }}</title>
  <base href="{{ asset('/') }}">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
  <div class="app-container" style="min-height: 100vh; display: flex; flex-direction: column;">
    @include('components.frontend-header')

    <main class="main-wrapper" style="padding-top: 2rem; padding-bottom: 4rem; flex: 1;">
      <section style="background: linear-gradient(135deg, rgba(30,27,75,0.75), rgba(15,23,42,0.88)); border: 1px solid var(--border-glass); border-radius: 20px; padding: 2rem; margin-bottom: 1.75rem; backdrop-filter: blur(16px);">
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
          <div>
            <h1 style="font-size: 2rem; font-weight: 800; color: #fff; margin: 0 0 0.4rem;">Top Ranked Writers</h1>
            <p style="font-size: 0.95rem; color: var(--text-muted); margin: 0;">
              Writers ranked by reader views, reactions, stories, and engagement for {{ $periods[$period] ?? 'All Time' }}.
            </p>
          </div>
          <a href="{{ route('rankings.stories', ['period' => $period]) }}" class="action-btn" style="text-decoration: none;">
            <i data-lucide="bar-chart-2" style="width: 16px; height: 16px;"></i> View Story Rankings
          </a>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 0.55rem; margin-top: 1.35rem;">
          @foreach ($periods as $key => $label)
            <a href="{{ route('rankings.writers', ['period' => $key]) }}"
               class="pill-btn {{ $period === $key ? 'active' : '' }}"
               style="text-decoration: none;">
              {{ $label }}
            </a>
          @endforeach
        </div>
      </section>

      <section>
        @if ($writers->count() > 0)
          <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.2rem;">
            @foreach ($writers as $row)
              @php
                $writer = $row->user;
                $avatar = !empty($writer->avatar) && file_exists(public_path($writer->avatar))
                    ? asset($writer->avatar)
                    : asset('assets/covers/ponniyin_selvan.svg');
                $rankColor = match ($row->rank) {
                    1 => '#f59e0b',
                    2 => '#cbd5e1',
                    3 => '#d97706',
                    default => 'var(--primary-light)',
                };
              @endphp
              <a href="{{ route('frontend.author.profile', $row->profile_slug) }}"
                 style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 1.25rem; text-decoration: none; color: inherit; display: flex; flex-direction: column; gap: 0.95rem; box-shadow: var(--glass-shadow);">
                <div style="display: flex; align-items: center; gap: 0.9rem;">
                  <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(255,255,255,0.06); border: 1px solid var(--border-glass); display: flex; align-items: center; justify-content: center; font-weight: 800; color: {{ $rankColor }}; flex-shrink: 0;">
                    #{{ $row->rank }}
                  </div>
                  <img src="{{ $avatar }}" alt="{{ $writer->name ?: $writer->username }}"
                       style="width: 54px; height: 54px; border-radius: 12px; object-fit: cover; border: 1px solid var(--border-glow); flex-shrink: 0;">
                  <div style="min-width: 0;">
                    <h2 style="font-size: 1.05rem; font-weight: 700; color: #fff; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                      {{ $writer->name ?: $writer->username }}
                    </h2>
                    <div style="font-size: 0.78rem; color: var(--primary-light); font-weight: 600;">
                      {{ $row->stories_count }} {{ \Illuminate\Support\Str::plural('Story', $row->stories_count) }} • ★ {{ number_format($row->avg_rating, 1) }}
                    </div>
                  </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.5rem; padding-top: 0.75rem; border-top: 1px solid var(--border-glass); text-align: center;">
                  <div>
                    <div style="font-weight: 800; color: #fff; font-size: 0.95rem;">{{ number_format($row->period_views) }}</div>
                    <div style="font-size: 0.72rem; color: var(--text-dim);">Views</div>
                  </div>
                  <div>
                    <div style="font-weight: 800; color: #fff; font-size: 0.95rem;">{{ number_format($row->reactions_count) }}</div>
                    <div style="font-size: 0.72rem; color: var(--text-dim);">Reactions</div>
                  </div>
                  <div>
                    <div style="font-weight: 800; color: #fbbf24; font-size: 0.95rem;">{{ number_format($row->xp) }} XP</div>
                    <div style="font-size: 0.72rem; color: var(--text-dim);">{{ number_format($row->followers_count) }} Followers</div>
                  </div>
                </div>
              </a>
            @endforeach
          </div>
          @if (method_exists($writers, 'links') && $writers->hasPages())
            <div style="margin-top: 1.5rem;">
              {{ $writers->links() }}
            </div>
          @endif
        @else
          <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 2.5rem; text-align: center; color: var(--text-muted);">
            No writer activity recorded for {{ $periods[$period] ?? 'this period' }} yet.
          </div>
        @endif
      </section>
    </main>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>
    if (typeof lucide !== 'undefined') lucide.createIcons();
  </script>
</body>
</html>
