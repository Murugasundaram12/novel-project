<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Story Rankings' }}</title>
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
            <h1 style="font-size: 2rem; font-weight: 800; color: #fff; margin: 0 0 0.4rem;">Story Rankings</h1>
            <p style="font-size: 0.95rem; color: var(--text-muted); margin: 0;">
              Most read stories ranked by unique views for {{ $periods[$period] ?? 'This Week' }}.
            </p>
          </div>
          <a href="{{ route('rankings.writers', ['period' => $period]) }}" class="action-btn" style="text-decoration: none;">
            <i data-lucide="award" style="width: 16px; height: 16px;"></i> View Writer Rankings
          </a>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 0.55rem; margin-top: 1.35rem;">
          @foreach ($periods as $key => $label)
            <a href="{{ route('rankings.stories', ['period' => $key]) }}"
               class="pill-btn {{ $period === $key ? 'active' : '' }}"
               style="text-decoration: none;">
              {{ $label }}
            </a>
          @endforeach
        </div>
      </section>

      <section>
        @if ($stories->count() > 0)
          <div style="display: flex; flex-direction: column; gap: 0.95rem;">
            @foreach ($stories as $story)
              @php
                $cover = $story->image_default
                    ? asset($story->image_default)
                    : ($story->image_url ?: ($story->image_big ? asset($story->image_big) : asset('assets/covers/en_mogath_theeye.svg')));
                $authorName = $story->user?->name ?: ($story->user?->username ?: 'Admin');
                $authorSlug = $story->user?->slug ?: ($story->user?->username ?: $story->user_id);
                $rankColor = match ($story->rank) {
                    1 => '#f59e0b',
                    2 => '#cbd5e1',
                    3 => '#d97706',
                    default => 'var(--primary-light)',
                };
              @endphp
              <article style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 1rem 1.25rem; display: flex; align-items: center; gap: 1.1rem; flex-wrap: wrap; box-shadow: var(--glass-shadow);">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(255,255,255,0.06); border: 1px solid var(--border-glass); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; color: {{ $rankColor }}; flex-shrink: 0;">
                  #{{ $story->rank }}
                </div>

                <a href="{{ route('frontend.post.show', $story->title_slug) }}" style="flex-shrink: 0;">
                  <img src="{{ $cover }}" alt="{{ $story->title }}"
                       style="width: 64px; height: 84px; object-fit: cover; border-radius: 10px; border: 1px solid var(--border-glass);">
                </a>

                <div style="flex: 1; min-width: 220px;">
                  <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                    @if ($story->category)
                      <a href="{{ route('frontend.category', $story->category->name_slug) }}"
                         style="font-size: 0.75rem; font-weight: 600; color: var(--primary-light); text-decoration: none; background: rgba(168,85,247,0.14); padding: 0.15rem 0.55rem; border-radius: 999px;">
                        {{ $story->category->name }}
                      </a>
                    @endif
                    <span style="font-size: 0.75rem; color: var(--text-dim);">
                      By
                      @if ($story->user)
                        <a href="{{ route('frontend.author.profile', $authorSlug) }}" style="color: var(--text-main); text-decoration: none; font-weight: 600;">
                          {{ $authorName }}
                        </a>
                      @else
                        {{ $authorName }}
                      @endif
                    </span>
                  </div>

                  <h2 style="font-size: 1.1rem; font-weight: 700; margin: 0 0 0.35rem;">
                    <a href="{{ route('frontend.post.show', $story->title_slug) }}" style="color: #fff; text-decoration: none;">
                      {{ $story->title }}
                    </a>
                  </h2>

                  @if (!empty($story->summary))
                    <p style="font-size: 0.84rem; color: var(--text-muted); margin: 0; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">
                      {{ $story->summary }}
                    </p>
                  @endif
                </div>

                <div style="display: flex; align-items: center; gap: 1.25rem; margin-left: auto; font-size: 0.85rem; color: var(--text-muted);">
                  <div style="text-align: right;">
                    <div style="font-weight: 800; font-size: 1.05rem; color: #fff;">{{ number_format((int) $story->period_views) }}</div>
                    <div style="font-size: 0.72rem; color: var(--text-dim);">{{ $period === 'all' ? 'Total Views' : ($periods[$period] . ' Views') }}</div>
                  </div>
                  <div style="text-align: right;">
                    <div style="font-weight: 700; color: #fbbf24;">★ {{ number_format((float) ($story->ratings_avg_rating ?? 0), 1) }}</div>
                    <div style="font-size: 0.72rem; color: var(--text-dim);">{{ (int) ($story->ratings_count ?? 0) }} Ratings</div>
                  </div>
                </div>
              </article>
            @endforeach
          </div>
          @if (method_exists($stories, 'links') && $stories->hasPages())
            <div style="margin-top: 1.5rem;">
              {{ $stories->links() }}
            </div>
          @endif
        @else
          <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 2.5rem; text-align: center; color: var(--text-muted);">
            No story views recorded for {{ $periods[$period] ?? 'this period' }} yet.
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
