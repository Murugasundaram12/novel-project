<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>  3D (Papr NovelSpace) - Next-Gen 3D Reading Experience</title>
  <meta name="description" content="Read Tamil novels, love stories, historical epics, and audiobooks online with 3D interactive reading interface and glassmorphic UI design.">
  <meta name="keywords" content="tamil novels, tamil audiobooks, 3d reading, papr space, ponniyin selvan, tamil stories online">

  <!-- Stylesheet & Google Fonts -->
  <base href="{{ asset('/') }}">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

  <!-- 3D WebGL Background Canvas -->
  <canvas id="webgl-canvas"></canvas>

  <!-- Application Layout Wrapper -->
  <div class="app-container">

    @include('components.frontend-header')

    <!-- Main Content Container -->
    <main class="main-wrapper">

      <!-- Hero 3D Featured Slider Carousel Section -->
      <section class="hero-3d-section" id="hero-slider-section">
        <!-- Navigation Arrow Controls -->
        <button class="hero-slider-btn prev-btn" id="hero-prev-btn" title="Previous Slide">
          <i data-lucide="chevron-left" style="width: 20px; height: 20px;"></i>
        </button>
        <button class="hero-slider-btn next-btn" id="hero-next-btn" title="Next Slide">
          <i data-lucide="chevron-right" style="width: 20px; height: 20px;"></i>
        </button>

        <div class="hero-content" id="hero-content">
          <div class="hero-tag" id="hero-tag">
            <i data-lucide="sparkles" style="width: 16px; height: 16px;"></i> <span id="hero-tag-text"> 3D  </span>
          </div>
          <h1 class="hero-title" id="hero-title">   </h1>
          <p class="hero-desc" id="hero-desc">
                      3D       .
          </p>
          <div class="hero-buttons">
            <button class="action-btn btn-primary" id="hero-primary-cta" onclick="openReaderModal('ponniyin-selvan')" style="padding: 0.85rem 1.8rem; font-size: 1rem;">
              <i data-lucide="play-circle" style="width: 18px; height: 18px;"></i> <span id="hero-cta-text">  </span>
            </button>
            <button class="action-btn" onclick="openStudioModal()" style="padding: 0.85rem 1.5rem; font-size: 1rem;">
              <i data-lucide="pen-tool" style="width: 18px; height: 18px;"></i> <span id="hero-studio-cta">  </span>
            </button>
          </div>
        </div>

        <!-- Hero 3D Interactive Card Stack Carousel Preview -->
        <div class="hero-card-stack" id="hero-card-stack">
          <div class="stacked-card pos-front" style="background-image: url('{{ asset('assets/covers/ponniyin_selvan.svg') }}');" data-novel="ponniyin-selvan"></div>
          <div class="stacked-card pos-mid-right" style="background-image: url('{{ asset('assets/covers/en_mogath_theeye.svg') }}');" data-novel="en-mogath-theeye"></div>
          <div class="stacked-card pos-mid-left" style="background-image: url('{{ asset('assets/covers/vanjathin_madiyil.svg') }}');" data-novel="vanjathin-madiyil"></div>
          <div class="stacked-card pos-back" style="background-image: url('{{ asset('assets/covers/aadhi_mudhal.svg') }}');" data-novel="aadhi-mudhal-antham"></div>
        </div>

        <!-- Carousel Pagination Dots -->
        <div class="hero-slider-dots" id="hero-slider-dots">
          <span class="hero-dot active" data-slide="0"></span>
          <span class="hero-dot" data-slide="1"></span>
          <span class="hero-dot" data-slide="2"></span>
          <span class="hero-dot" data-slide="3"></span>
        </div>
      </section>

      <!-- Category Filter Tabs -->
      <section class="category-filter-section">
        <div class="filter-pills">
          <button class="pill-btn active" data-category="all">
            <i data-lucide="grid"></i>  (All)
          </button>
          @if(isset($homeCategories) && count($homeCategories) > 0)
            @foreach($homeCategories as $hcat)
              <button class="pill-btn" data-category="{{ $hcat->name_slug }}">
                <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: {{ $hcat->color ?? '#a855f7' }}; margin-right: 6px; box-shadow: 0 0 6px {{ $hcat->color ?? '#a855f7' }};"></span>
                {{ $hcat->name }}
              </button>
            @endforeach
          @else
            <button class="pill-btn" data-category="romance">
              <i data-lucide="heart"></i>  (Romance)
            </button>
            <button class="pill-btn" data-category="historical">
              <i data-lucide="shield"></i>  (Historical)
            </button>
            <button class="pill-btn" data-category="thriller">
              <i data-lucide="flame"></i>  &  (Thriller)
            </button>
            <button class="pill-btn" data-category="scifi">
              <i data-lucide="zap"></i>   (Sci-Fi)
            </button>
          @endif
        </div>
      </section>

      <!-- Live Competitions Section -->
      <section class="competitions-slider-section">
        <div class="section-header">
          <div class="section-title-group">
            <i data-lucide="flame" style="color: var(--accent-rose);"></i>
            <h3 class="section-title">Live Competitions <span class="live-badge">● Live</span></h3>
          </div>
          <a href="{{ route('competitions.index') }}" class="action-btn" style="text-decoration: none;">
            <span>View All Competitions</span> <i data-lucide="arrow-right"></i>
          </a>
        </div>

        <div class="competitions-carousel" id="competitions-carousel">
          @forelse($liveCompetitions ?? [] as $comp)
            <div class="competition-card" style="background-image: linear-gradient(135deg, rgba(13,5,7,0.88), rgba(124,58,237,0.55)), url('{{ $comp->cover_image ? asset($comp->cover_image) : asset('assets/covers/vanjathin_madiyil.svg') }}');">
              <div class="comp-badge">{{ $comp->badge_text ?: ($comp->category?->name ?? 'COMPETITION') }}</div>
              <div class="comp-timer"><i data-lucide="clock" style="width: 14px; height: 14px;"></i> {{ $comp->daysLeftLabel() }}</div>
              <h4 class="comp-title">{{ $comp->title }}</h4>
              <p class="comp-date">
                <i data-lucide="calendar" style="width: 14px; height: 14px;"></i>
                {{ $comp->start_date ? $comp->start_date->format('j M Y') : 'Ongoing' }}
                @if($comp->end_date) – {{ $comp->end_date->format('j M Y') }} @endif
              </p>
              <div class="comp-footer">
                <div>
                  <div class="comp-label">Prize Pool • {{ $comp->participants_count ?? 0 }} Participants</div>
                  <div class="comp-prize">{{ $comp->prize_pool ?: 'TBA' }}</div>
                </div>
                <a href="{{ route('competitions.show', $comp->slug) }}" class="action-btn btn-primary" style="padding: 0.5rem 1.2rem; text-decoration: none;">
                  View Details
                </a>
              </div>
            </div>
          @empty
            <div class="competition-card" style="background-image: linear-gradient(135deg, rgba(13,5,7,0.88), rgba(225,29,72,0.55)), url('{{ asset('assets/covers/vanjathin_madiyil.svg') }}');">
              <div class="comp-badge">WRITING CONTESTS</div>
              <div class="comp-timer"><i data-lucide="sparkles" style="width: 14px; height: 14px;"></i> Open</div>
              <h4 class="comp-title">Submit Your Story to Upcoming Competitions</h4>
              <p class="comp-date">Explore contests, rules, and entry requests.</p>
              <div class="comp-footer">
                <div>
                  <div class="comp-label">Author Participation</div>
                  <div class="comp-prize">Open</div>
                </div>
                <a href="{{ route('competitions.index') }}" class="action-btn btn-primary" style="padding: 0.5rem 1.2rem; text-decoration: none;">
                  Explore
                </a>
              </div>
            </div>
          @endforelse
        </div>
      </section>

      <!-- Story Rankings & Top Ranked Writers (2-Column Row) -->
      <section style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
        <!-- Left: Story Rankings -->
        <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 20px; padding: 1.5rem; box-shadow: var(--glass-shadow); min-width: 0; overflow: hidden;">
          <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 1rem; flex-wrap: wrap;">
            <div class="section-title-group">
              <i data-lucide="bar-chart-2" style="color: var(--accent-gold);"></i>
              <h3 class="section-title" style="font-size: 1.25rem;">Story Rankings</h3>
            </div>
            <a href="{{ route('rankings.stories') }}" style="font-size: 0.85rem; color: var(--primary-light); text-decoration: none; font-weight: 600;">View All Rankings →</a>
          </div>

          <div style="display: flex; flex-wrap: wrap; gap: 0.45rem; margin-bottom: 1rem;" id="home-ranking-tabs">
            @foreach(['today' => 'Today', 'week' => 'This Week', 'month' => 'This Month', 'all' => 'All Time'] as $pKey => $pLabel)
              <button type="button"
                      class="pill-btn {{ $pKey === 'week' ? 'active' : '' }}"
                      style="padding: 0.35rem 0.85rem; font-size: 0.8rem;"
                      onclick="switchHomeRankingTab('{{ $pKey }}', this)">
                {{ $pLabel }}
              </button>
            @endforeach
          </div>

          @foreach(['today', 'week', 'month', 'all'] as $pKey)
            <div class="home-ranking-panel" data-ranking-period="{{ $pKey }}" style="display: {{ $pKey === 'week' ? 'grid' : 'none' }}; grid-template-columns: minmax(0, 1fr); gap: 0.7rem; min-width: 0;">
              @forelse(($storyRankings[$pKey] ?? collect()) as $rankedStory)
                <a href="{{ route('frontend.post.show', $rankedStory->title_slug) }}"
                   style="display: flex; align-items: center; gap: 0.85rem; padding: 0.65rem 0.85rem; border-radius: 12px; background: rgba(255,255,255,0.03); border: 1px solid var(--border-glass); text-decoration: none; color: inherit; min-width: 0; overflow: hidden;">
                  <span style="font-weight: 800; font-size: 0.95rem; color: var(--accent-gold); width: 24px; flex-shrink: 0;">#{{ $rankedStory->rank }}</span>
                  <div style="flex: 1; min-width: 0;">
                    <div style="font-weight: 600; color: #fff; font-size: 0.92rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $rankedStory->title }}</div>
                    <div style="font-size: 0.76rem; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">By {{ $rankedStory->user?->name ?: ($rankedStory->user?->username ?: 'Admin') }}</div>
                  </div>
                  <span style="font-size: 0.82rem; font-weight: 700; color: var(--primary-light); flex-shrink: 0;">{{ number_format((int) $rankedStory->period_views) }}</span>
                </a>
              @empty
                <div style="padding: 1.25rem; text-align: center; color: var(--text-muted); font-size: 0.88rem;">No views recorded for this period yet.</div>
              @endforelse
            </div>
          @endforeach
        </div>

        <!-- Right: Top Ranked Writers -->
        <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 20px; padding: 1.5rem; box-shadow: var(--glass-shadow); min-width: 0; overflow: hidden;">
          <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 1rem; flex-wrap: wrap;">
            <div class="section-title-group">
              <i data-lucide="award" style="color: var(--primary-light);"></i>
              <h3 class="section-title" style="font-size: 1.25rem;">Top Ranked Writers</h3>
            </div>
            <a href="{{ route('rankings.writers') }}" style="font-size: 0.85rem; color: var(--primary-light); text-decoration: none; font-weight: 600;">View All Writers →</a>
          </div>

          <div style="display: grid; gap: 0.75rem;">
            @forelse($topWriters ?? [] as $wRow)
              @php
                $wUser = $wRow->user;
                $wAvatar = !empty($wUser->avatar) && file_exists(public_path($wUser->avatar)) ? asset($wUser->avatar) : asset('assets/covers/ponniyin_selvan.svg');
              @endphp
              <a href="{{ route('frontend.author.profile', $wRow->profile_slug) }}"
                 style="display: flex; align-items: center; gap: 0.85rem; padding: 0.7rem 0.9rem; border-radius: 12px; background: rgba(255,255,255,0.03); border: 1px solid var(--border-glass); text-decoration: none; color: inherit;">
                <span style="font-weight: 800; color: var(--accent-gold); width: 24px;">#{{ $wRow->rank }}</span>
                <img src="{{ $wAvatar }}" alt="{{ $wUser->name ?: $wUser->username }}" style="width: 40px; height: 40px; border-radius: 10px; object-fit: cover;">
                <div style="flex: 1; min-width: 0;">
                  <div style="font-weight: 700; color: #fff; font-size: 0.92rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $wUser->name ?: $wUser->username }}</div>
                  <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $wRow->stories_count }} Stories • {{ number_format($wRow->total_views) }} Views</div>
                </div>
                <span style="font-size: 0.78rem; font-weight: 700; color: #fbbf24;">{{ number_format($wRow->xp) }} XP</span>
              </a>
            @empty
              <div style="padding: 1.25rem; text-align: center; color: var(--text-muted); font-size: 0.88rem;">No ranked writers yet.</div>
            @endforelse
          </div>
        </div>
      </section>

      <!-- 3D Novels Showcase Grid -->
      <section class="novels-showcase-section">
        <div class="section-header">
          <div class="section-title-group">
            <i data-lucide="trending-up"></i>
            <h3 class="section-title">Trending Stories</h3>
          </div>
          <a href="{{ route('rankings.stories') }}" class="action-btn" style="text-decoration: none;">
            <span>Story Rankings</span> <i data-lucide="arrow-right"></i>
          </a>
        </div>

        <div class="novels-grid" id="novels-grid-container">
          <!-- Published posts are rendered from the database by app.js. -->
        </div>
      </section>

      <!-- Competition Reviews & Discussions (2-Column Row) -->
      <section style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
        <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 20px; padding: 1.5rem;">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <div class="section-title-group">
              <i data-lucide="star" style="color: var(--accent-gold);"></i>
              <h3 class="section-title" style="font-size: 1.25rem;">Competition Reviews</h3>
            </div>
            <a href="{{ route('competitions.reviews') }}" style="font-size: 0.85rem; color: var(--primary-light); text-decoration: none; font-weight: 600;">View All Reviews →</a>
          </div>
          <div style="display: grid; gap: 0.75rem;">
            @forelse($recentReviews ?? [] as $rev)
              <div style="padding: 0.85rem; border-radius: 12px; background: rgba(255,255,255,0.03); border: 1px solid var(--border-glass);">
                <div style="display: flex; justify-content: space-between; font-size: 0.82rem; margin-bottom: 0.25rem;">
                  <strong style="color: #fff;">{{ $rev->user?->name ?: $rev->user?->username }}</strong>
                  <span style="color: #fbbf24;">★ {{ $rev->rating }}/5</span>
                </div>
                <p style="margin: 0; font-size: 0.84rem; color: var(--text-muted);">{{ \Illuminate\Support\Str::limit($rev->review_text, 110) }}</p>
              </div>
            @empty
              <div style="padding: 1rem; color: var(--text-muted); font-size: 0.88rem;">Where feedback matters! Be the first to review a competition.</div>
            @endforelse
          </div>
        </div>

        <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 20px; padding: 1.5rem;">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <div class="section-title-group">
              <i data-lucide="message-square" style="color: var(--primary-light);"></i>
              <h3 class="section-title" style="font-size: 1.25rem;">Discussions</h3>
            </div>
            <a href="{{ route('discussions.index') }}" style="font-size: 0.85rem; color: var(--primary-light); text-decoration: none; font-weight: 600;">View All Discussions →</a>
          </div>
          <div style="display: grid; gap: 0.75rem;">
            @forelse($recentDiscussions ?? [] as $topic)
              <a href="{{ route('discussions.show', $topic->slug) }}"
                 style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; padding: 0.85rem; border-radius: 12px; background: rgba(255,255,255,0.03); border: 1px solid var(--border-glass); text-decoration: none; color: inherit;">
                <span style="font-weight: 600; color: #fff; font-size: 0.9rem;">{{ $topic->title }}</span>
                <span style="font-size: 0.78rem; color: var(--primary-light); flex-shrink: 0;">{{ $topic->replies_count }} Replies</span>
              </a>
            @empty
              <div style="padding: 1rem; color: var(--text-muted); font-size: 0.88rem;">Join the community discussions on stories and competitions.</div>
            @endforelse
          </div>
        </div>
      </section>

      <!-- Regular Stories & Competition Stories -->
      <section style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
        <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 20px; padding: 1.5rem;">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <h3 class="section-title" style="font-size: 1.2rem; margin: 0;">Regular Stories</h3>
            <a href="{{ route('stories.regular') }}" style="font-size: 0.85rem; color: var(--primary-light); text-decoration: none; font-weight: 600;">View All →</a>
          </div>
          <div style="display: grid; gap: 0.65rem;">
            @forelse(($regularStories ?? collect())->take(5) as $rStory)
              <a href="{{ route('frontend.post.show', $rStory->title_slug) }}" style="display: flex; justify-content: space-between; align-items: center; padding: 0.65rem 0.85rem; border-radius: 10px; background: rgba(255,255,255,0.03); text-decoration: none; color: #fff; font-size: 0.9rem;">
                <span style="font-weight: 600;">{{ $rStory->title }}</span>
                <span style="font-size: 0.76rem; color: var(--text-muted);">{{ number_format((int) $rStory->pageviews) }} Views</span>
              </a>
            @empty
              <div style="color: var(--text-muted); font-size: 0.88rem;">No regular stories yet.</div>
            @endforelse
          </div>
        </div>

        <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 20px; padding: 1.5rem;">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <h3 class="section-title" style="font-size: 1.2rem; margin: 0;">Competition Stories</h3>
            <a href="{{ route('competitions.stories') }}" style="font-size: 0.85rem; color: var(--primary-light); text-decoration: none; font-weight: 600;">View All →</a>
          </div>
          <div style="display: grid; gap: 0.65rem;">
            @forelse(($competitionStories ?? collect())->take(5) as $cEntry)
              @if($cEntry->post)
                <a href="{{ route('frontend.post.show', $cEntry->post->title_slug) }}" style="display: flex; justify-content: space-between; align-items: center; padding: 0.65rem 0.85rem; border-radius: 10px; background: rgba(255,255,255,0.03); text-decoration: none; color: #fff; font-size: 0.9rem;">
                  <span style="font-weight: 600;">{{ $cEntry->post->title }}</span>
                  <span style="font-size: 0.74rem; color: #f43f5e;">{{ $cEntry->competition?->title }}</span>
                </a>
              @endif
            @empty
              <div style="color: var(--text-muted); font-size: 0.88rem;">No competition stories approved yet.</div>
            @endforelse
          </div>
        </div>
      </section>

      <script>
        function switchHomeRankingTab(period, btn) {
          document.querySelectorAll('#home-ranking-tabs .pill-btn').forEach(function (el) {
            el.classList.remove('active');
          });
          if (btn) btn.classList.add('active');
          document.querySelectorAll('.home-ranking-panel').forEach(function (panel) {
            panel.style.display = panel.getAttribute('data-ranking-period') === period ? 'grid' : 'none';
          });
        }
      </script>

    </main>

    <!-- Footer Section -->
    <footer class="app-footer">
      <div class="footer-container">
        <div class="footer-grid">

          <!-- Column 1: Brand & Mission -->
          <div class="footer-brand">
            <a href="#" class="brand-logo">
              <div class="logo-icon">
                <i data-lucide="book-open"></i>
              </div>
              <div class="brand-text">
                <span>NOVELSPACE</span> 3D
                <span class="brand-badge">PAPR</span>
              </div>
            </a>
            <p class="footer-desc">
               ,     3D         .
            </p>
            <div class="social-links">
              <a href="#" class="social-btn" title="Twitter / X">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4l11.733 16h4.267l-11.733 -16z"/><path d="M4 20l6.768 -6.768m2.46 -2.46l6.772 -6.772"/></svg>
              </a>
              <a href="#" class="social-btn" title="Instagram">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
              </a>
              <a href="#" class="social-btn" title="YouTube">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.56 49.56 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><polygon points="10 15 15 12 10 9 10 15"/></svg>
              </a>
              <a href="#" class="social-btn" title="GitHub">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"/><path d="M9 18c-4.51 2-5-2-7-2"/></svg>
              </a>
              <a href="#" class="social-btn" title="Telegram">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
              </a>
            </div>
          </div>

          <!-- Column 2: Popular Categories -->
          <div class="footer-col">
            <h4 class="footer-col-title"> </h4>
            <ul class="footer-links">
              @if(isset($menuCategories) && count($menuCategories) > 0)
                @foreach($menuCategories->take(5) as $fCat)
                  <li>
                    <a href="{{ route('frontend.category', $fCat->name_slug) }}" style="display: flex; align-items: center; gap: 6px;">
                      <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: {{ $fCat->color ?? '#a855f7' }};"></span>
                      {{ $fCat->name }}
                    </a>
                  </li>
                @endforeach
              @else
                <li><a href="#" onclick="filterByCategory('historical'); return false;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--primary-light); margin-right: 6px;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>  (Historical)</a></li>
                <li><a href="#" onclick="filterByCategory('romance'); return false;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-rose); margin-right: 6px;"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>  (Romance)</a></li>
                <li><a href="#" onclick="filterByCategory('thriller'); return false;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-rose); margin-right: 6px;"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 3.5z"/></svg>   (Thriller)</a></li>
                <li><a href="#" onclick="filterByCategory('scifi'); return false;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-gold); margin-right: 6px;"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>   (Sci-Fi)</a></li>
              @endif
            </ul>
          </div>

          <!-- Column 3: Important Links -->
          <div class="footer-col">
            <h4 class="footer-col-title">Important Links</h4>
            <ul class="footer-links">
              <li><a href="{{ route('competitions.index') }}">Competitions</a></li>
              <li><a href="{{ route('competitions.winners') }}">Winners</a></li>
              <li><a href="{{ route('rankings.stories') }}">Story Rankings</a></li>
              <li><a href="{{ route('rankings.writers') }}">Writer Rankings</a></li>
              <li><a href="{{ route('writers.index') }}">Our Writers</a></li>
              <li><a href="{{ route('discussions.index') }}">Discussions</a></li>
              @php
                $hardcodedFooterSlugs = ['competitions', 'competition-winners', 'story-rankings', 'writer-rankings', 'writers', 'discussions'];
                $hardcodedFooterTitles = ['competitions', 'winners', 'story rankings', 'writer rankings', 'our writers', 'discussions'];
                $seenFooterSlugs = [];
              @endphp
              @foreach($footerPages ?? [] as $fPage)
                @php
                  $fSlug = strtolower((string) $fPage->slug);
                  $fTitle = strtolower(trim((string) $fPage->title));
                  $isDuplicate = in_array($fSlug, $hardcodedFooterSlugs, true)
                      || in_array($fTitle, $hardcodedFooterTitles, true)
                      || isset($seenFooterSlugs[$fSlug]);
                  $seenFooterSlugs[$fSlug] = true;
                @endphp
                @if (!$isDuplicate)
                  <li><a href="{{ route('frontend.page.show', $fPage->slug) }}">{{ $fPage->title }}</a></li>
                @endif
              @endforeach
            </ul>
          </div>

          <!-- Column 4: Newsletter -->
          <div class="footer-col">
            <h4 class="footer-col-title"> </h4>
            <div class="newsletter-box">
              <p>   3D     .</p>
              <form class="newsletter-form" onsubmit="alert('  !     .'); return false;">
                <input type="email" class="newsletter-input" placeholder=" ..." required>
                <button type="submit" class="action-btn btn-primary" style="padding: 0.65rem 1rem;">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                </button>
              </form>
            </div>
          </div>

        </div>

        <!-- Footer Bottom Copyright & Back to Top -->
        <div class="footer-bottom">
          <p>© 2026 PAPR NOVELSPACE 3D.   .</p>
          <button class="back-to-top-btn" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" title="Back to Top">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
          </button>
        </div>
      </div>
    </footer>

    <!-- Floating Mobile Bottom Nav (Papr style) -->
    <nav class="mobile-bottom-nav">
      <a href="#" class="mobile-nav-item active">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        <span></span>
      </a>
      <a href="#" class="mobile-nav-item" onclick="openStudioModal(); return false;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19 7-7 3 3-7 7-3-3z"/><path d="m18 13-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="m2 2 7.586 7.586"/><circle cx="11" cy="11" r="2"/></svg>
        <span>Studio</span>
      </a>
      <a href="#" class="mobile-nav-item" onclick="openReaderModal('ponniyin-selvan'); return false;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        <span></span>
      </a>
    </nav>

  </div>

  <!-- 3D READER MODAL -->
  <div class="reader-modal" id="reader-modal">
    <!-- Reader Toolbar -->
    <div class="reader-toolbar">
      <div class="reader-title-group">
        <h4 id="reader-novel-title"> </h4>
        <p id="reader-novel-author"> </p>
      </div>

      <div class="reader-controls">
        <button class="icon-toggle-btn" onclick="adjustReaderFontSize(-0.05)" title="Decrease Font Size">A-</button>
        <button class="icon-toggle-btn" onclick="adjustReaderFontSize(0.05)" title="Increase Font Size">A+</button>
        <button class="icon-toggle-btn" onclick="setReaderTheme('dark')" title="Dark Theme" style="background: #0b0b12; color: #fff;"></button>
        <button class="icon-toggle-btn" onclick="setReaderTheme('sepia')" title="Sepia Theme" style="background: #fbf0d9; border-color: #d6c09a;"></button>
        <button class="icon-toggle-btn" onclick="setReaderTheme('light')" title="Light Theme" style="background: #fff; color: #000;"></button>
        <button class="icon-toggle-btn" onclick="closeReaderModal()" title="Close Reader">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>
    </div>

    <!-- Reader Paper Sheet Scrollable Container -->
    <div class="reader-body" id="reader-body-scroll">
      <div class="reader-paper-sheet" id="reader-paper-sheet">
        <!-- Chapter text dynamically populated -->
      </div>
    </div>

    <!-- Floating Audio Narration Bar -->
    <div class="audio-player-bar" id="reader-audio-bar">
      <div class="audio-info">
        <div class="pulse-wave">
          <div class="pulse-bar"></div>
          <div class="pulse-bar"></div>
          <div class="pulse-bar"></div>
          <div class="pulse-bar"></div>
        </div>
        <span id="audio-title-text" style="font-size: 0.85rem; font-weight: 600;">  (Tamil Audio Narration)</span>
      </div>

      <button class="action-btn btn-primary" onclick="toggleAudioNarration()" style="border-radius: 50%; width: 42px; height: 42px; padding: 0; display: flex; align-items: center; justify-content: center;">
        <i data-lucide="play" id="audio-play-icon"></i>
      </button>
    </div>
  </div>

  <!-- 3D BOOK STUDIO CUSTOMIZER MODAL -->
  <div class="studio-modal" id="studio-modal">
    <div class="studio-content">
      <div class="studio-preview">
        <h4 style="margin-bottom: 1.5rem; font-size: 1.2rem;">3D    (3D Book Cover)</h4>
        <div class="preview-3d-book" id="preview-3d-book">
          <span style="font-size: 0.75rem; text-transform: uppercase; color: var(--accent-gold); font-weight: 700;">TAMIL NOVEL 3D</span>
          <h3 id="preview-book-title" style="font-size: 1.3rem; margin-top: 0.5rem; font-family: 'Mukta Malar', sans-serif;">  </h3>
          <p id="preview-book-author" style="font-size: 0.85rem; opacity: 0.8; margin-top: 0.2rem;"> </p>
        </div>
      </div>

      <div class="studio-form">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
          <h3 style="font-size: 1.4rem;">3D Author Studio</h3>
          <button class="icon-toggle-btn" onclick="closeStudioModal()"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>

        <div class="form-group">
          <label>  (Book Title)</label>
          <input type="text" id="studio-title-input" class="form-input" value="  ">
        </div>

        <div class="form-group">
          <label>  (Author Name)</label>
          <input type="text" id="studio-author-input" class="form-input" value=" ">
        </div>

        <div class="form-group">
          <label>3D    (Theme Color)</label>
          <input type="color" id="studio-color-input" class="form-input" value="#7c3aed" style="height: 45px; cursor: pointer;">
        </div>

        <button class="action-btn btn-primary" onclick="alert(' 3D   !'); closeStudioModal();" style="width: 100%; margin-top: 1.5rem; padding: 0.9rem;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 6px;"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg> 3D   (Publish 3D Book)
        </button>
      </div>
    </div>
  </div>

  <!-- Three.js & GSAP CDNs -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

  <!-- Application JS -->
  <script>
    window.PUBLIC_POSTS = @json($publicPosts ?? []);
  </script>
  <script src="{{ asset('app.js') }}"></script>
</body>
</html>
