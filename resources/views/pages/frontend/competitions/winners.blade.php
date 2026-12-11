<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Competition Winners' }}</title>
  <base href="{{ asset('/') }}">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
  <div class="app-container" style="min-height: 100vh; display: flex; flex-direction: column;">
    @include('components.frontend-header')

    <main class="main-wrapper" style="padding-top: 2rem; padding-bottom: 4rem; flex: 1;">
      <section style="background: linear-gradient(135deg, rgba(30,27,75,0.75), rgba(15,23,42,0.88)); border: 1px solid var(--border-glass); border-radius: 20px; padding: 2rem; margin-bottom: 1.75rem;">
        <h1 style="font-size: 2rem; font-weight: 800; color: #fff; margin: 0 0 0.4rem;">Competition Winners</h1>
        <p style="font-size: 0.95rem; color: var(--text-muted); margin: 0;">Celebrating winning Tamil novelists and competition stories.</p>
      </section>

      @if ($winners->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.2rem;">
          @foreach ($winners as $winner)
            @php $wPrize = $winner->resolvedPrizeDisplay(); @endphp
            <article style="background: var(--bg-card); border: 1px solid rgba(245,158,11,0.35); border-radius: 16px; padding: 1.35rem; display: flex; flex-direction: column; gap: 0.5rem;">
              <div style="font-size: 0.8rem; font-weight: 800; color: #fbbf24; display: flex; justify-content: space-between; gap: 0.5rem;">
                <span>★ #{{ $wPrize->position ?? $winner->winner_rank ?? 1 }} {{ $wPrize->title ?: 'Winner' }}</span>
                @if (!empty($wPrize->formatted))
                  <span style="color: #6ee7b7;">{{ $wPrize->formatted }}</span>
                @elseif (!empty($wPrize->legacy_pool) && $wPrize->legacy_pool !== 'TBA')
                  <span style="color: #6ee7b7;">{{ $wPrize->legacy_pool }}</span>
                @endif
              </div>
              <div style="font-size: 0.78rem; color: var(--primary-light);">{{ $winner->competition?->title }}</div>
              @if ($winner->post)
                <h2 style="font-size: 1.1rem; font-weight: 700; margin: 0.2rem 0;">
                  <a href="{{ route('frontend.post.show', $winner->post->title_slug) }}" style="color: #fff; text-decoration: none;">{{ $winner->post->title }}</a>
                </h2>
              @endif
              <div style="font-size: 0.82rem; color: var(--text-muted); margin-top: auto;">
                By {{ $winner->author?->name ?: $winner->author?->username }}
              </div>
            </article>
          @endforeach
        </div>
        <div style="margin-top: 1.5rem;">{{ $winners->links() }}</div>
      @else
        <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 2.5rem; text-align: center; color: var(--text-muted);">
          No competition winners announced yet.
        </div>
      @endif
    </main>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>if (typeof lucide !== 'undefined') lucide.createIcons();</script>
</body>
</html>
