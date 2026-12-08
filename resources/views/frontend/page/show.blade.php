<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title }}</title>
  <meta name="description" content="{{ Str::limit($page->description ?? $page->title, 160) }}">
  <meta name="keywords" content="{{ $page->keywords }}">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-950 text-white min-h-screen">
  <div class="app-container" style="min-height: 100vh; display: flex; flex-direction: column;">
    @include('components.frontend-header')

    <main style="max-width: 900px; margin: 3rem auto; padding: 0 1.5rem; width: 100%; flex: 1;">
    <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 16px; padding: 2.5rem; box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4);">
      <h1 style="font-size: 2.2rem; font-weight: 800; color: #fff; margin-bottom: 1.5rem; line-height: 1.3; border-bottom: 2px solid #8b5cf6; padding-bottom: 0.75rem;">
        {{ $page->title }}
      </h1>

      <div class="page-content" style="font-size: 1.1rem; line-height: 1.8; color: #cbd5e1;">
        @if ($page->content)
          {!! $page->content !!}
        @else
          <p>{{ $page->description ?? 'No content available for this page.' }}</p>
        @endif
      </div>

      @if (in_array($page->slug, ['contact-us', 'contact-us-en'], true))
        <div style="margin-top: 1.75rem;">
          <a href="{{ route('contact.show') }}"
             style="display: inline-flex; align-items: center; gap: 8px; padding: 0.7rem 1.35rem; border-radius: 10px; background: linear-gradient(135deg, #8b5cf6, #6366f1); color: #fff; text-decoration: none; font-weight: 700; font-size: 0.95rem;">
            Send a Message via Contact Form →
          </a>
        </div>
      @endif

      <div style="margin-top: 2.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.08); display: flex; justify-content: space-between; align-items: center;">
        <a href="{{ url('/') }}" style="display: inline-flex; align-items: center; gap: 8px; color: #a78bfa; text-decoration: none; font-weight: 600;">
          <i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i> முகப்புப் பக்கம் (Home)
        </a>
        <span style="color: #64748b; font-size: 0.85rem;">Last updated: {{ $page->updated_at->format('M d, Y') }}</span>
      </div>
    </div>
    </main>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>
    if (typeof lucide !== 'undefined') {
      lucide.createIcons();
    }
  </script>
</body>
</html>

