<header class="header-nav">
  <div class="nav-content">
    <a href="{{ url('/') }}" class="brand-logo">
      <div class="logo-icon">
        <i data-lucide="feather" style="position: absolute; top: 5px; right: 5px; width: 16px; height: 16px; color: var(--accent-gold);"></i>
        <i data-lucide="book-open" style="width: 22px; height: 22px;"></i>
      </div>
      <div class="brand-text-container">
        <div class="brand-title">TAMIL NOVELS <span class="hub-text">HUB</span></div>
        <div class="brand-tagline">READ • WRITE • EXPRESS • INSPIRE</div>
      </div>
    </a>

    <!-- Dynamic Navigation Component -->
    <x-navigation />

    <div class="search-box">
      <i data-lucide="search" class="search-icon"></i>
      <input type="text" id="main-search-input" class="search-input" placeholder="...">
    </div>

    <div class="nav-actions">
      <button class="action-btn header-theme-btn" id="header-theme-btn" onclick="toggleThemePopover(event)" type="button" title="Change Theme Palette ( )">
        <i data-lucide="palette" style="width: 16px; height: 16px;"></i> <span>Theme</span>
      </button>
      <button class="action-btn header-lang-btn" id="header-lang-btn" onclick="toggleLanguage()" type="button" title="Switch Language /  ">
        <i data-lucide="globe" style="width: 16px; height: 16px;"></i> <span id="header-lang-text">EN</span>
      </button>
      @auth
        <a href="{{ route('dashboard') }}" class="action-btn btn-login" style="text-decoration: none; background: rgba(37, 99, 235, 0.3); border-color: #3b82f6; color: #93c5fd;" title="Admin Panel">
          <i data-lucide="shield" style="width: 16px; height: 16px;"></i> <span>Admin Panel</span>
        </a>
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
      <button class="action-btn mobile-menu-btn" id="mobile-menu-toggle-btn" onclick="toggleMobileDrawer()" title="Toggle Navigation Menu" type="button">
        <i data-lucide="menu" style="width: 20px; height: 20px;"></i>
      </button>
    </div>

    <div class="floating-lang-widget">
      <button class="floating-lang-btn" id="floating-lang-btn" onclick="toggleLanguage()" title="Switch Language /   (Tamil / English)">
        <span id="floating-lang-text">EN</span>
      </button>
    </div>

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
  </div>
</header>

<div class="mobile-drawer-overlay" id="mobile-drawer">
  <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--border-glass); padding-bottom: 1rem;">
    <div class="brand-title">TAMIL NOVELS <span class="hub-text">HUB</span></div>
    <button class="icon-toggle-btn" id="close-mobile-drawer-btn" onclick="closeMobileDrawer()" type="button" aria-label="Close navigation menu"><i data-lucide="x" style="width: 18px; height: 18px;"></i></button>
  </div>

  <div style="display: flex; flex-direction: column; gap: 0.75rem;">
    <a href="{{ url('/') }}" class="nav-link" onclick="closeMobileDrawer()"><i data-lucide="home" style="width: 16px; height: 16px;"></i>  (Home)</a>
    @if(isset($menuCategories) && $menuCategories->isNotEmpty())
      @foreach($menuCategories as $parentCat)
        <a href="{{ route('frontend.category', $parentCat->name_slug) }}" class="nav-link" onclick="closeMobileDrawer()">{{ $parentCat->name }}</a>
        @foreach($parentCat->menuSubcategories as $subCat)
          <a href="{{ route('frontend.subcategory', [$parentCat->name_slug, $subCat->name_slug]) }}" class="dropdown-link" style="margin-left: 1rem;" onclick="closeMobileDrawer()">{{ $subCat->name }}</a>
        @endforeach
      @endforeach
    @endif
  </div>

  <div style="display: flex; gap: 0.75rem; margin-top: auto;">
    @auth
      <a href="{{ route('dashboard') }}" class="action-btn btn-login" style="flex: 1; text-align: center; text-decoration: none; justify-content: center;"><i data-lucide="shield" style="width: 16px; height: 16px;"></i> Admin Panel</a>
      <a href="{{ route('logout') }}" class="action-btn btn-register" style="flex: 1; text-align: center; text-decoration: none; justify-content: center;"><i data-lucide="log-out" style="width: 16px; height: 16px;"></i> Logout</a>
    @else
      <a href="{{ route('login') }}" class="action-btn btn-login" style="flex: 1; text-align: center; text-decoration: none; justify-content: center;"><i data-lucide="log-in" style="width: 16px; height: 16px;"></i> Login</a>
      <a href="{{ route('login') }}" class="action-btn btn-register" style="flex: 1; text-align: center; text-decoration: none; justify-content: center;"><i data-lucide="user-plus" style="width: 16px; height: 16px;"></i> Register</a>
    @endauth
  </div>
</div>

<script>
  // Seamless Nav Dropdown Hover & Click Retention
  (function () {
    function initNavDropdowns() {
      const navItems = document.querySelectorAll('.nav-menu-list .nav-item');
      navItems.forEach(item => {
        const dropdown = item.querySelector('.nav-dropdown');
        if (!dropdown) return;

        let hideTimer = null;

        const show = () => {
          if (hideTimer) {
            clearTimeout(hideTimer);
            hideTimer = null;
          }
          item.classList.add('open');
        };

        const hide = () => {
          hideTimer = setTimeout(() => {
            item.classList.remove('open');
          }, 240); // 240ms grace period ensures mouse transit never hides dropdown
        };

        item.addEventListener('mouseenter', show);
        item.addEventListener('mouseleave', hide);
        dropdown.addEventListener('mouseenter', show);
        dropdown.addEventListener('mouseleave', hide);
      });
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initNavDropdowns);
    } else {
      initNavDropdowns();
    }
  })();
</script>
