<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'All Competition Stories' }}</title>
  <base href="{{ asset('/') }}">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
  <div class="app-container" style="min-height: 100vh; display: flex; flex-direction: column;">
    @include('components.frontend-header')

    <main class="main-wrapper" style="padding-top: 2rem; padding-bottom: 4rem; flex: 1;">
      <section style="background: linear-gradient(135deg, rgba(30,27,75,0.75), rgba(15,23,42,0.88)); border: 1px solid var(--border-glass); border-radius: 20px; padding: 2rem; margin-bottom: 1.75rem;">
        <h1 style="font-size: 2rem; font-weight: 800; color: #fff; margin: 0 0 0.4rem;">Competition Stories</h1>
        <p style="font-size: 0.95rem; color: var(--text-muted); margin: 0;">All approved stories participating in writing competitions.</p>
      </section>

      @if ($entries->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.2rem;">
          @foreach ($entries as $entry)
            @if ($entry->post)
              <a href="{{ route('frontend.post.show', $entry->post->title_slug) }}" style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 1.2rem; text-decoration: none; color: inherit; display: flex; flex-direction: column; gap: 0.5rem;">
                <span style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: #f43f5e;">COMPETITION • {{ $entry->competition?->title }}</span>
                <h2 style="font-size: 1.05rem; font-weight: 700; color: #fff; margin: 0;">{{ $entry->post->title }}</h2>
                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: auto;">
                  By {{ $entry->author?->name ?: $entry->author?->username }} • {{ number_format((int) $entry->post->pageviews) }} Views
                </div>
              </a>
            @endif
          @endforeach
        </div>
        <div style="margin-top: 1.5rem;">{{ $entries->links() }}</div>
      @else
        <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 2.5rem; text-align: center; color: var(--text-muted);">
          No approved competition stories yet.
        </div>
      @endif
    </main>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>if (typeof lucide !== 'undefined') lucide.createIcons();</script>
</body>
</html>
