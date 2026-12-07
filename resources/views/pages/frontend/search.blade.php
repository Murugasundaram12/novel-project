<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title }}</title>
  <base href="{{ asset('/') }}">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
  <div class="app-container" style="min-height: 100vh; display: flex; flex-direction: column;">
    @include('components.frontend-header')

    <main class="main-wrapper" style="padding-top: 2rem; padding-bottom: 4rem; flex: 1;">
      <section style="background: linear-gradient(135deg, rgba(30,27,75,0.7), rgba(15,23,42,0.85)); border: 1px solid var(--border-glass); border-radius: 20px; padding: 2rem; margin-bottom: 2rem; backdrop-filter: blur(16px);">
        <h1 style="font-size: 1.85rem; font-weight: 800; color: #fff; margin-bottom: 0.75rem;">
          @if ($query !== '')
            Search Results for "{{ $query }}"
          @else
            Search Novels &amp; Stories
          @endif
        </h1>

        <form action="{{ route('frontend.search') }}" method="GET" style="display: flex; gap: 0.65rem; max-width: 560px; flex-wrap: wrap;">
          <input type="text" name="q" value="{{ $query }}" placeholder="Search novels, stories, keywords..."
                 class="search-input"
                 style="flex: 1; min-width: 200px; background: rgba(15,23,42,0.75); border: 1px solid var(--border-glass); border-radius: 10px; padding: 0.65rem 1rem; color: #fff;">
          <button type="submit" class="action-btn btn-primary" style="padding: 0.65rem 1.25rem;">
            <i data-lucide="search" style="width: 16px; height: 16px;"></i> Search
          </button>
        </form>
      </section>

      <section>
        <div class="novels-grid category-novels-layout category-novels-layout--block-2">
          @forelse ($posts as $post)
            <article class="novel-3d-card category-novel-card">
              <a class="category-novel-link card-inner" href="{{ route('frontend.post.show', $post->title_slug) }}">
                <div class="category-novel-cover">
                  <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="book-cover-img" />
                </div>
                <div class="category-novel-info">
                  <h3 class="category-novel-title">{{ $post->title }}</h3>
                  <p class="category-novel-author">{{ $post->user->name ?? 'Admin' }}</p>
                  <div class="category-novel-meta">
                    <span>{{ strtoupper(str_replace('_', ' ', $post->post_type)) }}</span>
                    <span style="color: #f59e0b; font-weight: 700;">★ {{ $post->ratings_count > 0 ? number_format((float) $post->ratings_avg_rating, 1) : '0.0' }} ({{ (int) ($post->ratings_count ?? 0) }})</span>
                  </div>
                </div>
              </a>
            </article>
          @empty
            <p class="category-novels-empty">No matching posts found{{ $query !== '' ? ' for "' . e($query) . '"' : '' }}.</p>
          @endforelse
        </div>

        @if ($posts->hasPages())
          <div style="margin-top: 2rem;">
            {{ $posts->links() }}
          </div>
        @endif
      </section>
    </main>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>
    if (window.lucide) lucide.createIcons();
  </script>
</body>
</html>
