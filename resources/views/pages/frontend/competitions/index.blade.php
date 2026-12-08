<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Competitions' }}</title>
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
            <h1 style="font-size: 2rem; font-weight: 800; color: #fff; margin: 0 0 0.4rem;">Writing Competitions</h1>
            <p style="font-size: 0.95rem; color: var(--text-muted); margin: 0;">Explore live, upcoming, and completed Tamil novel competitions.</p>
          </div>
          <div style="display: flex; flex-wrap: wrap; gap: 0.6rem;">
            <a href="{{ route('competitions.entry_request') }}" class="action-btn btn-primary" style="text-decoration: none;">Submit Entry Request</a>
            <a href="{{ route('competitions.winners') }}" class="action-btn" style="text-decoration: none;">All Winners</a>
          </div>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 0.55rem; margin-top: 1.35rem;">
          @foreach (['all' => 'All', 'live' => 'Live', 'upcoming' => 'Upcoming', 'completed' => 'Completed'] as $key => $label)
            <a href="{{ route('competitions.index', ['status' => $key]) }}" class="pill-btn {{ $status === $key ? 'active' : '' }}" style="text-decoration: none;">{{ $label }}</a>
          @endforeach
        </div>
      </section>

      <section>
        @if ($competitions->count() > 0)
          <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 1.25rem;">
            @foreach ($competitions as $comp)
              <article style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 18px; padding: 1.35rem; display: flex; flex-direction: column; gap: 0.75rem; box-shadow: var(--glass-shadow);">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                  <span style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: #f43f5e; background: rgba(244,63,94,0.14); padding: 0.22rem 0.6rem; border-radius: 999px;">
                    {{ $comp->badge_text ?: ($comp->category?->name ?? 'Competition') }}
                  </span>
                  <span style="font-size: 0.75rem; font-weight: 600; color: #fbbf24;">{{ $comp->daysLeftLabel() }}</span>
                </div>

                <h2 style="font-size: 1.2rem; font-weight: 700; color: #fff; margin: 0;">
                  <a href="{{ route('competitions.show', $comp->slug) }}" style="color: #fff; text-decoration: none;">{{ $comp->title }}</a>
                </h2>

                @if ($comp->description)
                  <p style="font-size: 0.86rem; color: var(--text-muted); margin: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                    {{ $comp->description }}
                  </p>
                @endif

                <div style="font-size: 0.8rem; color: var(--text-dim);">
                  {{ $comp->start_date ? $comp->start_date->format('j M Y') : '' }}
                  @if ($comp->start_date && $comp->end_date) – @endif
                  {{ $comp->end_date ? $comp->end_date->format('j M Y') : '' }}
                </div>

                <div style="display: flex; justify-content: space-between; font-size: 0.82rem; color: var(--text-main); padding-top: 0.75rem; border-top: 1px solid var(--border-glass); margin-top: auto;">
                  <span>Prize: <strong>{{ $comp->prize_pool ?: 'TBA' }}</strong></span>
                  <span>Participants: <strong>{{ $comp->participants_count ?? 0 }}</strong></span>
                </div>

                <a href="{{ route('competitions.show', $comp->slug) }}" class="action-btn btn-primary" style="text-decoration: none; justify-content: center; margin-top: 0.25rem;">
                  View Details
                </a>
              </article>
            @endforeach
          </div>
          <div style="margin-top: 1.75rem;">{{ $competitions->links() }}</div>
        @else
          <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 2.5rem; text-align: center; color: var(--text-muted);">
            No competitions found.
          </div>
        @endif
      </section>
    </main>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>if (typeof lucide !== 'undefined') lucide.createIcons();</script>
</body>
</html>
