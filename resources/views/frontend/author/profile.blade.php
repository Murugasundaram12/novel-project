<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Profile - Suja Chandran Novels' }}</title>
  @php
    $seoAuthorSlug = $author->slug ?: ($author->username ?: $author->id);
    $seoAuthorDesc = $author->about_me ?: ($author->name . ' — Author profile and published stories on Tamil Novels Hub.');
    $seoAuthorImage = !empty($author->avatar) ? asset($author->avatar) : asset('assets/covers/en_mogath_theeye.svg');
  @endphp
  <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags((string) $seoAuthorDesc), 160) }}">
  <x-frontend.seo-meta
    :title="$title ?? ($author->name . ' - Tamil Novels Hub')"
    :description="$seoAuthorDesc"
    :canonical="route('frontend.author.profile', $seoAuthorSlug)"
    type="profile"
    :image="$seoAuthorImage" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Noto+Sans+Tamil:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    body {
      background-color: var(--bg-dark);
      color: var(--text-main);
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
      color: var(--text-muted);
      margin-bottom: 1.25rem;
    }
    .profile-breadcrumb a {
      color: var(--text-muted);
      text-decoration: none;
      transition: color 0.15s;
    }
    .profile-breadcrumb a:hover {
      color: var(--primary-light);
    }
    .profile-breadcrumb span {
      color: var(--text-dim);
    }

    /* Author Profile Card */
    .author-card-header {
      background: var(--bg-card);
      border: 1px solid var(--border-glass);
      border-radius: 14px;
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      box-shadow: var(--glass-shadow);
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
      color: var(--text-main);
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
      color: var(--text-muted);
      margin: 0.3rem 0 1rem;
      font-weight: 500;
    }
    .author-meta-row {
      display: flex;
      align-items: center;
      gap: 1.5rem;
      font-size: 0.82rem;
      color: var(--text-muted);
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
      background: var(--bg-card);
      border: 1px solid var(--border-glass);
      border-radius: 14px;
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      padding: 1.25rem;
      margin-bottom: 1.25rem;
      box-shadow: var(--glass-shadow);
    }
    .sidebar-panel-title {
      font-size: 0.9rem;
      font-weight: 700;
      color: var(--text-main);
      margin-bottom: 1rem;
    }
    .followers-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 6px;
    }
    .follower-box {
      aspect-ratio: 1;
      background: var(--bg-glass);
      border: 1px solid var(--border-glass);
      border-radius: 8px;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--text-muted);
      transition: border-color 0.15s ease, transform 0.15s ease;
    }
    .follower-box:hover {
      border-color: var(--primary-light);
      transform: scale(1.04);
    }
    .follower-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* Right Grid: Novel Cards */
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
      background: var(--bg-card);
      border: 1px solid var(--border-glass);
      border-radius: 14px;
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      overflow: hidden;
      box-shadow: var(--glass-shadow);
      display: flex;
      flex-direction: column;
      transition: transform 0.2s, box-shadow 0.2s, background 0.2s, border-color 0.2s;
      text-decoration: none;
      color: inherit;
    }
    .author-post-card:hover {
      transform: translateY(-2px);
      background: var(--bg-card-hover);
      border-color: var(--border-glow);
      box-shadow: var(--neon-shadow);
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
      color: var(--text-main);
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
      color: var(--text-muted);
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
      color: var(--text-muted);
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
    .follow-toast-container {
      position: fixed;
      top: 92px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 1100;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0.5rem;
      width: min(92vw, 420px);
      pointer-events: none;
    }

    @media (max-width: 640px) {
      .follow-toast-container {
        top: 85px;
        width: calc(100vw - 1.5rem);
      }
    }

    .follow-toast {
      pointer-events: auto;
      width: 100%;
      padding: 0.85rem 1.15rem;
      border-radius: 8px;
      font-size: 0.875rem;
      font-weight: 500;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      opacity: 0;
      transform: translateY(-8px);
      transition: opacity 0.25s ease, transform 0.25s ease;
    }

    .follow-toast.show {
      opacity: 1;
      transform: translateY(0);
    }

    .follow-toast-close {
      background: transparent;
      border: none;
      color: inherit;
      cursor: pointer;
      font-size: 1.1rem;
      line-height: 1;
      padding: 0 2px;
      opacity: 0.7;
      flex-shrink: 0;
    }

    .follow-toast-close:hover {
      opacity: 1;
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
          <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
            <h1 class="author-name-title">{{ $author->author_name }}</h1>
            <span class="status-badge">
              <span class="status-dot"></span>
              Last seen Just Now
            </span>
          </div>

          @if (auth()->check() && (int) auth()->id() === (int) $author->id)
            <a href="{{ route('profile.self.edit') }}"
               class="action-btn"
               style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px; padding: 0.45rem 1rem; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
              <i data-lucide="edit-3" style="width: 15px; height: 15px;"></i>
              <span>Edit Profile</span>
            </a>
          @elseif ($canFollow ?? false)
            <button
              type="button"
              id="follow-toggle-btn"
              onclick="toggleAuthorFollow(this)"
              data-follow-url="{{ route('authors.follow', $author->id) }}"
              data-unfollow-url="{{ route('authors.unfollow', $author->id) }}"
              data-following="{{ ($isFollowing ?? false) ? '1' : '0' }}"
              style="display: inline-flex; align-items: center; gap: 6px; padding: 0.45rem 1rem; border-radius: 8px; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: all 0.15s; border: 1px solid {{ ($isFollowing ?? false) ? 'var(--border-glass)' : 'var(--primary)' }}; background: {{ ($isFollowing ?? false) ? 'var(--bg-glass)' : 'var(--primary)' }}; color: {{ ($isFollowing ?? false) ? 'var(--text-main)' : '#ffffff' }};"
            >
              <i id="follow-btn-icon" data-lucide="{{ ($isFollowing ?? false) ? 'user-check' : 'user-plus' }}" style="width: 15px; height: 15px;"></i>
              <span id="follow-btn-text">{{ ($isFollowing ?? false) ? 'Following' : 'Follow' }}</span>
            </button>
          @endif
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

        @if (isset($authorStats))
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(110px, 1fr)); gap: 0.75rem; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-glass);">
            <div>
              <div style="font-size: 1.05rem; font-weight: 800; color: var(--text-main);">{{ number_format($authorStats['total_views']) }}</div>
              <div style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted);">Total Views</div>
            </div>
            <div>
              <div style="font-size: 1.05rem; font-weight: 800; color: var(--text-main);">{{ number_format($authorStats['stories_count']) }}</div>
              <div style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted);">Stories</div>
            </div>
            <div>
              <div style="font-size: 1.05rem; font-weight: 800; color: #f59e0b;">★ {{ number_format($authorStats['avg_rating'], 1) }}</div>
              <div style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted);">Avg. Rating</div>
            </div>
            <div>
              <div style="font-size: 1.05rem; font-weight: 800; color: var(--text-main);">{{ number_format($authorStats['total_reactions']) }}</div>
              <div style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted);">Reactions</div>
            </div>
            <div>
              <div style="font-size: 1.05rem; font-weight: 800; color: var(--text-main);">{{ number_format($authorStats['total_comments']) }}</div>
              <div style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted);">Comments</div>
            </div>
          </div>
        @endif
      </div>
    </section>

    <!-- 2 Column Layout matching Image 3 -->
    <div class="profile-body-grid">
      <!-- Left Column: Following & Followers -->
      <aside class="profile-sidebar">
        <!-- Following -->
        <div class="sidebar-panel-card">
          <div class="sidebar-panel-title">Following (<span id="following-count">{{ $followingCount ?? 0 }}</span>)</div>
          @if (isset($followingList) && $followingList->isNotEmpty())
            <div class="followers-grid">
              @foreach ($followingList as $followedAuthor)
                @php
                  $followedParam = $followedAuthor->slug ?: ($followedAuthor->username ?: $followedAuthor->id);
                  $followedLabel = $followedAuthor->name ?: ($followedAuthor->username ?: 'Reader');
                @endphp
                @if ($followedParam)
                  <a href="{{ route('frontend.author.profile', $followedParam) }}" class="follower-box" title="{{ $followedLabel }}">
                    <img src="{{ $followedAuthor->avatar_url }}" alt="{{ $followedLabel }}">
                  </a>
                @else
                  <div class="follower-box" title="{{ $followedLabel }}">
                    <img src="{{ $followedAuthor->avatar_url }}" alt="{{ $followedLabel }}">
                  </div>
                @endif
              @endforeach
            </div>
          @else
            <div style="font-size: 0.82rem; color: #9ca3af;">Not following anyone yet.</div>
          @endif
        </div>

        <!-- Followers -->
        <div class="sidebar-panel-card">
          <div class="sidebar-panel-title">Followers (<span id="followers-count">{{ $followersCount ?? 0 }}</span>)</div>
          <div class="followers-grid" id="followers-grid">
            @forelse ($followersList ?? collect() as $followerUser)
              @php
                $followerParam = $followerUser->slug ?: ($followerUser->username ?: $followerUser->id);
                $followerLabel = $followerUser->name ?: ($followerUser->username ?: 'Reader');
              @endphp
              @if ($followerParam)
                <a href="{{ route('frontend.author.profile', $followerParam) }}" class="follower-box" title="{{ $followerLabel }}">
                  <img src="{{ $followerUser->avatar_url }}" alt="{{ $followerLabel }}">
                </a>
              @else
                <div class="follower-box" title="{{ $followerLabel }}">
                  <img src="{{ $followerUser->avatar_url }}" alt="{{ $followerLabel }}">
                </div>
              @endif
            @empty
              <div style="grid-column: 1 / -1; font-size: 0.82rem; color: #9ca3af;">No followers yet.</div>
            @endforelse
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
                      <span style="color: #f59e0b; font-weight: 700;">★ {{ $p->ratings_count > 0 ? number_format((float) $p->ratings_avg_rating, 1) : '0.0' }} ({{ (int) ($p->ratings_count ?? 0) }})</span>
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
          <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 14px; padding: 3rem; text-align: center; color: var(--text-muted); box-shadow: var(--glass-shadow);">
            <i data-lucide="book-open" style="width: 48px; height: 48px; margin: 0 auto 1rem; color: var(--text-dim);"></i>
            <h3 style="font-size: 1.1rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.5rem;">No posts published yet</h3>
            <p style="margin: 0; font-size: 0.9rem;">Check back soon for stories by this author.</p>
          </div>
        @endif
      </main>
    </div>
  </div>

  <div id="follow-toast-container" class="follow-toast-container" aria-live="polite"></div>

  <script src="{{ asset('app.js') }}"></script>
  <script>
    lucide.createIcons();

    function dismissFollowToast(toastEl) {
      if (!toastEl || toastEl.dataset.dismissing === '1') return;
      toastEl.dataset.dismissing = '1';
      toastEl.classList.remove('show');
      setTimeout(() => {
        if (toastEl.parentNode) toastEl.parentNode.removeChild(toastEl);
      }, 260);
    }

    function showFollowToast(message, isError = false) {
      const container = document.getElementById('follow-toast-container');
      if (!container) return;

      const toast = document.createElement('div');
      toast.className = 'follow-toast';
      toast.setAttribute('role', 'alert');
      toast.style.background = isError ? '#fef2f2' : '#f0fdf4';
      toast.style.color = isError ? '#991b1b' : '#166534';
      toast.style.border = isError ? '1px solid #fecaca' : '1px solid #bbf7d0';

      const msgSpan = document.createElement('span');
      msgSpan.innerText = message;

      const closeBtn = document.createElement('button');
      closeBtn.type = 'button';
      closeBtn.className = 'follow-toast-close';
      closeBtn.setAttribute('aria-label', 'Dismiss notification');
      closeBtn.innerHTML = '&times;';
      closeBtn.addEventListener('click', () => dismissFollowToast(toast));

      toast.appendChild(msgSpan);
      toast.appendChild(closeBtn);
      container.appendChild(toast);

      requestAnimationFrame(() => {
        toast.classList.add('show');
      });

      setTimeout(() => {
        dismissFollowToast(toast);
      }, 3000);
    }

    function toggleAuthorFollow(btn) {
      const isFollowing = btn.dataset.following === '1';
      const url = isFollowing ? btn.dataset.unfollowUrl : btn.dataset.followUrl;
      const method = isFollowing ? 'DELETE' : 'POST';

      btn.disabled = true;

      fetch(url, {
        method: method,
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
      })
      .then(async res => {
        let data = {};
        try {
          data = await res.json();
        } catch (e) {
          data = {};
        }

        if (res.status === 401) {
          throw new Error('Please login to follow this author.');
        }

        if (res.status === 403) {
          throw new Error('Your account is inactive. You cannot follow authors.');
        }

        if (!res.ok) {
          throw new Error(data.message || 'Could not update follow status.');
        }

        return data;
      })
      .then(data => {
        const nowFollowing = !!data.following;
        btn.dataset.following = nowFollowing ? '1' : '0';
        btn.style.background = nowFollowing ? 'var(--bg-glass)' : 'var(--primary)';
        btn.style.color = nowFollowing ? 'var(--text-main)' : '#ffffff';
        btn.style.borderColor = nowFollowing ? 'var(--border-glass)' : 'var(--primary)';

        const textEl = document.getElementById('follow-btn-text');
        if (textEl) textEl.innerText = nowFollowing ? 'Following' : 'Follow';

        const iconEl = document.getElementById('follow-btn-icon');
        if (iconEl) {
          iconEl.setAttribute('data-lucide', nowFollowing ? 'user-check' : 'user-plus');
          lucide.createIcons();
        }

        const followersCountEl = document.getElementById('followers-count');
        if (followersCountEl && typeof data.followers_count !== 'undefined') {
          followersCountEl.innerText = data.followers_count;
        }

        const followersGrid = document.getElementById('followers-grid');
        if (followersGrid && Array.isArray(data.followers)) {
          if (data.followers.length === 0) {
            followersGrid.innerHTML = '<div style="grid-column: 1 / -1; font-size: 0.82rem; color: #9ca3af;">No followers yet.</div>';
          } else {
            followersGrid.innerHTML = '';
            data.followers.forEach(f => {
              const box = f.profile_url ? document.createElement('a') : document.createElement('div');
              if (f.profile_url) {
                box.href = f.profile_url;
              }
              box.className = 'follower-box';
              box.title = f.name || 'Reader';
              const img = document.createElement('img');
              img.src = f.avatar_url;
              img.alt = f.name || 'Reader';
              box.appendChild(img);
              followersGrid.appendChild(box);
            });
          }
        }

        if (data.message) {
          showFollowToast(data.message, false);
        }
      })
      .catch(err => {
        showFollowToast(err.message || 'Could not update follow status.', true);
      })
      .finally(() => {
        btn.disabled = false;
      });
    }
  </script>
</body>
</html>

