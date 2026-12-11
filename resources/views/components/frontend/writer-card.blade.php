@props([
    'writerRow',
    'showRank' => true,
])
@php
    $user = $writerRow->user;
    $avatar = !empty($user->avatar)
        ? asset($user->avatar)
        : 'https://ui-avatars.com/api/?name=' . urlencode($user->name ?? $user->username ?? 'W') . '&background=7c3aed&color=fff&size=96';
@endphp
<a href="{{ route('frontend.author.profile', $writerRow->profile_slug) }}" class="ref-writer-card">
  <div class="ref-writer-top">
    <div class="ref-writer-avatar-wrap">
      <img src="{{ $avatar }}" alt="{{ $user->name ?? $user->username }}" loading="lazy" width="44" height="44" class="ref-writer-avatar">
      @if ($showRank && isset($writerRow->rank))
        <span class="ref-writer-rank">#{{ $writerRow->rank }}</span>
      @endif
    </div>
    <div class="ref-writer-info">
      <div class="ref-writer-name">{{ $user->name ?? $user->username }}</div>
      <div class="ref-writer-genre">{{ $writerRow->top_genre ?? 'Novel' }}</div>
    </div>
    <div class="ref-writer-xp">{{ number_format($writerRow->xp) }} XP</div>
  </div>
  <div class="ref-writer-stats">
    <span>{{ number_format($writerRow->stories_count) }} Stories</span>
    <span>{{ number_format($writerRow->total_views) }} Views</span>
    <span>{{ number_format($writerRow->reactions_count) }} Likes</span>
  </div>
</a>
