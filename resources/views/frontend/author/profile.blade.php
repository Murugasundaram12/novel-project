<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Profile - Suja Chandran Novels' }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Noto+Sans+Tamil:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    body {
      background-color: #f3f4f6;
      color: #1f2937;
      font-family: 'Outfit', 'Noto Sans Tamil', sans-serif;
      margin: 0;
      padding: 0;
    }

    .profile-page-wrapper {
      max-width: 1200px;
      margin: 0 auto;
      padding: 1.5rem 1.25rem 4rem;
    }

    /* Breadcrumb */
    .profile-breadcrumb {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.85rem;
      color: #6b7280;
      margin-bottom: 1.25rem;
    }
    .profile-breadcrumb a {
      color: #6b7280;
      text-decoration: none;
      transition: color 0.15s;
    }
    .profile-breadcrumb a:hover {
      color: #e91e63;
    }
    .profile-breadcrumb span {
      color: #9ca3af;
    }

    /* Author Profile Card (matching Image 3) */
    .author-card-header {
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.04);
      padding: 1.75rem 2rem;
      margin-bottom: 1.75rem;
      display: flex;
      align-items: center;
      gap: 2rem;
    }
    @media (max-width: 768px) {
      .author-card-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1.25rem;
      }
    }
    .author-avatar-box {
      width: 140px;
      height: 140px;
      border-radius: 8px;
      overflow: hidden;
      flex-shrink: 0;
      background: #2a113d;
      box-shadow: 0 2px 6px rgba(0,0,0,0.12);
    }
    .author-avatar-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
    .author-header-info {
      flex: 1;
    }
    .author-header-top {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 0.35rem;
      flex-wrap: wrap;
    }
    .author-name-title {
      font-size: 1.6rem;
      font-weight: 700;
      color: #111827;
      margin: 0;
    }
    .status-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-size: 0.8rem;
      color: #10b981;
      font-weight: 500;
    }
    .status-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background-color: #10b981;
    }
    .author-bio-line {
      font-size: 0.95rem;
      color: #4b5563;
      margin: 0.3rem 0 1rem;
      font-weight: 500;
    }
    .author-meta-row {
      display: flex;
      align-items: center;
      gap: 1.5rem;
      font-size: 0.82rem;
      color: #6b7280;
      flex-wrap: wrap;
    }
    .author-meta-item {
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    /* 2 Column Layout: Left Sidebar + Right Catalog */
    .profile-body-grid {
      display: grid;
      grid-template-columns: 280px 1fr;
      gap: 1.75rem;
      align-items: start;
    }
    @media (max-width: 992px) {
      .profile-body-grid {
        grid-template-columns: 1fr;
      }
    }

    /* Left Sidebar Cards */
    .sidebar-panel-card {
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      padding: 1.25rem;
      margin-bottom: 1.25rem;
      box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }
    .sidebar-panel-title {
      font-size: 0.9rem;
      font-weight: 700;
      color: #374151;
      margin-bottom: 1rem;
    }
    .followers-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 6px;
    }
    .follower-box {
      aspect-ratio: 1;
      background: #e5e7eb;
      border-radius: 4px;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #9ca3af;
    }
    .follower-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* Right Grid: Novel Cards (matching Image 3) */
    .author-posts-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1.5rem;
    }
    @media (max-width: 640px) {
      .author-posts-grid {
        grid-template-columns: 1fr;
      }
    }

    .author-post-card {
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 1px 4px rgba(0,0,0,0.04);
      display: flex;
      flex-direction: column;
      transition: transform 0.2s, box-shadow 0.2s;
      text-decoration: none;
      color: inherit;
    }
    .author-post-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .author-post-thumb-wrap {
      position: relative;
      width: 100%;
      aspect-ratio: 16 / 10;
      background: #1e293b;
      overflow: hidden;
    }
    .author-post-thumb-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .author-post-badge {
      position: absolute;
      top: 10px;
      left: 10px;
      background-color: #e91e63;
      color: #ffffff;
      font-size: 0.72rem;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 4px;
      text-transform: uppercase;
      letter-spacing: 0.3px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.2);
    }
    .author-post-info {
      padding: 1.15rem 1.25rem;
      display: flex;
      flex-direction: column;
      flex: 1;
      justify-content: space-between;
    }
    .author-post-title {
      font-size: 1.05rem;
      font-weight: 700;
      color: #111827;
      margin-bottom: 0.5rem;
      line-height: 1.35;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .author-post-meta {
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 0.75rem;
      color: #6b7280;
      margin-bottom: 0.65rem;
      flex-wrap: wrap;
    }
    .author-post-meta span {
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }
    .author-post-summary {
      font-size: 0.85rem;
      color: #4b5563;
      line-height: 1.5;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      margin: 0;
    }

    /* Pagination */
    .pagination-wrap {
      margin-top: 2rem;
      display: flex;
      justify-content: center;
    }
  </style>
</head>
<body>
  @include('components.frontend-header')

  <div class="profile-page-wrapper">
    <!-- Breadcrumb matching Image 3 -->
    <div class="profile-breadcrumb">
      <a href="{{ url('/') }}">Home</a>
      <span>/</span>
      <span>Profile</span>
    </div>

    <!-- Author Profile Header Card matching Image 3 -->
    <section class="author-card-header">
      <div class="author-avatar-box">
        <img src="{{ $author->avatar_url }}" alt="{{ $author->author_name }}" class="author-avatar-img">
      </div>
      <div class="author-header-info">
        <div class="author-header-top">
          <h1 class="author-name-title">{{ $author->author_name }}</h1>
          <span class="status-badge">
            <span class="status-dot"></span>
            Last seen Just Now
          </span>
        </div>
        <p class="author-bio-line">{{ $author->bio_text }}</p>
        <div class="author-meta-row">
          <div class="author-meta-item">
            <i data-lucide="calendar" style="width: 14px; height: 14px;"></i>
            <span>Member since {{ $author->created_at ? $author->created_at->format('M d, Y') : 'Sep 2, 2022' }}</span>
          </div>
          <div class="author-meta-item">
            <i data-lucide="mail" style="width: 14px; height: 14px;"></i>
            <span>{{ $author->email }}</span>
          </div>
          <div class="author-meta-item">
            <i data-lucide="rss" style="width: 14px; height: 14px; color: #f97316;"></i>
          </div>
          @if ($author->facebook_url)
            <a href="{{ $author->facebook_url }}" target="_blank" rel="noopener noreferrer" style="color: #1877f2; display: inline-flex;"><i data-lucide="facebook" style="width: 15px; height: 15px;"></i></a>
          @endif
          @if ($author->twitter_url)
            <a href="{{ $author->twitter_url }}" target="_blank" rel="noopener noreferrer" style="color: #1da1f2; display: inline-flex;"><i data-lucide="twitter" style="width: 15px; height: 15px;"></i></a>
          @endif
          @if ($author->instagram_url)
            <a href="{{ $author->instagram_url }}" target="_blank" rel="noopener noreferrer" style="color: #e4405f; display: inline-flex;"><i data-lucide="instagram" style="width: 15px; height: 15px;"></i></a>
          @endif
          @if ($author->youtube_url)
            <a href="{{ $author->youtube_url }}" target="_blank" rel="noopener noreferrer" style="color: #ff0000; display: inline-flex;"><i data-lucide="youtube" style="width: 15px; height: 15px;"></i></a>
          @endif
          @if ($author->linkedin_url)
            <a href="{{ $author->linkedin_url }}" target="_blank" rel="noopener noreferrer" style="color: #0a66c2; display: inline-flex;"><i data-lucide="linkedin" style="width: 15px; height: 15px;"></i></a>
          @endif
        </div>
      </div>
    </section>

    <!-- 2 Column Layout matching Image 3 -->
    <div class="profile-body-grid">
      <!-- Left Column: Following & Followers -->
      <aside class="profile-sidebar">
        <!-- Following -->
        <div class="sidebar-panel-card">
          <div class="sidebar-panel-title">Following (1)</div>
          <div style="width: 42px; height: 42px; border-radius: 4px; background: #e5e7eb; display: flex; align-items: center; justify-content: center; color: #9ca3af;">
            <i data-lucide="user" style="width: 22px; height: 22px;"></i>
          </div>
        </div>

        <!-- Followers -->
        <div class="sidebar-panel-card">
          <div class="sidebar-panel-title">Followers (273)</div>
          <div class="followers-grid">
            @for ($i = 0; $i < 25; $i++)
              <div class="follower-box">
                <i data-lucide="user" style="width: 16px; height: 16px;"></i>
              </div>
            @endfor
          </div>
        </div>
      </aside>

      <!-- Right Column: Author Posts Catalog -->
      <main class="profile-main-content">
        @if ($posts && $posts->count() > 0)
          <div class="author-posts-grid">
            @foreach ($posts as $p)
              <a href="{{ url('/post/' . $p->title_slug) }}" class="author-post-card">
                <div class="author-post-thumb-wrap">
                  <img src="{{ asset($p->image_default ?? $p->image_big ?? $p->image_url ?? 'images/default-novel.jpg') }}" alt="{{ $p->title }}" class="author-post-thumb-img">
                  @if ($p->category)
                    <span class="author-post-badge">{{ $p->category->name }}</span>
                  @endif
                </div>
                <div class="author-post-info">
                  <div>
                    <h3 class="author-post-title">{{ $p->title }}</h3>
                    <div class="author-post-meta">
                      <span>{{ $author->author_name }}</span>
                      <span>•</span>
                      <span>{{ $p->created_at->format('M d, Y') }}</span>
                      <span>•</span>
                      <span><i data-lucide="message-square" style="width: 12px; height: 12px;"></i> {{ $p->comments_count ?? $p->approvedComments()->count() }}</span>
                      <span>•</span>
                      <span><i data-lucide="eye" style="width: 12px; height: 12px;"></i> {{ number_format($p->pageviews) }}</span>
                    </div>
                  </div>
                  @if ($p->summary)
                    <p class="author-post-summary">{{ $p->summary }}</p>
                  @endif
                </div>
              </a>
            @endforeach
          </div>

          <div class="pagination-wrap">
            {{ $posts->links() }}
          </div>
        @else
          <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 3rem; text-align: center; color: #6b7280;">
            <i data-lucide="book-open" style="width: 48px; height: 48px; margin: 0 auto 1rem; color: #9ca3af;"></i>
            <h3 style="font-size: 1.1rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">No posts published yet</h3>
            <p style="margin: 0; font-size: 0.9rem;">Check back soon for stories by this author.</p>
          </div>
        @endif
      </main>
    </div>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>
    lucide.createIcons();
  </script>
</body>
</html>

