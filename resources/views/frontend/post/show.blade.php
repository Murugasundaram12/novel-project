<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title }}</title>
  <meta name="description" content="{{ Str::limit($post->summary ?? $post->title, 160) }}">
  <meta name="keywords" content="{{ $post->keywords }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @php
    $seoPostImage = $post->image_default
        ? asset($post->image_default)
        : ($post->image_url ?: ($post->image_big ? asset($post->image_big) : asset('assets/covers/en_mogath_theeye.svg')));
  @endphp
  <x-frontend.seo-meta
    :title="$title"
    :description="$post->summary ?? $post->title"
    :canonical="route('frontend.post.show', $post->title_slug)"
    type="article"
    :image="$seoPostImage" />

  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>

  <style>
    /* Reactions styling */
    .reaction-box {
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 1.75rem;
      margin-bottom: 2.5rem;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }
    .reaction-title {
      font-size: 1.1rem;
      font-weight: 700;
      color: #1f2937;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 1.25rem;
      text-align: center;
    }
    .reactions-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 1rem;
    }
    .reaction-btn {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-width: 75px;
      padding: 0.75rem 0.6rem;
      background: #f9fafb;
      border: 1px solid #e5e7eb;
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.2s ease-in-out;
      user-select: none;
    }
    .reaction-btn:hover {
      background: #f3f4f6;
      transform: translateY(-2px);
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.07);
    }
    .reaction-btn.active {
      background: #fdf2f8;
      border-color: #ec4899;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(236, 72, 153, 0.15);
    }
    .reaction-emoji {
      font-size: 1.75rem;
      line-height: 1;
      margin-bottom: 0.35rem;
    }
    .reaction-label {
      font-size: 0.75rem;
      font-weight: 600;
      color: #4b5563;
      margin-bottom: 0.2rem;
    }
    .reaction-btn.active .reaction-label {
      color: #db2777;
    }
    .reaction-count {
      font-size: 0.75rem;
      font-weight: 700;
      color: #6b7280;
      background: #e5e7eb;
      padding: 1px 7px;
      border-radius: 9999px;
    }
    .reaction-btn.active .reaction-count {
      background: #fbcfe8;
      color: #9d174d;
    }

    /* Reference Comments Box styling */
    .comments-reference-container {
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
      padding: 2rem 2.25rem;
      margin-bottom: 3rem;
    }
    .comments-tab-header {
      position: relative;
      margin-bottom: 2rem;
    }
    .comments-tab-badge {
      display: inline-block;
      background-color: #e91e63;
      color: #ffffff;
      font-weight: 700;
      font-size: 0.85rem;
      padding: 6px 18px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      border-top-left-radius: 4px;
      border-top-right-radius: 4px;
    }
    .comments-tab-line {
      height: 2px;
      background-color: #e91e63;
      width: 100%;
      margin-top: -1px;
    }
    .comment-field-label {
      display: block;
      font-size: 0.875rem;
      font-weight: 600;
      color: #222222;
      margin-bottom: 0.5rem;
    }
    .comment-input {
      width: 100%;
      padding: 0.75rem 1rem;
      border-radius: 4px;
      border: 1px solid #d1d5db;
      background: #ffffff;
      color: #111827;
      font-size: 0.875rem;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
      box-sizing: border-box;
    }
    .comment-input:focus {
      border-color: #a855f7;
      box-shadow: 0 0 0 1px #a855f7;
    }
    .btn-post-comment {
      background-color: #a855f7;
      color: #ffffff;
      font-weight: 600;
      font-size: 0.875rem;
      padding: 0.65rem 1.6rem;
      border-radius: 4px;
      border: none;
      cursor: pointer;
      transition: background-color 0.2s ease-in-out;
    }
    .btn-post-comment:hover {
      background-color: #9333ea;
    }
    .comment-success-msg {
      display: none;
      color: #059669;
      font-size: 0.875rem;
      font-weight: 500;
      margin-top: 1rem;
      align-items: center;
      gap: 6px;
    }
    .comment-success-msg svg {
      width: 18px;
      height: 18px;
      color: #059669;
      flex-shrink: 0;
    }

    /* 5-Star Rating & Reviews Section */
    .rating-summary-grid {
      display: grid;
      grid-template-columns: 260px 1fr;
      gap: 2rem;
      align-items: start;
    }
    @media (max-width: 768px) {
      .rating-summary-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
      }
    }
    .rating-score-card {
      background: #f9fafb;
      border: 1px solid #e5e7eb;
      border-radius: 10px;
      padding: 1.25rem;
    }
    .rating-big-number {
      font-size: 2.5rem;
      font-weight: 800;
      color: #111827;
      line-height: 1;
    }
    .rating-dist-row {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 0.78rem;
      color: #4b5563;
      margin-bottom: 6px;
    }
    .rating-dist-bar-bg {
      flex: 1;
      height: 8px;
      background: #e5e7eb;
      border-radius: 999px;
      overflow: hidden;
    }
    .rating-dist-bar-fill {
      height: 100%;
      background: linear-gradient(90deg, #f59e0b, #fbbf24);
      border-radius: 999px;
      transition: width 0.3s ease;
    }
    .rating-stars-input {
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .rating-star-btn {
      background: transparent;
      border: none;
      padding: 2px;
      cursor: pointer;
      color: #d1d5db;
      font-size: 1.75rem;
      line-height: 1;
      transition: transform 0.12s ease, color 0.12s ease;
    }
    .rating-star-btn:hover {
      transform: scale(1.12);
    }
    .rating-star-btn.active,
    .rating-star-btn.hover {
      color: #f59e0b;
    }
    .rating-status-pill {
      display: inline-flex;
      align-items: center;
      padding: 2px 8px;
      border-radius: 999px;
      font-size: 0.72rem;
      font-weight: 600;
    }
    .rating-status-pill--pending {
      background: #fef3c7;
      color: #92400e;
    }
    .rating-status-pill--approved {
      background: #d1fae5;
      color: #065f46;
    }
    .rating-status-pill--rejected {
      background: #fee2e2;
      color: #991b1b;
    }

    /* Article Navigation (Previous / Next Article) */
    .article-nav-wrapper {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
      margin-bottom: 2rem;
      flex-wrap: wrap;
    }
    .btn-nav-article {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 0.7rem 1.4rem;
      background: #ffffff;
      color: #1f2937;
      border: 1px solid #e5e7eb;
      border-radius: 6px;
      font-weight: 600;
      font-size: 0.88rem;
      text-decoration: none;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
      transition: all 0.2s ease-in-out;
    }
    .btn-nav-article:hover {
      background: #f9fafb;
      border-color: #d1d5db;
      color: #9333ea;
      transform: translateY(-1px);
      box-shadow: 0 3px 6px rgba(0, 0, 0, 0.08);
    }
    .btn-nav-article.disabled {
      background: #f3f4f6;
      color: #9ca3af;
      border-color: #e5e7eb;
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
    }

    /* Author Section Box (Image 2) */
    .post-author-card {
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      padding: 1.5rem 1.75rem;
      margin-bottom: 2.75rem;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
      transition: border-color 0.2s;
    }
    .post-author-card:hover {
      border-color: #d8b4fe;
    }
    .author-link-wrap {
      display: flex;
      align-items: center;
      gap: 1.25rem;
      text-decoration: none;
      color: inherit;
    }
    .author-avatar-sq {
      width: 72px;
      height: 72px;
      border-radius: 8px;
      overflow: hidden;
      flex-shrink: 0;
      background: #28103c;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.12);
    }
    .author-avatar-sq img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .author-heading-name {
      font-size: 1.15rem;
      font-weight: 700;
      color: #8b5cf6;
      margin: 0 0 0.35rem;
      transition: color 0.15s;
    }
    .author-link-wrap:hover .author-heading-name {
      color: #7c3aed;
      text-decoration: underline;
    }
    .author-sub-bio {
      font-size: 0.88rem;
      color: #4b5563;
      margin: 0;
      font-weight: 500;
    }

    /* Related Posts Grid (Image 2 - 3 columns) */
    .related-posts-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.25rem;
      margin-bottom: 3rem;
    }
    @media (max-width: 900px) {
      .related-posts-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }
    @media (max-width: 580px) {
      .related-posts-grid {
        grid-template-columns: 1fr;
      }
    }
    .related-card {
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 6px;
      overflow: hidden;
      text-decoration: none;
      color: #111827;
      transition: transform 0.2s, box-shadow 0.2s;
      display: flex;
      flex-direction: column;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .related-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 14px rgba(0, 0, 0, 0.08);
    }
    .related-card img {
      width: 100%;
      aspect-ratio: 16 / 10;
      height: 140px;
      object-fit: cover;
      background: #1e293b;
    }
    .related-card-content {
      padding: 0.85rem 1rem;
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .related-card-title {
      font-size: 0.92rem;
      font-weight: 700;
      color: #111827;
      margin-bottom: 0.5rem;
      line-height: 1.35;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .related-card-meta {
      font-size: 0.72rem;
      color: #6b7280;
      display: flex;
      align-items: center;
      gap: 8px;
    }
  </style>
</head>
<body>
  <div class="app-container" style="min-height: 100vh; display: flex; flex-direction: column;">
    @include('components.frontend-header')

    <!-- Main Content -->
    <main class="main-wrapper" style="padding-top: 2rem; padding-bottom: 5rem; flex: 1;">
      <!-- Post Article Card -->
      <article style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-glass); border-radius: 20px; padding: 2.5rem; backdrop-filter: blur(16px); margin-bottom: 2.5rem;">
        <!-- Category & Format Badges -->
        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center; margin-bottom: 1rem;">
          @if ($post->category)
            <a href="{{ url('/category/' . $post->category->name_slug) }}" style="text-decoration: none; font-size: 0.8rem; font-weight: 700; color: {{ $post->category->color }}; background: {{ $post->category->color }}20; padding: 3px 10px; border-radius: 9999px; border: 1px solid {{ $post->category->color }}40;">
              {{ $post->category->name }}
            </a>
          @endif
          <span style="font-size: 0.75rem; text-transform: uppercase; font-weight: 600; background: rgba(255,255,255,0.08); padding: 3px 8px; border-radius: 6px; color: var(--text-muted);">
            {{ strtoupper(str_replace('_', ' ', $post->post_type)) }}
          </span>
          @if ($post->is_featured)
            <span style="font-size: 0.75rem; font-weight: 600; background: #f59e0b25; color: #f59e0b; padding: 3px 8px; border-radius: 6px; border: 1px solid #f59e0b40;">
              Featured
            </span>
          @endif
        </div>

        <!-- Post Title -->
        <h1 style="font-size: 2.2rem; font-weight: 800; color: #fff; line-height: 1.3; margin-bottom: 1rem;">
          {{ $post->title }}
        </h1>

        <!-- Post Meta -->
        <div style="display: flex; flex-wrap: wrap; gap: 1.5rem; color: var(--text-muted); font-size: 0.85rem; padding-bottom: 1.5rem; margin-bottom: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.08);">
          <div style="display: flex; align-items: center; gap: 6px;">
            <i data-lucide="user" style="width: 14px; height: 14px;"></i>
            <span>{{ $post->user->username ?? $post->user->name ?? 'Admin' }}</span>
          </div>
          <div style="display: flex; align-items: center; gap: 6px;">
            <i data-lucide="calendar" style="width: 14px; height: 14px;"></i>
            <span>{{ $post->created_at->format('M d, Y') }}</span>
          </div>
          <div style="display: flex; align-items: center; gap: 6px;">
            <i data-lucide="eye" style="width: 14px; height: 14px;"></i>
            <span>{{ number_format($post->pageviews) }} views</span>
          </div>
        </div>

        <!-- Main Featured Image (Hidden if video is embedded at top or shown as preview) -->
        @if ($post->image_big || $post->image_default || $post->image_url)
          @if ($post->post_type !== 'video' || empty($post->video_embed_code))
            <div style="border-radius: 14px; overflow: hidden; margin-bottom: 2rem; max-height: 480px;">
              <img src="{{ asset($post->image_default ?? $post->image_big ?? $post->image_url) }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;">
              @if ($post->image_description)
                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.5rem; font-style: italic;">
                  {{ $post->image_description }}
                </div>
              @endif
            </div>
          @endif
        @endif

        <!-- FORMAT 1: VIDEO EMBED / PLAYER -->
        @if ($post->post_type === 'video' || !empty($post->video_embed_code) || !empty($post->video_url) || !empty($post->video_path))
          <div class="post-video-player-box" style="margin-bottom: 2.5rem; border-radius: 16px; overflow: hidden; background: #000; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.5); border: 1px solid rgba(255,255,255,0.12);">
            @if (!empty($post->video_embed_code))
              <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden;">
                {!! $post->video_embed_code !!}
              </div>
            @elseif (!empty($post->video_url))
              @php
                $videoUrl = $post->video_url;
                $embedSrc = null;
                if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $videoUrl, $matches)) {
                    $embedSrc = 'https://www.youtube.com/embed/' . $matches[1];
                }
              @endphp
              @if ($embedSrc)
                <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden;">
                  <iframe src="{{ $embedSrc }}" style="position: absolute; top:0; left:0; width:100%; height:100%; border:0;" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
              @else
                <div style="padding: 1.5rem; text-align: center;">
                  <a href="{{ $post->video_url }}" target="_blank" class="btn-nav-article" style="display: inline-flex; align-items: center; gap: 8px;">
                    <i data-lucide="play-circle" style="color: #ef4444;"></i> Watch Video on External Source
                  </a>
                </div>
              @endif
            @elseif (!empty($post->video_path))
              <video controls preload="metadata" style="width: 100%; max-height: 520px; display: block; background: #000;">
                <source src="{{ asset($post->video_path) }}">
                Your browser does not support HTML5 video playback.
              </video>
            @endif
          </div>
        @endif

        <!-- FORMAT 2: AUDIO PLAYER -->
        @if ($post->post_type === 'audio' || !empty($post->audio_path))
          <div class="post-audio-box" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.15), rgba(16, 185, 129, 0.15)); border: 1px solid rgba(139, 92, 246, 0.35); border-radius: 14px; padding: 1.5rem; margin-bottom: 2rem;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 1rem;">
              <div style="width: 44px; height: 44px; border-radius: 50%; background: #8b5cf6; display: flex; align-items: center; justify-content: center; color: #fff; box-shadow: 0 4px 10px rgba(139,92,246,0.4);">
                <i data-lucide="headphones" style="width: 22px; height: 22px;"></i>
              </div>
              <div>
                <h4 style="margin: 0; color: #fff; font-size: 1.1rem; font-weight: 700;">ஆடியோ நாவல் ஒலிப்பதிவு (Audiobook Player)</h4>
                <p style="margin: 0; color: var(--text-muted); font-size: 0.82rem;">Listen to narration • Crystal clear sound</p>
              </div>
            </div>
            <audio controls style="width: 100%; border-radius: 8px; outline: none;">
              <source src="{{ asset($post->audio_path) }}" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
          </div>
        @endif

        <!-- Body Content -->
        <div class="post-body-content" style="font-size: 1.05rem; line-height: 1.8; color: rgba(255,255,255,0.9); margin-bottom: 2rem;">
          {!! $post->content !!}
        </div>

        <!-- FORMAT 3: GALLERY ITEMS -->
        @if ($post->galleryItems && $post->galleryItems->count() > 0)
          <div class="post-gallery-section" style="margin-bottom: 2.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.1);">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 1.5rem;">
              <span style="background: #ec4899; color: #fff; font-size: 0.78rem; font-weight: 700; padding: 4px 12px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
                Photo Gallery Album
              </span>
              <span style="color: var(--text-muted); font-size: 0.88rem;">{{ $post->galleryItems->count() }} Images in this album</span>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.25rem;">
              @foreach ($post->galleryItems as $index => $item)
                <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; overflow: hidden; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                  <div style="height: 220px; overflow: hidden; position: relative; background: #000;">
                    <img src="{{ asset($item->image_path) }}" alt="{{ $item->title ?? 'Gallery image' }}" style="width: 100%; height: 100%; object-fit: cover;">
                    <span style="position: absolute; bottom: 8px; right: 8px; background: rgba(0,0,0,0.75); color: #fff; font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 4px;">
                      #{{ $item->item_order ?? ($index + 1) }}
                    </span>
                  </div>
                  @if ($item->title || $item->description)
                    <div style="padding: 1.1rem;">
                      @if ($item->title)
                        <h4 style="color: #fff; font-size: 1.05rem; font-weight: 700; margin-bottom: 0.4rem; line-height: 1.4;">{{ $item->title }}</h4>
                      @endif
                      @if ($item->description)
                        <p style="color: #94a3b8; font-size: 0.88rem; line-height: 1.55; margin: 0;">{{ $item->description }}</p>
                      @endif
                    </div>
                  @endif
                </div>
              @endforeach
            </div>
          </div>
        @endif

        <!-- FORMAT 4: SORTED LIST ITEMS -->
        @if ($post->sortedListItems && $post->sortedListItems->count() > 0)
          <div class="post-sorted-list-section" style="margin-bottom: 2.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.1); display: flex; flex-direction: column; gap: 1.75rem;">
            @foreach ($post->sortedListItems as $index => $item)
              <div style="background: rgba(255,255,255,0.035); border: 1px solid rgba(255,255,255,0.09); border-radius: 16px; padding: 1.75rem; display: flex; gap: 1.5rem; flex-wrap: wrap;">
                <div>
                  <span style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, #ec4899, #8b5cf6); color: #fff; font-weight: 800; font-size: 1.35rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(236,72,153,0.35);">
                    {{ $item->item_order ?? ($index + 1) }}
                  </span>
                </div>
                <div style="flex: 1; min-width: 260px;">
                  <h3 style="color: #fff; font-size: 1.3rem; font-weight: 800; margin-bottom: 1rem; line-height: 1.35;">{{ $item->title }}</h3>
                  @if ($item->image_path)
                    <div style="border-radius: 12px; overflow: hidden; margin-bottom: 1.25rem; max-height: 340px; border: 1px solid rgba(255,255,255,0.08);">
                      <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    @if (!empty($item->image_description))
                      <p style="color: #94a3b8; font-size: 0.82rem; font-style: italic; margin-top: -0.85rem; margin-bottom: 1rem;">{{ $item->image_description }}</p>
                    @endif
                  @endif
                  <div style="color: #cbd5e1; font-size: 0.98rem; line-height: 1.75;">
                    {!! $item->content !!}
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @endif

        <!-- FORMAT 5: TRIVIA QUIZ & QUESTIONS -->
        @if ($post->quizQuestions && $post->quizQuestions->count() > 0)
          <div class="post-quiz-section" id="quiz-main-container" style="margin-bottom: 2.5rem; background: rgba(30, 27, 75, 0.45); border: 1px solid rgba(139, 92, 246, 0.35); border-radius: 18px; padding: 2rem;">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 1.75rem;">
              <div style="display: flex; align-items: center; gap: 10px;">
                <span style="background: #8b5cf6; color: #fff; font-size: 0.8rem; font-weight: 700; padding: 4px 12px; border-radius: 6px; text-transform: uppercase;">
                  {{ $post->post_type === 'personality_quiz' ? 'Personality Quiz' : 'Trivia Quiz' }}
                </span>
                <span style="color: var(--text-muted); font-size: 0.9rem;">{{ $post->quizQuestions->count() }} Questions</span>
              </div>
              <span style="color: #a78bfa; font-size: 0.85rem; font-weight: 600;">
                {{ $post->post_type === 'personality_quiz' ? 'Select an answer for each question to reveal your personality!' : 'Click an option to test your knowledge!' }}
              </span>
            </div>

            <div style="display: flex; flex-direction: column; gap: 2rem;" id="quiz-questions-list">
              @foreach ($post->quizQuestions as $qIndex => $question)
                <div class="quiz-question-card" data-q-index="{{ $qIndex }}" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.09); border-radius: 14px; padding: 1.5rem;">
                  <h4 style="color: #fff; font-size: 1.15rem; font-weight: 700; margin-bottom: 0.75rem; line-height: 1.45;">
                    <span style="color: #a855f7; margin-right: 6px;">Q{{ $qIndex + 1 }}.</span> {{ $question->question }}
                  </h4>
                  @if (!empty($question->description))
                    <div style="color: #cbd5e1; font-size: 0.95rem; line-height: 1.6; margin-bottom: 1.25rem;">
                      {!! $question->description !!}
                    </div>
                  @endif
                  @if ($question->image_path)
                    <div style="border-radius: 10px; overflow: hidden; margin-bottom: 1.25rem; max-height: 250px;">
                      <img src="{{ asset($question->image_path) }}" alt="Question image" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                  @endif

                  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 0.85rem;">
                    @foreach ($question->answers as $aIndex => $answer)
                      <button type="button"
                              class="quiz-option-btn"
                              data-is-correct="{{ $answer->is_correct ? '1' : '0' }}"
                              data-result-id="{{ $answer->assigned_result_id ?? 0 }}"
                              onclick="handleQuizOptionClick(this, '{{ $post->post_type }}')"
                              style="text-align: left; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.12); border-radius: 10px; padding: 0.85rem 1.1rem; color: #e2e8f0; font-size: 0.92rem; font-weight: 500; cursor: pointer; transition: all 0.2s; display: flex; flex-direction: column; gap: 8px;">
                        @if (!empty($answer->image_path))
                          <div style="width: 100%; height: 120px; border-radius: 6px; overflow: hidden; margin-bottom: 4px;">
                            <img src="{{ asset($answer->image_path) }}" alt="Answer option" style="width: 100%; height: 100%; object-fit: cover;">
                          </div>
                        @endif
                        <div style="display: flex; align-items: center;">
                          <span style="display: inline-block; width: 24px; height: 24px; border-radius: 50%; background: rgba(255,255,255,0.12); text-align: center; line-height: 24px; font-size: 0.78rem; margin-right: 8px; font-weight: 700; shrink: 0;">
                            {{ chr(65 + $aIndex) }}
                          </span>
                          <span>{{ $answer->answer_text }}</span>
                        </div>
                      </button>
                    @endforeach
                  </div>
                </div>
              @endforeach
            </div>

            <!-- Quiz Final Result Showcase Box -->
            <div id="quiz-final-result-box" style="display: none; margin-top: 2rem; background: linear-gradient(135deg, rgba(139, 92, 246, 0.25), rgba(236, 72, 153, 0.25)); border: 2px solid #8b5cf6; border-radius: 16px; padding: 2rem; text-align: center; box-shadow: 0 10px 30px rgba(139, 92, 246, 0.3);">
              <div id="quiz-result-badge" style="display: inline-block; background: #8b5cf6; color: #fff; font-size: 0.85rem; font-weight: 700; padding: 4px 16px; border-radius: 20px; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 0.5px;"></div>
              <h3 id="quiz-result-title" style="color: #fff; font-size: 1.55rem; font-weight: 800; margin-bottom: 1rem; line-height: 1.35;"></h3>
              <div id="quiz-result-image-box" style="max-width: 380px; margin: 0 auto 1.25rem; border-radius: 12px; overflow: hidden; display: none; box-shadow: 0 8px 20px rgba(0,0,0,0.4);">
                <img id="quiz-result-image" src="" alt="Quiz Result" style="width: 100%; height: auto; object-fit: cover;">
              </div>
              <div id="quiz-result-description" style="color: #cbd5e1; font-size: 1.02rem; line-height: 1.7; max-width: 650px; margin: 0 auto;"></div>
              <div style="margin-top: 1.75rem;">
                <button type="button" onclick="retakeQuiz()" style="background: linear-gradient(135deg, #8b5cf6, #ec4899); color: #fff; border: 0; padding: 0.75rem 2rem; border-radius: 10px; font-weight: 700; font-size: 0.95rem; cursor: pointer; box-shadow: 0 4px 12px rgba(139,92,246,0.4); transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                  🔄 மீண்டும் தொடங்குக (Retake Quiz)
                </button>
              </div>
            </div>

            <!-- Embedded JSON for Quiz Results -->
            <script id="quiz-results-json" type="application/json">
              {!! json_encode($post->quizResults) !!}
            </script>
          </div>
        @endif

        <!-- Additional Images (If any) -->
        @if ($post->additionalImages && $post->additionalImages->count() > 0)
          <div style="margin-top: 2rem; margin-bottom: 2rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.08);">
            <h4 style="color: #fff; font-size: 1.05rem; font-weight: 700; margin-bottom: 1rem;">Additional Album Images</h4>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem;">
              @foreach ($post->additionalImages as $addImg)
                <div style="border-radius: 10px; overflow: hidden; height: 150px; border: 1px solid rgba(255,255,255,0.1);">
                  <img src="{{ asset($addImg->image_path) }}" alt="Additional image" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
              @endforeach
            </div>
          </div>
        @endif

        <!-- Tags -->
        @if ($post->tags->count() > 0)
          <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.08);">
            @foreach ($post->tags as $t)
              <span style="font-size: 0.8rem; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); padding: 3px 10px; border-radius: 6px; color: var(--text-muted);">
                #{{ $t->tag }}
              </span>
            @endforeach
          </div>
        @endif
      </article>

      <!-- 1. ARTICLE NAVIGATION: PREVIOUS & NEXT ARTICLE (Image 1) -->
      <nav class="article-nav-wrapper">
        @if ($previousPost)
          <a href="{{ url('/post/' . $previousPost->title_slug) }}" class="btn-nav-article btn-prev-article" title="{{ $previousPost->title }}">
            <i data-lucide="arrow-left" style="width: 16px; height: 16px; color: #e91e63;"></i>
            <span>Previous Article</span>
          </a>
        @else
          <span class="btn-nav-article disabled">
            <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i>
            <span>Previous Article</span>
          </span>
        @endif

        @if ($nextPost)
          <a href="{{ url('/post/' . $nextPost->title_slug) }}" class="btn-nav-article btn-next-article" style="margin-left: auto;" title="{{ $nextPost->title }}">
            <span>Next Article</span>
            <i data-lucide="arrow-right" style="width: 16px; height: 16px; color: #e91e63;"></i>
          </a>
        @endif
      </nav>

      <!-- 2. FRONTEND REACTION SECTION -->
      <section class="reaction-box">
        <h3 class="reaction-title">What is your reaction?</h3>
        <div class="reactions-grid">
          <!-- Like -->
          <button type="button" class="reaction-btn {{ $userReaction === 'like' ? 'active' : '' }}" onclick="sendReaction('like')">
            <span class="reaction-emoji">👍</span>
            <span class="reaction-label">Like</span>
            <span class="reaction-count" id="count-like">{{ $reaction->re_like ?? 0 }}</span>
          </button>

          <!-- Dislike -->
          <button type="button" class="reaction-btn {{ $userReaction === 'dislike' ? 'active' : '' }}" onclick="sendReaction('dislike')">
            <span class="reaction-emoji">👎</span>
            <span class="reaction-label">Dislike</span>
            <span class="reaction-count" id="count-dislike">{{ $reaction->re_dislike ?? 0 }}</span>
          </button>

          <!-- Love -->
          <button type="button" class="reaction-btn {{ $userReaction === 'love' ? 'active' : '' }}" onclick="sendReaction('love')">
            <span class="reaction-emoji">❤️</span>
            <span class="reaction-label">Love</span>
            <span class="reaction-count" id="count-love">{{ $reaction->re_love ?? 0 }}</span>
          </button>

          <!-- Funny -->
          <button type="button" class="reaction-btn {{ $userReaction === 'funny' ? 'active' : '' }}" onclick="sendReaction('funny')">
            <span class="reaction-emoji">😂</span>
            <span class="reaction-label">Funny</span>
            <span class="reaction-count" id="count-funny">{{ $reaction->re_funny ?? 0 }}</span>
          </button>

          <!-- Angry -->
          <button type="button" class="reaction-btn {{ $userReaction === 'angry' ? 'active' : '' }}" onclick="sendReaction('angry')">
            <span class="reaction-emoji">😡</span>
            <span class="reaction-label">Angry</span>
            <span class="reaction-count" id="count-angry">{{ $reaction->re_angry ?? 0 }}</span>
          </button>

          <!-- Sad -->
          <button type="button" class="reaction-btn {{ $userReaction === 'sad' ? 'active' : '' }}" onclick="sendReaction('sad')">
            <span class="reaction-emoji">😢</span>
            <span class="reaction-label">Sad</span>
            <span class="reaction-count" id="count-sad">{{ $reaction->re_sad ?? 0 }}</span>
          </button>

          <!-- Wow -->
          <button type="button" class="reaction-btn {{ $userReaction === 'wow' ? 'active' : '' }}" onclick="sendReaction('wow')">
            <span class="reaction-emoji">😮</span>
            <span class="reaction-label">Wow</span>
            <span class="reaction-count" id="count-wow">{{ $reaction->re_wow ?? 0 }}</span>
          </button>
        </div>
      </section>

      <!-- 2B. 5-STAR RATING & OPTIONAL REVIEWS SECTION -->
      <section id="ratings-section" class="comments-reference-container">
        <div class="comments-tab-header">
          <div class="comments-tab-badge">RATINGS &amp; REVIEWS (<span id="rating-total-badge">{{ $ratingSummary['count'] }}</span>)</div>
          <div class="comments-tab-line"></div>
        </div>

        <div class="rating-summary-grid">
          <!-- Left: Average & 5..1 Star Distribution -->
          <div class="rating-score-card">
            <div style="display: flex; align-items: baseline; gap: 6px; margin-bottom: 0.35rem;">
              <span class="rating-big-number" id="rating-avg-value">{{ $ratingSummary['average_formatted'] }}</span>
              <span style="font-size: 0.95rem; color: #6b7280; font-weight: 600;">/ 5</span>
            </div>
            <div id="rating-avg-stars" style="color: #f59e0b; font-size: 1.05rem; letter-spacing: 2px; margin-bottom: 0.25rem;" aria-hidden="true">
              @php $roundedAvg = (int) round($ratingSummary['average']); @endphp
              @for ($s = 1; $s <= 5; $s++)
                <span>{{ $s <= $roundedAvg ? '★' : '☆' }}</span>
              @endfor
            </div>
            <div id="rating-count-text" style="font-size: 0.82rem; color: #6b7280; margin-bottom: 1rem;">
              {{ $ratingSummary['count'] }} {{ \Illuminate\Support\Str::plural('rating', $ratingSummary['count']) }}
            </div>

            @for ($star = 5; $star >= 1; $star--)
              @php
                $starCount = $ratingSummary['distribution'][$star] ?? 0;
                $starPct = $ratingSummary['count'] > 0 ? round(($starCount / $ratingSummary['count']) * 100) : 0;
              @endphp
              <div class="rating-dist-row">
                <span style="width: 32px; font-weight: 600;">{{ $star }} ★</span>
                <div class="rating-dist-bar-bg">
                  <div class="rating-dist-bar-fill" id="rating-dist-bar-{{ $star }}" style="width: {{ $starPct }}%;"></div>
                </div>
                <span id="rating-dist-count-{{ $star }}" style="width: 28px; text-align: right; color: #6b7280;">{{ $starCount }}</span>
              </div>
            @endfor
          </div>

          <!-- Right: Interactive Rating & Optional Review Form -->
          <div>
            @auth
              @if ((int) $post->user_id === (int) auth()->id())
                <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 1.15rem 1.25rem; color: #4b5563; font-size: 0.92rem;">
                  You cannot rate your own post.
                </div>
              @elseif (!auth()->user()->isActive())
                <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 1rem 1.25rem; color: #991b1b; font-size: 0.9rem;">
                  Your account is currently inactive or banned and cannot submit ratings.
                </div>
              @else
                <form id="novel-rating-form" onsubmit="submitNovelRating(event)">
                  @csrf
                  <input type="hidden" name="rating" id="novel-rating-value" value="{{ $currentUserRating?->rating ?? 0 }}">

                  <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 0.75rem;">
                    <div>
                      <label class="comment-field-label" style="margin-bottom: 0.25rem;">
                        {{ $currentUserRating ? 'Your Rating (Click a star to update)' : 'Rate this novel' }}
                      </label>
                      <div class="rating-stars-input" id="novel-rating-stars" role="radiogroup" aria-label="Star rating">
                        @for ($s = 1; $s <= 5; $s++)
                          <button type="button"
                                  class="rating-star-btn {{ ($currentUserRating && $s <= $currentUserRating->rating) ? 'active' : '' }}"
                                  data-star="{{ $s }}"
                                  aria-label="Rate {{ $s }} out of 5 stars">★</button>
                        @endfor
                      </div>
                    </div>

                    <div id="user-review-status-wrap">
                      @if ($currentUserRating && $currentUserRating->review_status)
                        <span class="rating-status-pill rating-status-pill--{{ $currentUserRating->review_status }}">
                          Review: {{ ucfirst($currentUserRating->review_status) }}
                        </span>
                      @endif
                    </div>
                  </div>

                  <div style="margin-bottom: 1rem;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.35rem;">
                      <label for="novel-review-text" class="comment-field-label" style="margin-bottom: 0;">Written Review (Optional)</label>
                      <button type="button" id="clear-review-btn" onclick="clearNovelReviewText()"
                              style="display: {{ ($currentUserRating && !empty($currentUserRating->review_text)) ? 'inline-block' : 'none' }}; background: transparent; border: none; color: #6b7280; font-size: 0.78rem; cursor: pointer; text-decoration: underline;">
                        Remove written review
                      </button>
                    </div>
                    <textarea id="novel-review-text" name="review_text" rows="3" maxlength="2000"
                              placeholder="Share your thoughts about this story (optional — requires admin approval)..."
                              class="comment-input" style="resize: vertical;">{{ $currentUserRating?->review_text ?? '' }}</textarea>
                  </div>

                  <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;">
                    <button type="submit" id="rating-submit-btn" class="btn-post-comment">
                      {{ $currentUserRating ? 'Update Rating' : 'Submit Rating' }}
                    </button>
                  </div>

                  <div id="rating-success-msg" class="comment-success-msg">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    <span id="rating-success-text"></span>
                  </div>
                  <div id="rating-error-msg" style="display: none; color: #dc2626; font-size: 0.875rem; font-weight: 500; margin-top: 0.85rem;"></div>
                </form>
              @endif
            @else
              <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 1.25rem;">
                <div class="rating-stars-input" style="margin-bottom: 0.75rem;" aria-label="Sign in to rate">
                  @for ($s = 1; $s <= 5; $s++)
                    <button type="button" class="rating-star-btn" onclick="showGuestRatingLoginPrompt()" aria-label="Sign in to rate {{ $s }} stars">★</button>
                  @endfor
                </div>
                <div id="guest-rating-prompt" style="color: #4b5563; font-size: 0.9rem; margin-bottom: 0.85rem;">
                  Please sign in with an active account to rate and review this novel.
                </div>
                <a href="{{ route('login') }}" class="btn-post-comment" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                  Sign In to Rate
                </a>
              </div>
            @endauth
          </div>
        </div>

        <!-- Approved Written Reviews -->
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e5e7eb;">
          <h4 style="font-size: 1.02rem; font-weight: 700; color: #111827; margin: 0 0 1rem 0;">
            Reader Reviews ({{ $approvedReviews->total() }})
          </h4>

          <div id="approved-reviews-list" style="display: flex; flex-direction: column; gap: 0.9rem;">
            @forelse ($approvedReviews as $review)
              <div class="comment-card" style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 1.1rem;">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 0.45rem;">
                  <div style="display: flex; align-items: center; gap: 10px;">
                    @if ($review->user)
                      <img src="{{ $review->user->avatar_url }}" alt="{{ $review->user->name ?? $review->user->username }}"
                           style="width: 34px; height: 34px; border-radius: 50%; object-fit: cover; border: 1px solid #e5e7eb;">
                    @else
                      <div style="width: 34px; height: 34px; border-radius: 50%; background: #a855f7; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem; color: #fff;">R</div>
                    @endif
                    <div>
                      <div style="font-weight: 700; color: #111827; font-size: 0.9rem;">
                        {{ $review->user?->name ?: ($review->user?->username ?: 'Reader') }}
                      </div>
                      <div style="font-size: 0.72rem; color: #6b7280;">
                        {{ ($review->reviewed_at ?? $review->updated_at)->format('M d, Y') }}
                      </div>
                    </div>
                  </div>
                  <div style="color: #f59e0b; font-size: 0.92rem; font-weight: 700; white-space: nowrap;">
                    @for ($s = 1; $s <= 5; $s++)
                      <span>{{ $s <= $review->rating ? '★' : '☆' }}</span>
                    @endfor
                  </div>
                </div>
                <p style="color: #374151; font-size: 0.9rem; line-height: 1.6; margin: 0;">
                  {{ $review->review_text }}
                </p>
              </div>
            @empty
              <p style="color: #6b7280; font-size: 0.88rem; margin: 0;">No written reviews yet. Be the first to share your review!</p>
            @endforelse
          </div>

          @if ($approvedReviews->hasPages())
            <div style="margin-top: 1.25rem;">
              {{ $approvedReviews->fragment('ratings-section')->links() }}
            </div>
          @endif
        </div>
      </section>

      <!-- 3. AUTHOR SECTION (Dynamic Author Card matching Image 2) -->
      @php
        $authorUser = $post->user;
        $authorName = $authorUser ? $authorUser->author_name : 'Sujachandran';
        $authorBio = $authorUser ? ($authorUser->about_me ?: $authorUser->bio_text) : 'நானும் ரவுடிதான்பா';
        $authorAvatar = $authorUser ? $authorUser->avatar_url : asset('images/sujachandran-avatar.svg');
        $authorProfileUrl = $authorUser ? $authorUser->profile_url : url('/profile/sujachandran');
      @endphp
      <section class="post-author-card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
          <a href="{{ $authorProfileUrl }}" class="author-link-wrap">
            <div class="author-avatar-sq">
              <img src="{{ $authorAvatar }}" alt="{{ $authorName }}">
            </div>
            <div>
              <h3 class="author-heading-name">{{ $authorName }}</h3>
              <p class="author-sub-bio">{{ $authorBio }}</p>
            </div>
          </a>

          @if ($authorUser && ($authorUser->facebook_url || $authorUser->twitter_url || $authorUser->instagram_url || $authorUser->youtube_url || $authorUser->linkedin_url || $authorUser->pinterest_url || $authorUser->vk_url))
            <div class="author-social-links" style="display: flex; align-items: center; gap: 12px;">
              @if ($authorUser->facebook_url)
                <a href="{{ $authorUser->facebook_url }}" target="_blank" rel="noopener noreferrer" title="Facebook" style="color: #1877f2; display: inline-flex;"><i data-lucide="facebook" style="width: 18px; height: 18px;"></i></a>
              @endif
              @if ($authorUser->twitter_url)
                <a href="{{ $authorUser->twitter_url }}" target="_blank" rel="noopener noreferrer" title="Twitter" style="color: #1da1f2; display: inline-flex;"><i data-lucide="twitter" style="width: 18px; height: 18px;"></i></a>
              @endif
              @if ($authorUser->instagram_url)
                <a href="{{ $authorUser->instagram_url }}" target="_blank" rel="noopener noreferrer" title="Instagram" style="color: #e4405f; display: inline-flex;"><i data-lucide="instagram" style="width: 18px; height: 18px;"></i></a>
              @endif
              @if ($authorUser->youtube_url)
                <a href="{{ $authorUser->youtube_url }}" target="_blank" rel="noopener noreferrer" title="YouTube" style="color: #ff0000; display: inline-flex;"><i data-lucide="youtube" style="width: 18px; height: 18px;"></i></a>
              @endif
              @if ($authorUser->linkedin_url)
                <a href="{{ $authorUser->linkedin_url }}" target="_blank" rel="noopener noreferrer" title="LinkedIn" style="color: #0a66c2; display: inline-flex;"><i data-lucide="linkedin" style="width: 18px; height: 18px;"></i></a>
              @endif
            </div>
          @endif
        </div>
      </section>

      <!-- 4. RELATED POSTS SECTION (Matching Reference Screenshot Image 2) -->
      @if ($relatedPosts && $relatedPosts->count() > 0)
        <section class="related-posts-section" style="margin-bottom: 3rem;">
          <!-- Pink Tab Header matching Screenshot -->
          <div class="comments-tab-header">
            <div class="comments-tab-badge">RELATED POSTS</div>
            <div class="comments-tab-line"></div>
          </div>

          <div class="related-posts-grid">
            @foreach ($relatedPosts as $rPost)
              <a href="{{ url('/post/' . $rPost->title_slug) }}" class="related-card">
                <img src="{{ asset($rPost->image_default ?? $rPost->image_big ?? $rPost->image_url ?? 'images/default-novel.jpg') }}" alt="{{ $rPost->title }}">
                <div class="related-card-content">
                  <div class="related-card-title">{{ $rPost->title }}</div>
                  <div class="related-card-meta">
                    <span>{{ $rPost->user ? $rPost->user->author_name : 'Sujachandran' }}</span>
                    <span>•</span>
                    <span style="color: #f59e0b; font-weight: 700;">★ {{ $rPost->ratings_count > 0 ? number_format((float) $rPost->ratings_avg_rating, 1) : '0.0' }} ({{ (int) ($rPost->ratings_count ?? 0) }})</span>
                    <span>•</span>
                    <span>{{ $rPost->created_at->format('M d, Y') }}</span>
                    <span>•</span>
                    <span><i data-lucide="eye" style="width: 11px; height: 11px;"></i> {{ number_format($rPost->pageviews) }}</span>
                  </div>
                </div>
              </a>
            @endforeach
          </div>
        </section>
      @endif

      <!-- 3. COMMENTS MODULE (Matching Exact Reference Screenshot Layout) -->
      @if ($settings->comment_system)
        <section id="comments-section" class="comments-reference-container">
          <!-- Pink Tab Header matching Screenshot -->
          <div class="comments-tab-header">
            <div class="comments-tab-badge">COMMENTS ({{ $post->approvedComments->count() }})</div>
            <div class="comments-tab-line"></div>
          </div>

          <!-- Comment Submission Form (Authenticated Active Users Only) -->
          @auth
            @if (auth()->user()->isActive())
              <form id="comment-form" onsubmit="submitComment(event)">
                @csrf
                <input type="hidden" name="post_id" value="{{ $post->id }}">
                <input type="hidden" name="parent_id" value="0">

                <div style="margin-bottom: 1rem; font-size: 0.875rem; color: #4b5563;">
                  Commenting as: <span style="font-weight: 600; color: #111827;">{{ auth()->user()->username ?? auth()->user()->name }}</span>
                </div>

                <!-- Comment Content -->
                <div style="margin-bottom: 1.25rem;">
                  <label class="comment-field-label">Comment</label>
                  <x-field-error field="comment" />
                  <textarea name="comment" rows="5" required placeholder="Leave your comment..." class="comment-input" style="resize: vertical;">{{ old('comment') }}</textarea>
                  @error('comment')
                    <p style="color: #dc2626; font-size: 0.85rem; font-weight: 500; margin-top: 0.4rem;">{{ $message }}</p>
                  @enderror
                </div>

                <!-- Purple Button matching Screenshot -->
                <button type="submit" id="comment-submit-btn" class="btn-post-comment">
                  Post Comment
                </button>

                <!-- Success Notification matching Screenshot -->
                <div id="comment-success-msg" class="comment-success-msg">
                  <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                  <span id="comment-success-text">Your comment has been sent. It will be published after being reviewed by the site management.</span>
                </div>

                <!-- Error Notification -->
                <div id="comment-error-msg" style="display: none; color: #dc2626; font-size: 0.875rem; font-weight: 500; margin-top: 1rem;"></div>
              </form>
            @else
              <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 1rem 1.25rem; color: #991b1b; font-size: 0.9rem;">
                Your account is currently inactive or banned and cannot post comments.
              </div>
            @endif
          @else
            <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 1.25rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
              <div style="color: #4b5563; font-size: 0.92rem;">
                Please sign in with an active account to post a comment on this novel.
              </div>
              <a href="{{ route('login') }}" class="btn-post-comment" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                Sign In to Comment
              </a>
            </div>
          @endauth

          <!-- List of Approved Comments -->
          <div style="margin-top: 2.5rem; padding-top: 1.75rem; border-top: 1px solid #e5e7eb;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem;">
              <h4 style="font-size: 1.05rem; font-weight: 700; color: #111827; margin: 0; display: flex; align-items: center; gap: 8px;">
                <span>Reader Comments</span>
                <span style="font-size: 0.8rem; background: #f3f4f6; color: #6b7280; padding: 2px 8px; border-radius: 9999px;">
                  {{ $post->approvedComments->count() }}
                </span>
              </h4>
            </div>

            <div id="comments-list" style="display: flex; flex-direction: column; gap: 1rem;">
              @forelse ($post->approvedComments as $comment)
                <div class="comment-card" style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 1.25rem;">
                  <div style="display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 0.4rem;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                      <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #a855f7, #6366f1); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem; color: #fff;">
                        {{ strtoupper(mb_substr($comment->name, 0, 1)) }}
                      </div>
                      <div>
                        <div style="font-weight: 700; color: #111827; font-size: 0.9rem;">
                          {{ $comment->name }}
                          @if ($comment->user_id && $comment->user && $comment->user->role === 'admin')
                            <span style="font-size: 0.68rem; background: #8b5cf620; color: #8b5cf6; padding: 1px 6px; border-radius: 4px; margin-left: 4px; font-weight: 600;">ADMIN</span>
                          @endif
                        </div>
                        <div style="font-size: 0.72rem; color: #6b7280;">{{ $comment->created_at->diffForHumans() }} ({{ $comment->created_at->format('M d, Y h:i A') }})</div>
                      </div>
                    </div>
                    @if ($comment->like_count > 0)
                      <span style="font-size: 0.75rem; color: #ec4899; display: flex; align-items: center; gap: 4px; font-weight: 600;">
                        ❤️ {{ $comment->like_count }}
                      </span>
                    @endif
                  </div>

                  <p style="color: #374151; font-size: 0.9rem; line-height: 1.6; margin: 0.4rem 0 0.5rem 0;">
                    {{ $comment->comment }}
                  </p>

                  <!-- Nested Replies -->
                  @if ($comment->replies && $comment->replies->where('status', 1)->count() > 0)
                    <div style="margin-top: 0.75rem; padding-left: 1rem; border-left: 2px solid #e9d5ff; display: flex; flex-direction: column; gap: 0.6rem;">
                      @foreach ($comment->replies->where('status', 1) as $reply)
                        <div style="background: #ffffff; border: 1px solid #f3f4f6; border-radius: 6px; padding: 0.6rem 0.85rem;">
                          <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 0.2rem;">
                            <div style="width: 22px; height: 22px; border-radius: 50%; background: #ec4899; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.7rem; color: #fff;">
                              {{ strtoupper(mb_substr($reply->name, 0, 1)) }}
                            </div>
                            <span style="font-weight: 600; color: #111827; font-size: 0.82rem;">{{ $reply->name }}</span>
                            <span style="font-size: 0.7rem; color: #9ca3af;">{{ $reply->created_at->diffForHumans() }}</span>
                          </div>
                          <p style="color: #4b5563; font-size: 0.85rem; line-height: 1.45; margin: 0;">
                            {{ $reply->comment }}
                          </p>
                        </div>
                      @endforeach
                    </div>
                  @endif
                </div>
              @empty
                <div style="text-align: center; padding: 2rem 1rem; color: #9ca3af; font-size: 0.9rem;">
                  No approved comments yet. Post the first comment above!
                </div>
              @endforelse
            </div>
          </div>


        </section>
      @endif
    </main>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>
    lucide.createIcons();

    // 0. 5-Star Rating & Review Handlers
    (function initNovelRatingStars() {
      const starsContainer = document.getElementById('novel-rating-stars');
      const hiddenInput = document.getElementById('novel-rating-value');
      if (!starsContainer || !hiddenInput) return;

      const starBtns = Array.from(starsContainer.querySelectorAll('.rating-star-btn'));

      function paintStars(value, className) {
        starBtns.forEach(btn => {
          const s = parseInt(btn.dataset.star, 10);
          btn.classList.toggle(className, s <= value);
        });
      }

      starBtns.forEach(btn => {
        btn.addEventListener('mouseenter', () => {
          paintStars(parseInt(btn.dataset.star, 10), 'hover');
        });
        btn.addEventListener('mouseleave', () => {
          paintStars(0, 'hover');
        });
        btn.addEventListener('click', () => {
          const chosen = parseInt(btn.dataset.star, 10);
          hiddenInput.value = chosen;
          paintStars(chosen, 'active');
        });
      });
    })();

    function clearNovelReviewText() {
      const textarea = document.getElementById('novel-review-text');
      if (textarea) {
        textarea.value = '';
        textarea.focus();
      }
    }

    function showGuestRatingLoginPrompt() {
      const promptEl = document.getElementById('guest-rating-prompt');
      if (promptEl) {
        promptEl.style.color = '#991b1b';
        promptEl.style.fontWeight = '600';
        promptEl.innerText = 'Please sign in first to submit a star rating or review.';
      }
    }

    let isRatingSubmitting = false;

    function submitNovelRating(e) {
      e.preventDefault();
      if (isRatingSubmitting) return;

      const form = document.getElementById('novel-rating-form');
      const ratingVal = parseInt(document.getElementById('novel-rating-value')?.value || '0', 10);
      const submitBtn = document.getElementById('rating-submit-btn');
      const successMsg = document.getElementById('rating-success-msg');
      const successText = document.getElementById('rating-success-text');
      const errorMsg = document.getElementById('rating-error-msg');

      successMsg.style.display = 'none';
      errorMsg.style.display = 'none';

      if (ratingVal < 1 || ratingVal > 5) {
        errorMsg.style.display = 'block';
        errorMsg.innerText = 'Please select a star rating between 1 and 5.';
        return;
      }

      isRatingSubmitting = true;
      const originalBtnText = submitBtn.innerText;
      submitBtn.disabled = true;
      submitBtn.innerText = 'Saving...';

      const formData = new FormData(form);

      fetch('{{ route("posts.rating.store", $post->id) }}', {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
      })
      .then(async res => {
        const data = await res.json().catch(() => ({}));
        if (!res.ok || !data.success) {
          if (res.status === 422 && data.errors && window.NvFormValidation) {
            window.NvFormValidation.applyServerErrors(form, data.errors);
          }
          throw new Error(data.message || 'Unable to save rating.');
        }
        return data;
      })
      .then(data => {
        successText.innerText = data.message;
        successMsg.style.display = 'flex';
        submitBtn.innerText = 'Update Rating';

        const avgEl = document.getElementById('rating-avg-value');
        const avgStarsEl = document.getElementById('rating-avg-stars');
        const countEl = document.getElementById('rating-count-text');
        const badgeEl = document.getElementById('rating-total-badge');
        if (avgEl) avgEl.innerText = data.average_formatted;
        if (avgStarsEl) {
          const roundedAvg = Math.round(Number(data.average_rating || 0));
          avgStarsEl.replaceChildren();
          for (let s = 1; s <= 5; s++) {
            const starSpan = document.createElement('span');
            starSpan.textContent = s <= roundedAvg ? '★' : '☆';
            avgStarsEl.appendChild(starSpan);
          }
        }
        if (badgeEl) badgeEl.innerText = data.rating_count;
        if (countEl) {
          countEl.innerText = data.rating_count + ' ' + (data.rating_count === 1 ? 'rating' : 'ratings');
        }

        if (data.distribution) {
          for (let star = 1; star <= 5; star++) {
            const c = data.distribution[star] || 0;
            const pct = data.rating_count > 0 ? Math.round((c / data.rating_count) * 100) : 0;
            const barEl = document.getElementById('rating-dist-bar-' + star);
            const cntEl = document.getElementById('rating-dist-count-' + star);
            if (barEl) barEl.style.width = pct + '%';
            if (cntEl) cntEl.innerText = c;
          }
        }

        const clearReviewBtn = document.getElementById('clear-review-btn');
        if (clearReviewBtn) {
          clearReviewBtn.style.display = (data.user_rating && data.user_rating.review_text) ? 'inline-block' : 'none';
        }

        const statusWrap = document.getElementById('user-review-status-wrap');
        if (statusWrap && data.user_rating) {
          if (data.user_rating.review_status) {
            const st = data.user_rating.review_status;
            const label = st.charAt(0).toUpperCase() + st.slice(1);
            statusWrap.innerHTML = `<span class="rating-status-pill rating-status-pill--${st}">Review: ${label}</span>`;
          } else {
            statusWrap.innerHTML = '';
          }
        }
      })
      .catch(err => {
        errorMsg.style.display = 'block';
        errorMsg.innerText = err.message || 'Error saving rating. Please try again.';
        submitBtn.innerText = originalBtnText;
      })
      .finally(() => {
        isRatingSubmitting = false;
        submitBtn.disabled = false;
      });
    }

    // 1. Submit Comment Handler
    function submitComment(e) {
      e.preventDefault();
      const form = document.getElementById('comment-form');
      const submitBtn = document.getElementById('comment-submit-btn');
      const successMsg = document.getElementById('comment-success-msg');
      const successText = document.getElementById('comment-success-text');
      const errorMsg = document.getElementById('comment-error-msg');
      const commentsList = document.getElementById('comments-list');

      submitBtn.disabled = true;
      submitBtn.innerText = 'Posting...';
      successMsg.style.display = 'none';
      errorMsg.style.display = 'none';

      const formData = new FormData(form);

      fetch('{{ route("comments.store") }}', {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
      })
      .then(async res => {
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
          if (res.status === 422 && data.errors && window.NvFormValidation) {
            window.NvFormValidation.applyServerErrors(form, data.errors);
          }
          throw new Error(data.message || 'Validation error');
        }
        return data;
      })
      .then(data => {
        // Display green success message matching screenshot
        successText.innerText = data.message;
        successMsg.style.display = 'flex';

        // If approved immediately (e.g. admin), prepend to comments list
        if (data.status === 1 && commentsList) {
          const card = document.createElement('div');
          card.style.cssText = 'background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 1rem 1.25rem; margin-top: 0.75rem;';
          card.innerHTML = `
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 0.4rem;">
              <div style="width: 32px; height: 32px; border-radius: 50%; background: #a855f7; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem; color: #fff;">
                ${data.comment.name.substring(0, 1).toUpperCase()}
              </div>
              <div>
                <div style="font-weight: 600; color: #111827; font-size: 0.875rem;">${data.comment.name}</div>
                <div style="font-size: 0.72rem; color: #6b7280;">${data.comment.created_at}</div>
              </div>
            </div>
            <p style="color: #374151; font-size: 0.875rem; line-height: 1.55; margin: 0;">${data.comment.comment}</p>
          `;
          commentsList.prepend(card);
        }

        form.reset();
      })
      .catch(err => {
        errorMsg.style.display = 'block';
        errorMsg.innerText = err.message || 'Error sending comment. Please try again.';
      })
      .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerText = 'Post Comment';
      });
    }

    // 2. Reactions AJAX Handler
    function sendReaction(reactionType) {
      fetch('{{ route("reaction.save") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
          post_id: {{ $post->id }},
          reaction: reactionType
        })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          // Update all reaction counts
          Object.keys(data.reactions).forEach(type => {
            const countEl = document.getElementById('count-' + type);
            if (countEl) {
              countEl.innerText = data.reactions[type];
            }
          });

          // Toggle active class on reaction buttons
          document.querySelectorAll('.reaction-btn').forEach(btn => {
            btn.classList.remove('active');
          });

          if (data.user_reaction) {
            const activeBtn = document.querySelector(`.reaction-btn[onclick="sendReaction('${data.user_reaction}')"]`);
            if (activeBtn) {
              activeBtn.classList.add('active');
            }
          }
        }
      })
      .catch(err => console.error('Reaction error:', err));
    }

    // 3. Quiz Interaction Engine (Trivia + Personality Quiz)
    let quizUserAnswers = {};
    const totalQuizQuestions = {{ ($post->quizQuestions && $post->quizQuestions->count()) ? $post->quizQuestions->count() : 0 }};

    function handleQuizOptionClick(btn, quizType) {
      const card = btn.closest('.quiz-question-card');
      if (!card) return;
      const qIndex = parseInt(card.getAttribute('data-q-index'));
      const isCorrect = btn.getAttribute('data-is-correct') === '1';
      const resultId = parseInt(btn.getAttribute('data-result-id')) || 0;

      // Disable buttons in this card and highlight selected
      const allBtns = card.querySelectorAll('.quiz-option-btn');
      allBtns.forEach(b => {
        b.disabled = true;
        b.style.cursor = 'default';
        b.style.opacity = '0.5';
      });
      btn.style.opacity = '1';

      if (quizType === 'personality_quiz') {
        btn.style.background = '#8b5cf6';
        btn.style.borderColor = '#a78bfa';
        btn.style.color = '#ffffff';
        btn.innerHTML += ' <span style="margin-left: 6px; font-weight: 700; color: #fbcfe8;">✓ Selected</span>';
        quizUserAnswers[qIndex] = { resultId: resultId };
      } else {
        // Trivia
        if (isCorrect) {
          btn.style.background = '#059669';
          btn.style.borderColor = '#10b981';
          btn.style.color = '#ffffff';
          btn.innerHTML += ' <span style="margin-left: 6px; font-weight: 700; color: #a7f3d0;">✓ Correct!</span>';
        } else {
          btn.style.background = '#dc2626';
          btn.style.borderColor = '#ef4444';
          btn.style.color = '#ffffff';
          btn.innerHTML += ' <span style="margin-left: 6px; font-weight: 700; color: #fecaca;">✗ Incorrect</span>';
        }
        quizUserAnswers[qIndex] = { isCorrect: isCorrect };
      }

      // Check if all questions are answered
      if (Object.keys(quizUserAnswers).length >= totalQuizQuestions) {
        showQuizFinalResult(quizType);
      }
    }

    function showQuizFinalResult(quizType) {
      const resultBox = document.getElementById('quiz-final-result-box');
      if (!resultBox) return;

      const rawJson = document.getElementById('quiz-results-json');
      let results = [];
      try {
        results = JSON.parse(rawJson ? rawJson.textContent : '[]');
      } catch (e) { results = []; }

      const badgeEl = document.getElementById('quiz-result-badge');
      const titleEl = document.getElementById('quiz-result-title');
      const imgBox = document.getElementById('quiz-result-image-box');
      const imgEl = document.getElementById('quiz-result-image');
      const descEl = document.getElementById('quiz-result-description');

      if (quizType === 'personality_quiz') {
        // Count frequencies of resultId
        const counts = {};
        for (const k in quizUserAnswers) {
          const rid = quizUserAnswers[k].resultId;
          if (rid) {
            counts[rid] = (counts[rid] || 0) + 1;
          }
        }
        let topResultId = null;
        let maxCount = -1;
        for (const rid in counts) {
          if (counts[rid] > maxCount) {
            maxCount = counts[rid];
            topResultId = parseInt(rid);
          }
        }
        let matched = results.find(r => r.id === topResultId);
        if (!matched && results.length > 0) matched = results[0];

        if (matched) {
          badgeEl.innerText = '✨ உங்கள் ஆளுமை முடிவு (Your Personality Result)';
          titleEl.innerText = matched.result_title;
          descEl.innerHTML = matched.description || '';
          if (matched.image_path) {
            imgEl.src = matched.image_path.startsWith('http') ? matched.image_path : ('/' + matched.image_path.replace(/^\//, ''));
            imgBox.style.display = 'block';
          } else {
            imgBox.style.display = 'none';
          }
        }
      } else {
        // Trivia: Calculate score
        let correctCount = 0;
        for (const k in quizUserAnswers) {
          if (quizUserAnswers[k].isCorrect) correctCount++;
        }
        badgeEl.innerText = `🎯 உங்கள் மதிப்பெண்: ${correctCount} / ${totalQuizQuestions}`;
        
        let matched = results.find(r => correctCount >= r.min_correct_count && correctCount <= r.max_correct_count);
        if (!matched && results.length > 0) matched = results[0];

        if (matched) {
          titleEl.innerText = matched.result_title;
          descEl.innerHTML = matched.description || '';
          if (matched.image_path) {
            imgEl.src = matched.image_path.startsWith('http') ? matched.image_path : ('/' + matched.image_path.replace(/^\//, ''));
            imgBox.style.display = 'block';
          } else {
            imgBox.style.display = 'none';
          }
        } else {
          titleEl.innerText = `நன்று! நீங்கள் ${correctCount} கேள்விகளுக்கு சரியாக பதிலளித்துள்ளீர்கள்!`;
          descEl.innerText = 'வினாடி வினாவில் பங்கேற்றதற்கு நன்றி!';
          imgBox.style.display = 'none';
        }
      }

      resultBox.style.display = 'block';
      resultBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function retakeQuiz() {
      quizUserAnswers = {};
      const resultBox = document.getElementById('quiz-final-result-box');
      if (resultBox) resultBox.style.display = 'none';

      const allBtns = document.querySelectorAll('.quiz-option-btn');
      allBtns.forEach(btn => {
        btn.disabled = false;
        btn.style.cursor = 'pointer';
        btn.style.opacity = '1';
        btn.style.background = 'rgba(255,255,255,0.05)';
        btn.style.borderColor = 'rgba(255,255,255,0.12)';
        btn.style.color = '#e2e8f0';
        const span = btn.querySelector('span[style*="font-weight: 700"]:last-child');
        if (span && (span.innerText.includes('Correct') || span.innerText.includes('Incorrect') || span.innerText.includes('Selected'))) {
          span.remove();
        }
      });
    }
  </script>
</body>
</html>
