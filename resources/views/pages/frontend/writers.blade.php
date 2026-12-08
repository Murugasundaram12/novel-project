<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Writers - Suja Chandran Novels' }}</title>
  <base href="{{ asset('/') }}">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
  <div class="app-container" style="min-height: 100vh; display: flex; flex-direction: column;">
    @include('components.frontend-header')

    <main class="main-wrapper" style="padding-top: 2rem; padding-bottom: 4rem; flex: 1;">
      <section style="background: linear-gradient(135deg, rgba(30,27,75,0.7), rgba(15,23,42,0.85)); border: 1px solid var(--border-glass); border-radius: 20px; padding: 2rem; margin-bottom: 2rem; backdrop-filter: blur(16px);">
        <h1 style="font-size: 2rem; font-weight: 800; color: #fff; margin-bottom: 0.5rem;">Writers &amp; Authors</h1>
        <p style="font-size: 0.95rem; color: var(--text-muted); margin-bottom: 1.25rem;">
          Explore talented Tamil novelists and story writers on Suja Chandran Novels.
        </p>

        <form action="{{ route('writers.index') }}" method="GET" style="display: flex; gap: 0.65rem; max-width: 520px; flex-wrap: wrap;">
          <input type="text" name="q" value="{{ $search }}" placeholder="Search writers by name..."
                 class="nav-search-field" style="flex: 1; min-width: 200px;">
          <button type="submit" class="action-btn btn-primary" style="padding: 0.6rem 1.2rem;">
            <i data-lucide="search" style="width: 15px; height: 15px;"></i> Search
          </button>
        </form>
      </section>

      <section>
        @if ($writers->count() > 0)
          <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.25rem;">
            @foreach ($writers as $writer)
              <a href="{{ $writer->profile_url }}"
                 style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 1.25rem; text-decoration: none; color: inherit; display: flex; flex-direction: column; gap: 0.9rem; box-shadow: var(--glass-shadow); transition: transform 0.2s, border-color 0.2s;"
                 onmouseover="this.style.transform='translateY(-3px)'; this.style.borderColor='var(--border-glow)';"
                 onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='var(--border-glass)';">
                <div style="display: flex; align-items: center; gap: 0.9rem;">
                  <img src="{{ $writer->avatar_url }}" alt="{{ $writer->author_name }}"
                       style="width: 58px; height: 58px; border-radius: 12px; object-fit: cover; border: 1px solid var(--border-glow); flex-shrink: 0;">
                  <div style="min-width: 0;">
                    <h2 style="font-size: 1.05rem; font-weight: 700; color: var(--text-main); margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                      {{ $writer->author_name }}
                    </h2>
                    <span style="font-size: 0.78rem; color: var(--primary-light); font-weight: 600;">
                      {{ $writer->published_posts_count ?? 0 }} {{ \Illuminate\Support\Str::plural('Story', $writer->published_posts_count ?? 0) }}
                    </span>
                  </div>
                </div>

                <p style="font-size: 0.84rem; color: var(--text-muted); line-height: 1.5; margin: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                  {{ $writer->bio_text }}
                </p>

                <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.76rem; color: var(--text-dim); padding-top: 0.65rem; border-top: 1px solid var(--border-glass); margin-top: auto;">
                  <span>{{ number_format((int) ($writer->followers_count ?? 0)) }} Followers</span>
                  <span>{{ number_format((int) ($writer->story_views_sum ?? 0)) }} Views</span>
                </div>
              </a>
            @endforeach
          </div>

          @if ($writers->hasPages())
            <div style="margin-top: 2rem;">
              {{ $writers->links() }}
            </div>
          @endif
        @else
          <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 14px; padding: 3rem; text-align: center; color: var(--text-muted);">
            No writers found matching your search.
          </div>
        @endif
      </section>
    </main>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>if (window.lucide) lucide.createIcons();</script>
</body>
</html>
