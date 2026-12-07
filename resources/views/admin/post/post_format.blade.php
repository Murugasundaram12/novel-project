@extends('layouts.app')

@section('content')
<div class="post-format-page">
    <div class="post-format-header">
        <h2 class="post-format-title">Choose a Post Format</h2>
        <a href="{{ route('admin.posts.index') }}" class="post-format-back">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <span>Posts</span>
        </a>
    </div>

    <div class="post-format-grid">
        @foreach ($formats as $fmt)
            <article class="post-format-card {{ $fmt['id'] === 'audio' ? 'post-format-card--audio' : '' }} {{ !$fmt['enabled'] ? 'post-format-card--disabled' : '' }}">
                @if ($fmt['enabled'])
                    <a class="post-format-card__link"
                       href="{{ route('admin.posts.create', ['type' => $fmt['id']]) }}"
                       aria-label="Create {{ $fmt['name'] }} post"></a>
                @endif

                <div class="post-format-card__content">
                    <div class="post-format-icon" aria-hidden="true">
                        @if ($fmt['id'] === 'article')
                            <svg viewBox="0 0 48 48" fill="none"><path d="M13 5h16l10 10v27a2 2 0 0 1-2 2H13a3 3 0 0 1-3-3V8a3 3 0 0 1 3-3Z"/><path d="M28 6v11h10M17 25h15M17 31h15M17 37h10"/></svg>
                        @elseif ($fmt['id'] === 'gallery')
                            <svg viewBox="0 0 48 48" fill="none"><rect x="8" y="12" width="30" height="27" rx="3"/><rect x="14" y="6" width="28" height="27" rx="3"/><circle cx="22" cy="14" r="2"/><path d="m15 29 7-7 5 5 4-4 7 7"/></svg>
                        @elseif ($fmt['id'] === 'sorted_list')
                            <svg viewBox="0 0 48 48" fill="none"><path d="M17 12h26M17 24h26M17 36h26"/><path d="M5 9h4v6M5 21h4v6M5 33h4v6"/></svg>
                        @elseif ($fmt['id'] === 'trivia_quiz')
                            <svg viewBox="0 0 48 48" fill="none"><rect x="5" y="5" width="16" height="16" rx="4"/><path d="m9 13 3 3 6-7"/><rect x="27" y="5" width="16" height="16" rx="4"/><rect x="5" y="27" width="16" height="16" rx="4"/><rect x="27" y="27" width="16" height="16" rx="4"/></svg>
                        @elseif ($fmt['id'] === 'personality_quiz')
                            <svg viewBox="0 0 48 48" fill="none"><circle cx="13" cy="13" r="8"/><path d="m9 13 3 3 6-7M26 10h17M26 16h12"/><circle cx="13" cy="35" r="8"/><path d="m9 35 3 3 6-7M26 32h17M26 38h12"/></svg>
                        @elseif ($fmt['id'] === 'video')
                            <svg viewBox="0 0 48 48" fill="none"><circle cx="24" cy="24" r="20"/><path d="m21 16 12 8-12 8V16Z"/></svg>
                        @else
                            <svg viewBox="0 0 48 48" fill="none"><path d="M29 8v24.5a6.5 6.5 0 1 1-4-6V14l18-3v18.5a6.5 6.5 0 1 1-4-6V8l-10 2"/></svg>
                        @endif
                    </div>

                    <h3 class="post-format-card__title">{{ $fmt['name'] }}</h3>
                    <p class="post-format-card__description">{{ $fmt['description'] }}</p>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection
