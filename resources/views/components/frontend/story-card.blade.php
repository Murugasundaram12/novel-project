@props([
    'post',
    'badge' => null,
    'viewsOverride' => null,
])
@php
    $cover = $post->image_default
        ? asset($post->image_default)
        : ($post->image_url ?: ($post->image_big ? asset($post->image_big) : asset('assets/covers/en_mogath_theeye.svg')));
    $viewsCount = $viewsOverride !== null ? (int) $viewsOverride : (int) ($post->pageviews ?? 0);
    $authorName = $post->user?->name ?? $post->user?->username ?? 'Author';
    $categoryName = $post->category?->name ?? '';
@endphp
<a href="{{ route('frontend.post.show', $post->title_slug) }}" class="ref-story-card">
  <div class="ref-story-cover">
    <img src="{{ $cover }}" alt="{{ $post->title }}" loading="lazy" width="220" height="290">
    @if ($badge)
      <span class="ref-story-badge">{{ $badge }}</span>
    @endif
  </div>
  <div class="ref-story-body">
    @if ($categoryName)
      <span class="ref-story-genre">{{ $categoryName }}</span>
    @endif
    <h3 class="ref-story-title">{{ $post->title }}</h3>
    <div class="ref-story-meta">
      <span class="ref-story-author">{{ $authorName }}</span>
      <span class="ref-story-views">{{ number_format($viewsCount) }} views</span>
    </div>
  </div>
</a>
