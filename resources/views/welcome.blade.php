<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tamil Novels Hub — Read Tamil &amp; English Novels</title>
  <meta name="description" content="Read Tamil novels, love stories, historical epics, and competition stories online on Tamil Novels Hub.">
  <meta name="keywords" content="tamil novels, tamil stories, tamil competitions, online reading, tamil novels hub">
  <x-frontend.seo-meta
    title="Tamil Novels Hub — Read Tamil & English Novels"
    description="Read Tamil novels, love stories, historical epics, and competition stories online on Tamil Novels Hub."
    :canonical="url('/')"
    type="website" />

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

      <!-- Section 3: Competition Winners -->
      <section class="ref-section ref-card-panel">
        <div class="ref-section-head">
          <div class="section-title-group">
            <i data-lucide="crown" style="color: var(--accent-gold);"></i>
            <h3 class="section-title" style="font-size: 1.25rem;">Competition Winners</h3>
          </div>
          <a href="{{ route('competitions.winners') }}" class="ref-view-all">View All Winners →</a>
        </div>

        @if(($competitionWinners ?? collect())->isNotEmpty())
          <div class="ref-winners-grid">
            @foreach($competitionWinners as $wEntry)
              @php
                $wPost = $wEntry->post;
                $wAuthor = $wPost?->user ?? $wEntry->author;
                $wPrize = $wEntry->resolvedPrizeDisplay();
              @endphp
              <div class="ref-winner-card">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                  <span style="padding: 0.2rem 0.6rem; border-radius: 999px; background: rgba(251,191,36,0.2); color: #fbbf24; font-size: 0.75rem; font-weight: 800;">
                    Rank #{{ $wPrize->position ?? $wEntry->winner_rank ?? 1 }}{{ !empty($wPrize->title) ? ' • ' . $wPrize->title : '' }}
                  </span>
                  @if(!empty($wPrize->formatted))
                    <span style="font-size: 0.76rem; color: #6ee7b7; font-weight: 700;">{{ $wPrize->formatted }}</span>
                  @elseif(!empty($wPrize->legacy_pool) && $wPrize->legacy_pool !== 'TBA')
                    <span style="font-size: 0.76rem; color: #6ee7b7; font-weight: 700;">{{ $wPrize->legacy_pool }}</span>
                  @endif
                </div>
                @if($wPost)
                  <a href="{{ route('frontend.post.show', $wPost->title_slug) }}" style="font-weight: 700; color: #fff; text-decoration: none; font-size: 0.96rem;">
                    {{ $wPost->title }}
                  </a>
                @endif
                <div style="font-size: 0.78rem; color: var(--text-muted); display: flex; justify-content: space-between; gap: 0.5rem;">
                  <span>By {{ $wAuthor?->name ?? $wAuthor?->username ?? 'Author' }}</span>
                  <span>{{ $wEntry->competition?->title }}</span>
                </div>
              </div>
            @endforeach
          </div>
        @else
          <div style="padding: 1rem; text-align: center; color: var(--text-muted); font-size: 0.88rem;">
            Official competition winners will be announced here once competitions conclude.
          </div>
        @endif
      </section>

      <!-- Sections 4 & 5: Story Rankings & Top Ranked Writers (2-Column Row) -->
      <section class="ref-two-col">
        <!-- Left: Story Rankings -->
        <div class="ref-card-panel">
          <div class="ref-section-head">
            <div class="section-title-group">
              <i data-lucide="bar-chart-2" style="color: var(--accent-gold);"></i>
              <h3 class="section-title" style="font-size: 1.25rem;">Story Rankings</h3>
            </div>
            <a href="{{ route('rankings.stories') }}" class="ref-view-all">View All Rankings →</a>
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
            <div class="home-ranking-panel" data-ranking-period="{{ $pKey }}" style="display: {{ $pKey === 'week' ? 'grid' : 'none' }}; grid-template-columns: minmax(0, 1fr); gap: 0.65rem; min-width: 0;">
              @forelse(($storyRankings[$pKey] ?? collect())->take(5) as $rankedStory)
                @php
                  $rankCover = $rankedStory->image_default
                    ? asset($rankedStory->image_default)
                    : ($rankedStory->image_url ?: ($rankedStory->image_big ? asset($rankedStory->image_big) : asset('assets/covers/en_mogath_theeye.svg')));
                @endphp
                <a href="{{ route('frontend.post.show', $rankedStory->title_slug) }}" class="ref-rank-row">
                  <span style="font-weight: 800; font-size: 0.95rem; color: var(--accent-gold); width: 24px; flex-shrink: 0;">#{{ $rankedStory->rank }}</span>
                  <img src="{{ $rankCover }}" alt="{{ $rankedStory->title }}" loading="lazy" width="38" height="50" class="ref-rank-thumb">
                  <div style="flex: 1; min-width: 0;">
                    <div style="font-weight: 600; color: #fff; font-size: 0.9rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $rankedStory->title }}</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">By {{ $rankedStory->user?->name ?: ($rankedStory->user?->username ?: 'Admin') }}</div>
                  </div>
                  <span style="font-size: 0.8rem; font-weight: 700; color: var(--primary-light); flex-shrink: 0;">{{ number_format((int) $rankedStory->period_views) }}</span>
                </a>
              @empty
                <div style="padding: 1.25rem; text-align: center; color: var(--text-muted); font-size: 0.88rem;">No views recorded for this period yet.</div>
              @endforelse
            </div>
          @endforeach
        </div>

        <!-- Right: Top Ranked Writers -->
        <div class="ref-card-panel">
          <div class="ref-section-head">
            <div class="section-title-group">
              <i data-lucide="award" style="color: var(--primary-light);"></i>
              <h3 class="section-title" style="font-size: 1.25rem;">Top Ranked Writers</h3>
            </div>
            <a href="{{ route('rankings.writers') }}" class="ref-view-all">View All Writers →</a>
          </div>

          <div style="display: grid; gap: 0.7rem;">
            @forelse($topWriters ?? [] as $wRow)
              <x-frontend.writer-card :writerRow="$wRow" />
            @empty
              <div style="padding: 1.25rem; text-align: center; color: var(--text-muted); font-size: 0.88rem;">No ranked writers yet.</div>
            @endforelse
          </div>
        </div>
      </section>

      <!-- Sections 6, 7 & 8: Tamil Novels Hub Stats | Highlights | Meet Our Writers -->
      <section class="ref-three-col">
        <!-- Section 6: Tamil Novels Hub Stats -->
        <div class="ref-card-panel">
          <div class="ref-section-head">
            <div class="section-title-group">
              <i data-lucide="activity" style="color: var(--primary-light);"></i>
              <h3 class="section-title" style="font-size: 1.15rem;">Tamil Novels Hub Stats</h3>
            </div>
          </div>
          <div class="ref-stats-grid">
            <div class="ref-stat-box">
              <div class="ref-stat-value">{{ number_format((int) ($platformStats['total_stories'] ?? 0)) }}</div>
              <div class="ref-stat-label">Published Stories</div>
            </div>
            <div class="ref-stat-box">
              <div class="ref-stat-value">{{ number_format((int) ($platformStats['active_writers'] ?? 0)) }}</div>
              <div class="ref-stat-label">Active Writers</div>
            </div>
            <div class="ref-stat-box">
              <div class="ref-stat-value">{{ number_format((int) ($platformStats['total_competitions'] ?? 0)) }}</div>
              <div class="ref-stat-label">Competitions</div>
            </div>
            <div class="ref-stat-box">
              <div class="ref-stat-value">{{ number_format((int) ($platformStats['prizes_won'] ?? 0)) }}</div>
              <div class="ref-stat-label">Prizes Won</div>
            </div>
            <div class="ref-stat-box ref-stat-box--wide">
              <div class="ref-stat-value" style="color: var(--accent-gold);">{{ $platformStats['active_prize_pool'] ?? 'Open' }}</div>
              <div class="ref-stat-label">Active Prize Pool</div>
            </div>
          </div>
        </div>

        <!-- Section 7: Highlights -->
        <div class="ref-card-panel">
          <div class="ref-section-head">
            <div class="section-title-group">
              <i data-lucide="zap" style="color: var(--accent-gold);"></i>
              <h3 class="section-title" style="font-size: 1.15rem;">Highlights</h3>
            </div>
          </div>
          <div style="display: grid; gap: 0.85rem;">
            @if(!empty($highlights['streak_king']))
              @php $sk = $highlights['streak_king']; @endphp
              <a href="{{ route('frontend.author.profile', $sk->profile_slug) }}" class="ref-highlight-card">
                <div style="width: 42px; height: 42px; border-radius: 12px; background: rgba(251,191,36,0.16); color: #fbbf24; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                  <i data-lucide="flame"></i>
                </div>
                <div style="min-width: 0; flex: 1;">
                  <div style="font-size: 0.72rem; text-transform: uppercase; color: #fbbf24; font-weight: 700;">Writing Streak King</div>
                  <div style="font-weight: 700; color: #fff; font-size: 0.94rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $sk->user->name ?? $sk->user->username }}</div>
                  <div style="font-size: 0.78rem; color: var(--text-muted);">{{ $sk->streak_days }} {{ $sk->streak_days === 1 ? 'Day' : 'Days' }}</div>
                </div>
              </a>
            @endif

            @if(!empty($highlights['fastest_story']))
              @php $fs = $highlights['fastest_story']; @endphp
              <a href="{{ route('frontend.post.show', $fs->post->title_slug) }}" class="ref-highlight-card">
                <div style="width: 42px; height: 42px; border-radius: 12px; background: rgba(16,185,129,0.16); color: #6ee7b7; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                  <i data-lucide="trending-up"></i>
                </div>
                <div style="min-width: 0; flex: 1;">
                  <div style="font-size: 0.72rem; text-transform: uppercase; color: #6ee7b7; font-weight: 700;">Fastest Growing Story</div>
                  <div style="font-weight: 700; color: #fff; font-size: 0.94rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $fs->post->title }}</div>
                  <div style="font-size: 0.78rem; color: var(--text-muted);">{{ number_format((int) $fs->recent_reads) }} Reads</div>
                </div>
              </a>
            @endif
          </div>
        </div>

        <!-- Section 8: Meet Our Writers -->
        <div class="ref-card-panel">
          <div class="ref-section-head">
            <div class="section-title-group">
              <i data-lucide="users" style="color: var(--primary-light);"></i>
              <h3 class="section-title" style="font-size: 1.15rem;">Meet Our Writers</h3>
            </div>
            <div class="ref-carousel-controls">
              <button type="button" class="ref-carousel-btn" onclick="pageMeetWriters(-1)" aria-label="Previous writers">‹</button>
              <span id="meet-writers-page-label" style="font-size: 0.76rem; color: var(--text-muted); font-weight: 600;">1 / 1</span>
              <button type="button" class="ref-carousel-btn" onclick="pageMeetWriters(1)" aria-label="Next writers">›</button>
            </div>
          </div>

          @php $writerPages = ($meetWriters ?? collect())->chunk(4); @endphp
          <div id="meet-writers-pages">
            @forelse($writerPages as $pIdx => $writerChunk)
              <div class="meet-writers-page" data-writer-page="{{ $pIdx }}" style="display: {{ $pIdx === 0 ? 'grid' : 'none' }}; gap: 0.65rem;">
                @foreach($writerChunk as $mWriter)
                  <x-frontend.writer-card :writerRow="$mWriter" :showRank="false" />
                @endforeach
              </div>
            @empty
              <div style="padding: 1rem; text-align: center; color: var(--text-muted); font-size: 0.88rem;">No writers available yet.</div>
            @endforelse
          </div>
          <div style="margin-top: 0.75rem; text-align: right;">
            <a href="{{ route('writers.index') }}" class="ref-view-all">View All Writers →</a>
          </div>
        </div>
      </section>

      <!-- Section 9: Trending Stories (4 Tabs + Horizontal Carousel) -->
      <section class="ref-section ref-card-panel">
        <div class="ref-section-head">
          <div class="section-title-group">
            <i data-lucide="trending-up" style="color: var(--accent-gold);"></i>
            <h3 class="section-title" style="font-size: 1.25rem;">Trending Stories</h3>
          </div>
          <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div class="ref-carousel-controls">
              <button type="button" class="ref-carousel-btn" onclick="scrollRefCarousel('trending-active', -1)" aria-label="Scroll left">‹</button>
              <button type="button" class="ref-carousel-btn" onclick="scrollRefCarousel('trending-active', 1)" aria-label="Scroll right">›</button>
            </div>
            <a href="{{ route('rankings.stories') }}" class="ref-view-all">Story Rankings →</a>
          </div>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1rem;" id="trending-story-tabs">
          @foreach([
            'today' => 'Trending Today',
            'week' => 'Hot This Week',
            'all' => 'Most Visited',
            'new' => 'New Releases',
          ] as $tKey => $tLabel)
            <button type="button"
                    class="pill-btn {{ $tKey === 'today' ? 'active' : '' }}"
                    style="padding: 0.4rem 0.9rem; font-size: 0.82rem;"
                    onclick="switchTrendingTab('{{ $tKey }}', this)">
              {{ $tLabel }}
            </button>
          @endforeach
        </div>

        @foreach(['today', 'week', 'all'] as $tKey)
          <div class="ref-carousel-track trending-tab-panel" data-trending-tab="{{ $tKey }}" style="display: {{ $tKey === 'today' ? 'grid' : 'none' }};">
            @forelse(($storyRankings[$tKey] ?? collect()) as $tStory)
              <x-frontend.story-card :post="$tStory" :viewsOverride="$tStory->period_views" />
            @empty
              <div style="padding: 1.25rem; color: var(--text-muted); font-size: 0.88rem;">No trending stories recorded for this period yet.</div>
            @endforelse
          </div>
        @endforeach

        <div class="ref-carousel-track trending-tab-panel" data-trending-tab="new" style="display: none;">
          @forelse(($newReleases ?? collect()) as $nStory)
            <x-frontend.story-card :post="$nStory" badge="New" />
          @empty
            <div style="padding: 1.25rem; color: var(--text-muted); font-size: 0.88rem;">No new releases yet.</div>
          @endforelse
        </div>
      </section>

      <!-- Sections 10 & 11: Competition Reviews & Discussions (2-Column Row) -->
      <section class="ref-two-col">
        <div class="ref-card-panel">
          <div class="ref-section-head">
            <div class="section-title-group">
              <i data-lucide="star" style="color: var(--accent-gold);"></i>
              <h3 class="section-title" style="font-size: 1.25rem;">Competition Reviews</h3>
            </div>
            <a href="{{ route('competitions.reviews') }}" class="ref-view-all">View All Reviews →</a>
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

        <div class="ref-card-panel">
          <div class="ref-section-head">
            <div class="section-title-group">
              <i data-lucide="message-square" style="color: var(--primary-light);"></i>
              <h3 class="section-title" style="font-size: 1.25rem;">Discussions</h3>
            </div>
            <a href="{{ route('discussions.index') }}" class="ref-view-all">View All Discussions →</a>
          </div>
          <div style="display: grid; gap: 0.75rem;">
            @forelse($recentDiscussions ?? [] as $topic)
              <a href="{{ route('discussions.show', $topic->slug) }}"
                 style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; padding: 0.85rem; border-radius: 12px; background: rgba(255,255,255,0.03); border: 1px solid var(--border-glass); text-decoration: none; color: inherit;">
                <div style="min-width: 0; flex: 1;">
                  <div style="font-weight: 600; color: #fff; font-size: 0.9rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $topic->title }}</div>
                  <div style="font-size: 0.74rem; color: var(--text-muted); margin-top: 0.15rem;">
                    By {{ $topic->user?->name ?: ($topic->user?->username ?: 'Reader') }} • {{ $topic->created_at?->diffForHumans() }}
                  </div>
                </div>
                <span style="font-size: 0.78rem; color: var(--primary-light); flex-shrink: 0;">{{ $topic->replies_count }} Replies</span>
              </a>
            @empty
              <div style="padding: 1rem; color: var(--text-muted); font-size: 0.88rem;">Join the community discussions on stories and competitions.</div>
            @endforelse
          </div>
        </div>
      </section>

      <!-- Section 12: Regular Stories -->
      <section class="ref-section ref-card-panel">
        <div class="ref-section-head">
          <div class="section-title-group">
            <i data-lucide="book-open" style="color: var(--primary-light);"></i>
            <h3 class="section-title" style="font-size: 1.25rem;">Regular Stories</h3>
          </div>
          <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div class="ref-carousel-controls">
              <button type="button" class="ref-carousel-btn" onclick="scrollRefCarousel('regular-stories-track', -1)" aria-label="Scroll left">‹</button>
              <button type="button" class="ref-carousel-btn" onclick="scrollRefCarousel('regular-stories-track', 1)" aria-label="Scroll right">›</button>
            </div>
            <a href="{{ route('stories.regular') }}" class="ref-view-all">View All →</a>
          </div>
        </div>
        <div class="ref-carousel-track" id="regular-stories-track">
          @forelse(($regularStories ?? collect()) as $rStory)
            <x-frontend.story-card :post="$rStory" />
          @empty
            <div style="color: var(--text-muted); font-size: 0.88rem;">No regular stories yet.</div>
          @endforelse
        </div>
      </section>

      <!-- Section 13: Competition Stories -->
      <section class="ref-section ref-card-panel">
        <div class="ref-section-head">
          <div class="section-title-group">
            <i data-lucide="trophy" style="color: var(--accent-rose);"></i>
            <h3 class="section-title" style="font-size: 1.25rem;">Competition Stories</h3>
          </div>
          <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div class="ref-carousel-controls">
              <button type="button" class="ref-carousel-btn" onclick="scrollRefCarousel('competition-stories-track', -1)" aria-label="Scroll left">‹</button>
              <button type="button" class="ref-carousel-btn" onclick="scrollRefCarousel('competition-stories-track', 1)" aria-label="Scroll right">›</button>
            </div>
            <a href="{{ route('competitions.stories') }}" class="ref-view-all">View All →</a>
          </div>
        </div>
        <div class="ref-carousel-track" id="competition-stories-track">
          @forelse(($competitionStories ?? collect()) as $cEntry)
            @if($cEntry->post)
              <x-frontend.story-card :post="$cEntry->post" :badge="$cEntry->competition?->title" />
            @endif
          @empty
            <div style="color: var(--text-muted); font-size: 0.88rem;">No competition stories approved yet.</div>
          @endforelse
        </div>
      </section>

      <!-- Section 14: Genres -->
      <section class="ref-section ref-card-panel">
        <div class="ref-section-head">
          <div class="section-title-group">
            <i data-lucide="layers" style="color: var(--primary-light);"></i>
            <h3 class="section-title" style="font-size: 1.25rem;">Genres</h3>
          </div>
        </div>
        <div class="ref-genre-grid">
          @forelse(($genreCategories ?? collect()) as $gCat)
            <a href="{{ route('frontend.category', $gCat->name_slug) }}" class="ref-genre-pill">
              <span style="width: 8px; height: 8px; border-radius: 50%; background: {{ $gCat->color ?? '#a855f7' }};"></span>
              <span>{{ $gCat->name }}</span>
              <span class="ref-genre-count">{{ (int) ($gCat->posts_count ?? 0) }}</span>
            </a>
          @empty
            <span style="color: var(--text-muted); font-size: 0.88rem;">No genres available yet.</span>
          @endforelse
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

        function switchTrendingTab(tab, btn) {
          document.querySelectorAll('#trending-story-tabs .pill-btn').forEach(function (el) {
            el.classList.remove('active');
          });
          if (btn) btn.classList.add('active');
          document.querySelectorAll('.trending-tab-panel').forEach(function (panel) {
            panel.style.display = panel.getAttribute('data-trending-tab') === tab ? 'grid' : 'none';
          });
        }

        function scrollRefCarousel(targetId, direction) {
          let track = null;
          if (targetId === 'trending-active') {
            track = Array.from(document.querySelectorAll('.trending-tab-panel')).find(function (el) {
              return el.style.display !== 'none';
            });
          } else {
            track = document.getElementById(targetId);
          }
          if (track) {
            track.scrollBy({ left: direction * 440, behavior: 'smooth' });
          }
        }

        let currentWritersPage = 0;
        function pageMeetWriters(delta) {
          const pages = document.querySelectorAll('.meet-writers-page');
          if (!pages.length) return;
          currentWritersPage = (currentWritersPage + delta + pages.length) % pages.length;
          pages.forEach(function (page, idx) {
            page.style.display = idx === currentWritersPage ? 'grid' : 'none';
          });
          const label = document.getElementById('meet-writers-page-label');
          if (label) {
            label.textContent = (currentWritersPage + 1) + ' / ' + pages.length;
          }
        }
        document.addEventListener('DOMContentLoaded', function () {
          const pages = document.querySelectorAll('.meet-writers-page');
          const label = document.getElementById('meet-writers-page-label');
          if (label && pages.length) {
            label.textContent = '1 / ' + pages.length;
          }
        });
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
              Read Tamil and English novels, serials, competition stories, and author highlights on Tamil Novels Hub.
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
            <h4 class="footer-col-title">Popular Genres</h4>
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
              <li><a href="{{ route('contact.show') }}">Contact Us</a></li>
              <li><a href="{{ route('frontend.page.show', $aboutPageSlug ?? 'about-us') }}">About</a></li>
              @php
                $hardcodedFooterSlugs = ['competitions', 'competition-winners', 'story-rankings', 'writer-rankings', 'writers', 'discussions', 'contact-us', 'about-us', 'about-us-en'];
                $hardcodedFooterTitles = ['competitions', 'winners', 'story rankings', 'writer rankings', 'our writers', 'discussions', 'contact us', 'about'];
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
            <h4 class="footer-col-title">Newsletter</h4>
            <div class="newsletter-box">
              <p>Subscribe for latest Tamil novels, competitions, and author updates.</p>
              <form id="footer-newsletter-form" class="newsletter-form" action="{{ route('newsletter.subscribe') }}" method="POST">
                @csrf
                <input type="email" name="email" value="{{ old('email') }}" class="newsletter-input" placeholder="Enter your email..." required maxlength="255">
                <button type="submit" class="action-btn btn-primary" style="padding: 0.65rem 1rem;" aria-label="Subscribe">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                </button>
              </form>
              <div id="footer-newsletter-feedback" style="margin-top: 0.55rem; font-size: 0.8rem;">
                @if (session('newsletter_success'))
                  <span style="color: #6ee7b7;">{{ session('newsletter_success') }}</span>
                @elseif (session('newsletter_info'))
                  <span style="color: #93c5fd;">{{ session('newsletter_info') }}</span>
                @elseif ($errors->has('email'))
                  <span style="color: #fca5a5;">{{ $errors->first('email') }}</span>
                @endif
              </div>
            </div>
          </div>

        </div>

        <!-- Footer Bottom Copyright & Back to Top -->
        <div class="footer-bottom">
          <p>© 2026 Tamil Novels Hub. All rights reserved.</p>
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
