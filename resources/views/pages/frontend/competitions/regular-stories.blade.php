<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Regular Stories' }}</title>
  <base href="{{ asset('/') }}">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
  <div class="app-container" style="min-height: 100vh; display: flex; flex-direction: column;">
    @include('components.frontend-header')

    <main class="main-wrapper" style="padding-top: 2rem; padding-bottom: 4rem; flex: 1;">
      <section style="background: linear-gradient(135deg, rgba(30,27,75,0.75), rgba(15,23,42,0.88)); border: 1px solid var(--border-glass); border-radius: 20px; padding: 2rem; margin-bottom: 1.75rem;">
        <h1 style="font-size: 2rem; font-weight: 800; color: #fff; margin: 0 0 0.4rem;">Regular Stories</h1>
        <p style="font-size: 0.95rem; color: var(--text-muted); margin: 0;">Explore serialized and standalone Tamil novels.</p>
      </section>

      @if ($posts->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.2rem;">
          @foreach ($posts as $post)
            <a href="{{ route('frontend.post.show', $post->title_slug) }}" style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 1.2rem; text-decoration: none; color: inherit; display: flex; flex-direction: column; gap: 0.5rem;">
              <span style="font-size: 0.75rem; font-weight: 600; color: var(--primary-light);">{{ $post->category?->name ?? 'Story' }}</span>
              <h2 style="font-size: 1.05rem; font-weight: 700; color: #fff; margin: 0;">{{ $post->title }}</h2>
              <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: auto;">
                By {{ $post->user?->name ?: ($post->user?->username ?: 'Admin') }} • {{ number_format((int) $post->pageviews) }} Views
              </div>
            </a>
          @endforeach
        </div>
        <div style="margin-top: 1.5rem;">{{ $posts->links() }}</div>
      @else
        <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 2.5rem; text-align: center; color: var(--text-muted);">
          No regular stories found.
        </div>
      @endif
    </main>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>if (typeof lucide !== 'undefined') lucide.createIcons();</script>
</body>
</html>
