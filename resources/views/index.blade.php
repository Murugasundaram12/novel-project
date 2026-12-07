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

    <!-- Header Navigation Bar -->
    <header class="header-nav">
      <div class="nav-content">
        
        <!-- Brand Logo with Feather Quill Icon & Tagline -->
        <a href="#" class="brand-logo">
          <div class="logo-icon">
            <i data-lucide="feather" style="position: absolute; top: 5px; right: 5px; width: 16px; height: 16px; color: var(--accent-gold);"></i>
            <i data-lucide="book-open" style="width: 22px; height: 22px;"></i>
          </div>
          <div class="brand-text-container">
            <div class="brand-title">
              TAMIL NOVELS <span class="hub-text">HUB</span>
            </div>
            <div class="brand-tagline">READ • WRITE • EXPRESS • INSPIRE</div>
          </div>
        </a>

        <!-- Center Navigation Menu Items (Desktop) -->
        <ul class="nav-menu-list">
          <li class="nav-item active">
            <a href="#" class="nav-link"><i data-lucide="home" style="width: 15px; height: 15px;"></i> </a>
          </li>
          
          <li class="nav-item">
            <a href="#" class="nav-link">
               <i data-lucide="chevron-down" style="width: 14px; height: 14px; opacity: 0.7;"></i>
            </a>
            <div class="nav-dropdown">
              <a href="#" class="dropdown-link" onclick="filterByCategory('all'); return false;"><i data-lucide="trending-up" style="width: 14px; height: 14px;"></i>  </a>
              <a href="#" class="dropdown-link" onclick="filterByCategory('all'); return false;"><i data-lucide="award" style="width: 14px; height: 14px;"></i>   </a>
              <a href="#voices-section" class="dropdown-link"><i data-lucide="users" style="width: 14px; height: 14px;"></i>  </a>
            </div>
          </li>

          <li class="nav-item">
            <a href="#voices-section" class="nav-link"></a>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">
               <span class="live-badge">● Live</span> <i data-lucide="chevron-down" style="width: 14px; height: 14px; opacity: 0.7;"></i>
            </a>
            <div class="nav-dropdown">
              <a href="#" class="dropdown-link" onclick="alert('Live Competition: Anti-Hero Romance Challenge 2026!'); return false;"><i data-lucide="flame" style="width: 14px; height: 14px;"></i>  </a>
              <a href="#" class="dropdown-link" onclick="alert('  !'); return false;"><i data-lucide="trophy" style="width: 14px; height: 14px;"></i>  </a>
            </div>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">
               <i data-lucide="chevron-down" style="width: 14px; height: 14px; opacity: 0.7;"></i>
            </a>
            <div class="nav-dropdown">
              <a href="#" class="dropdown-link" onclick="openReaderModal('ponniyin-selvan'); return false;"><i data-lucide="book-open" style="width: 14px; height: 14px;"></i> 3D  </a>
              <a href="#" class="dropdown-link" onclick="openReaderModal('en-mogath-theeye'); return false;"><i data-lucide="layers" style="width: 14px; height: 14px;"></i>  </a>
              <a href="#" class="dropdown-link" onclick="openReaderModal('ponniyin-selvan'); return false;"><i data-lucide="headphones" style="width: 14px; height: 14px;"></i>   </a>
            </div>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">
               <i data-lucide="chevron-down" style="width: 14px; height: 14px; opacity: 0.7;"></i>
            </a>
            <div class="nav-dropdown">
              <a href="#" class="dropdown-link" onclick="filterByCategory('romance'); return false;"><i data-lucide="heart" style="width: 14px; height: 14px;"></i>  (Romance)</a>
              <a href="#" class="dropdown-link" onclick="filterByCategory('historical'); return false;"><i data-lucide="shield" style="width: 14px; height: 14px;"></i>  (Historical)</a>
              <a href="#" class="dropdown-link" onclick="filterByCategory('thriller'); return false;"><i data-lucide="flame" style="width: 14px; height: 14px;"></i>   (Thriller)</a>
              <a href="#" class="dropdown-link" onclick="filterByCategory('scifi'); return false;"><i data-lucide="zap" style="width: 14px; height: 14px;"></i>   (Sci-Fi)</a>
            </div>
          </li>
        </ul>

        <!-- Search Bar -->
        <div class="search-box">
          <i data-lucide="search" class="search-icon"></i>
          <input type="text" id="main-search-input" class="search-input" placeholder="...">
        </div>

        <!-- Header Action Controls -->
        <div class="nav-actions">
          <!-- Theme Palette Toggle Button -->
          <button class="action-btn header-theme-btn" id="header-theme-btn" onclick="toggleThemePopover(event)" type="button" title="Change Theme Palette ( )">
            <i data-lucide="palette" style="width: 16px; height: 16px;"></i> <span>Theme</span>
          </button>

          <!-- Language Switcher Header Button -->
          <button class="action-btn header-lang-btn" id="header-lang-btn" onclick="toggleLanguage()" type="button" title="Switch Language /  ">
            <i data-lucide="globe" style="width: 16px; height: 16px;"></i> <span id="header-lang-text">EN</span>
          </button>

          <!-- Auth Buttons -->
          @auth
            @if (checkUserPermission('admin_panel_access'))
              <a href="{{ route('dashboard') }}" class="action-btn btn-login" style="text-decoration: none; background: rgba(37, 99, 235, 0.3); border-color: #3b82f6; color: #93c5fd;" title="Admin Panel">
                <i data-lucide="shield" style="width: 16px; height: 16px;"></i> <span>Admin Panel</span>
              </a>
            @endif
            <a href="{{ route('logout') }}" class="action-btn btn-register" style="text-decoration: none; cursor: pointer;" title="Logout">
              <i data-lucide="log-out" style="width: 16px; height: 16px;"></i> <span>Logout</span>
            </a>
          @else
            <a href="{{ route('login') }}" class="action-btn btn-login" style="text-decoration: none;" title="Admin Login">
              <i data-lucide="log-in" style="width: 16px; height: 16px;"></i> <span>Login</span>
            </a>
            <a href="{{ route('login') }}" class="action-btn btn-register" style="text-decoration: none;" title="Register">
              <i data-lucide="user-plus" style="width: 16px; height: 16px;"></i> <span>Register</span>
            </a>
          @endauth

          <!-- Mobile Hamburger Toggle Button -->
          <button class="action-btn mobile-menu-btn" id="mobile-menu-toggle-btn" onclick="toggleMobileDrawer()" title="Toggle Navigation Menu">
            <i data-lucide="menu" style="width: 20px; height: 20px;"></i>
          </button>
        </div>

      </div>
    </header>

    <!-- Mobile Navigation Sliding Drawer Overlay -->
    <div class="mobile-drawer-overlay" id="mobile-drawer">
      <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--border-glass); padding-bottom: 1rem;">
        <div class="brand-title">TAMIL NOVELS <span class="hub-text">HUB</span> 3D</div>
        <button class="icon-toggle-btn" id="close-mobile-drawer-btn"><i data-lucide="x" style="width: 18px; height: 18px;"></i></button>
      </div>

      <div style="display: flex; flex-direction: column; gap: 0.75rem;">
        <a href="#" class="nav-link" onclick="closeMobileDrawer()"><i data-lucide="home" style="width: 16px; height: 16px;"></i>  (Home)</a>
        <a href="#" class="nav-link" onclick="filterByCategory('all'); closeMobileDrawer()"><i data-lucide="trending-up" style="width: 16px; height: 16px;"></i>  (Rankings)</a>
        <a href="#voices-section" class="nav-link" onclick="closeMobileDrawer()"><i data-lucide="users" style="width: 16px; height: 16px;"></i>  (Writers)</a>
        <a href="#" class="nav-link" onclick="alert('Live Competition!'); closeMobileDrawer()"><i data-lucide="flame" style="width: 16px; height: 16px;"></i>  (Competitions) <span class="live-badge">● Live</span></a>
        <a href="#" class="nav-link" onclick="openReaderModal('ponniyin-selvan'); closeMobileDrawer()"><i data-lucide="book-open" style="width: 16px; height: 16px;"></i>  (Stories)</a>
      </div>

      <div style="display: flex; gap: 0.75rem; margin-top: auto;">
        @auth
          @if (checkUserPermission('admin_panel_access'))
            <a href="{{ route('dashboard') }}" class="action-btn btn-login" style="flex: 1; text-align: center; text-decoration: none; justify-content: center; background: rgba(37, 99, 235, 0.3);"><i data-lucide="shield" style="width: 16px; height: 16px;"></i> Admin Panel</a>
          @endif
          <a href="{{ route('logout') }}" class="action-btn btn-register" style="flex: 1; text-align: center; text-decoration: none; justify-content: center;"><i data-lucide="log-out" style="width: 16px; height: 16px;"></i> Logout</a>
        @else
          <a href="{{ route('login') }}" class="action-btn btn-login" style="flex: 1; text-align: center; text-decoration: none; justify-content: center;"><i data-lucide="log-in" style="width: 16px; height: 16px;"></i> Login</a>
          <a href="{{ route('login') }}" class="action-btn btn-register" style="flex: 1; text-align: center; text-decoration: none; justify-content: center;"><i data-lucide="user-plus" style="width: 16px; height: 16px;"></i> Register</a>
        @endauth
      </div>
    </div>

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
        </div>
      </section>

      <!-- Live Competitions Auto Slider Banner Section -->
      <section class="competitions-slider-section">
        <div class="section-header">
          <div class="section-title-group">
            <i data-lucide="flame" style="color: var(--accent-rose);"></i>
            <h3 class="section-title">   <span class="live-badge">● Live</span></h3>
          </div>
          <button class="action-btn" onclick="alert('  !');">
            <span>View All Competitions</span> <i data-lucide="arrow-right"></i>
          </button>
        </div>

        <div class="competitions-carousel" id="competitions-carousel">
          <!-- Contest Card 1 -->
          <div class="competition-card" style="background-image: linear-gradient(135deg, rgba(13,5,7,0.85), rgba(225,29,72,0.6)), url('{{ asset('assets/covers/vanjathin_madiyil.svg') }}');">
            <div class="comp-badge">ANTI-HERO ROMANCE</div>
            <div class="comp-timer"><i data-lucide="clock" style="width: 14px; height: 14px;"></i> 91 Days Left</div>
            <h4 class="comp-title">Anti-Hero Love Stories Challenge</h4>
            <p class="comp-date"><i data-lucide="calendar" style="width: 14px; height: 14px;"></i> 1 Jul 2026 – 31 Dec 2026</p>
            <div class="comp-footer">
              <div>
                <div class="comp-label">Prize Pool</div>
                <div class="comp-prize">₹5,000</div>
              </div>
              <button class="action-btn btn-primary" onclick="alert('  (Details)');" style="padding: 0.5rem 1.2rem;">
                View Details
              </button>
            </div>
          </div>

          <!-- Contest Card 2 -->
          <div class="competition-card" style="background-image: linear-gradient(135deg, rgba(4,13,10,0.85), rgba(16,185,129,0.6)), url('{{ asset('assets/covers/mazhaimugil.svg') }}');">
            <div class="comp-badge" style="background: rgba(16, 185, 129, 0.25); color: #34d399;">HISTORICAL EPIC 2026</div>
            <div class="comp-timer"><i data-lucide="clock" style="width: 14px; height: 14px;"></i> 45 Days Left</div>
            <h4 class="comp-title">   2026</h4>
            <p class="comp-date"><i data-lucide="calendar" style="width: 14px; height: 14px;"></i> 15 Aug 2026 – 15 Nov 2026</p>
            <div class="comp-footer">
              <div>
                <div class="comp-label">Prize Pool</div>
                <div class="comp-prize" style="color: #34d399;">₹10,000</div>
              </div>
              <button class="action-btn btn-primary" onclick="alert('  (Details)');" style="padding: 0.5rem 1.2rem;">
                View Details
              </button>
            </div>
          </div>

          <!-- Contest Card 3 -->
          <div class="competition-card" style="background-image: linear-gradient(135deg, rgba(5,11,20,0.85), rgba(37,99,235,0.6)), url('{{ asset('assets/covers/aadhi_mudhal.svg') }}');">
            <div class="comp-badge" style="background: rgba(59, 130, 246, 0.25); color: #60a5fa;">SCI-FI FANTASY 2085</div>
            <div class="comp-timer"><i data-lucide="clock" style="width: 14px; height: 14px;"></i> 60 Days Left</div>
            <h4 class="comp-title">   </h4>
            <p class="comp-date"><i data-lucide="calendar" style="width: 14px; height: 14px;"></i> 1 Sep 2026 – 30 Nov 2026</p>
            <div class="comp-footer">
              <div>
                <div class="comp-label">Prize Pool</div>
                <div class="comp-prize" style="color: #60a5fa;">₹7,500</div>
              </div>
              <button class="action-btn btn-primary" onclick="alert('  (Details)');" style="padding: 0.5rem 1.2rem;">
                View Details
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- 3D Novels Showcase Grid -->
      <section class="novels-showcase-section">
        <div class="section-header">
          <div class="section-title-group">
            <i data-lucide="trending-up"></i>
            <h3 class="section-title">  (Trending Novels)</h3>
          </div>
        </div>

        <div class="novels-grid" id="novels-grid-container">
          <!-- Dynamic 3D Cards Injected via app.js -->
        </div>
      </section>

      <!-- Reader Voices Section (Papr.space style) -->
      <section class="voices-section">
        <div class="section-header">
          <div class="section-title-group">
            <i data-lucide="message-square"></i>
            <h3 class="section-title">  (Reader Voices)</h3>
          </div>
        </div>

        <div class="voices-carousel">
          <div class="voice-card">
            <div class="voice-header">
              <div class="avatar-img">VS</div>
              <div class="user-info">
                <h5>  (Viya Sri)</h5>
                <p>24  </p>
              </div>
            </div>
            <p class="quote-text">
              "     16 ! 3D     ."
            </p>
          </div>

          <div class="voice-card">
            <div class="voice-header">
              <div class="avatar-img" style="background: linear-gradient(135deg, var(--secondary), var(--accent-gold));">NK</div>
              <div class="user-info">
                <h5> </h5>
                <p>1   </p>
              </div>
            </div>
            <p class="quote-text">
              "         !   ."
            </p>
          </div>

          <div class="voice-card">
            <div class="voice-header">
              <div class="avatar-img" style="background: linear-gradient(135deg, var(--accent-rose), var(--primary));">AR</div>
              <div class="user-info">
                <h5> </h5>
                <p>3   </p>
              </div>
            </div>
            <p class="quote-text">
              "  3D         ."
            </p>
          </div>
        </div>
      </section>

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
              <li><a href="#" onclick="filterByCategory('historical'); return false;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--primary-light); margin-right: 6px;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>  (Historical)</a></li>
              <li><a href="#" onclick="filterByCategory('romance'); return false;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-rose); margin-right: 6px;"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>  (Romance)</a></li>
              <li><a href="#" onclick="filterByCategory('thriller'); return false;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-rose); margin-right: 6px;"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 3.5z"/></svg>   (Thriller)</a></li>
              <li><a href="#" onclick="filterByCategory('scifi'); return false;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-gold); margin-right: 6px;"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>   (Sci-Fi)</a></li>
            </ul>
          </div>

          <!-- Column 3: Quick Features -->
          <div class="footer-col">
            <h4 class="footer-col-title"> </h4>
            <ul class="footer-links">
              <li><a href="#" onclick="openStudioModal(); return false;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-gold); margin-right: 6px;"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg> 3D Author Studio</a></li>
              <li><a href="#" onclick="openReaderModal('ponniyin-selvan'); return false;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--primary-light); margin-right: 6px;"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H3a1 1 0 0 1-1-1v-5a9 9 0 0 1 18 0v5a1 1 0 0 1-1 1h-3a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/></svg>    (Audio)</a></li>
              <li><a href="#" onclick="openReaderModal('ponniyin-selvan'); return false;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-gold); margin-right: 6px;"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>   3D</a></li>
              <li><a href="#" onclick="openReaderModal('en-mogath-theeye'); return false;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--primary-light); margin-right: 6px;"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>   </a></li>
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

  <!-- Floating Language Switcher Widget (Tamil <-> English) -->
  <div class="floating-lang-widget">
    <button class="floating-lang-btn" id="floating-lang-btn" onclick="toggleLanguage()" title="Switch Language /   (Tamil / English)">
      <span id="floating-lang-text">EN</span>
    </button>
  </div>

  <!-- Floating Theme Switcher Widget -->
  <div class="floating-theme-widget">
    <button class="floating-theme-btn" id="floating-theme-btn" onclick="toggleThemePopover(event)" type="button" title="Change Theme Palette ( )">
      <span class="floating-dot" id="floating-theme-dot"></span>
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.92 0 1.7-.71 1.7-1.63 0-.44-.18-.85-.47-1.16-.3-.32-.47-.74-.47-1.21 0-.92.74-1.66 1.66-1.66h2.25c3.04 0 5.5-2.46 5.5-5.5 0-5.5-4.5-9.66-10.17-8.84Z"/></svg>
    </button>

    <div class="floating-theme-popover" id="floating-theme-popover">
      <div class="theme-picker-header">  (Theme Colors)</div>
      <div class="theme-options-grid">
        <button class="theme-opt-btn active" data-theme-preset="violet" onclick="applyThemePreset('violet')">
          <span class="color-preview" style="background: linear-gradient(135deg, #7c3aed, #06b6d4);"></span>
          <span>Cyber Violet</span>
        </button>
        <button class="theme-opt-btn" data-theme-preset="emerald" onclick="applyThemePreset('emerald')">
          <span class="color-preview" style="background: linear-gradient(135deg, #10b981, #06b6d4);"></span>
          <span>Emerald Cyber</span>
        </button>
        <button class="theme-opt-btn" data-theme-preset="crimson" onclick="applyThemePreset('crimson')">
          <span class="color-preview" style="background: linear-gradient(135deg, #e11d48, #f59e0b);"></span>
          <span>Crimson Gold</span>
        </button>
        <button class="theme-opt-btn" data-theme-preset="midnight" onclick="applyThemePreset('midnight')">
          <span class="color-preview" style="background: linear-gradient(135deg, #2563eb, #38bdf8);"></span>
          <span>Midnight Blue</span>
        </button>
        <button class="theme-opt-btn" data-theme-preset="amber" onclick="applyThemePreset('amber')">
          <span class="color-preview" style="background: linear-gradient(135deg, #d97706, #ef4444);"></span>
          <span>Neon Amber</span>
        </button>
        <button class="theme-opt-btn" data-theme-preset="light" onclick="applyThemePreset('light')">
          <span class="color-preview" style="background: linear-gradient(135deg, #ffffff, #64748b); border: 1px solid #cbd5e1;"></span>
          <span>Light Mode</span>
        </button>
      </div>
    </div>
  </div>

  <!-- Three.js & GSAP CDNs -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  
  <!-- Application JS -->
  <script src="{{ asset('app.js') }}"></script>
</body>
</html>
