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

    <div class="nav-actions">
      <!-- Right-Side Search Icon + Toggleable Dropdown Search Form -->
      <div class="nav-search-wrap" id="nav-search-wrap">
        <button type="button"
                class="action-btn nav-search-toggle-btn"
                id="nav-search-toggle-btn"
                onclick="toggleNavSearch(event)"
                aria-label="Toggle search"
                aria-expanded="false"
                title="Search">
          <i data-lucide="search" style="width: 16px; height: 16px;"></i>
        </button>

        <div class="nav-search-dropdown" id="nav-search-dropdown" role="search">
          <form action="{{ route('frontend.search') }}" method="GET" class="nav-search-form">
            <input type="text"
                   name="q"
                   id="main-search-input"
                   value="{{ request('q') }}"
                   class="nav-search-field"
                   placeholder="Search novels, stories..."
                   aria-label="Search novels"
                   required>
            <button type="submit" class="action-btn btn-primary nav-search-submit-btn" aria-label="Submit search">
              <i data-lucide="search" style="width: 15px; height: 15px;"></i>
            </button>
          </form>
        </div>
      </div>

      @auth
        @php
          $navAuthUser = auth()->user();
          $hasUploadedAvatar = !empty($navAuthUser->avatar) && file_exists(public_path($navAuthUser->avatar));
          $publicProfileRoute = route('frontend.author.profile', $navAuthUser->slug ?: ($navAuthUser->username ?: $navAuthUser->id));
        @endphp
        <div class="nav-profile-wrap" id="nav-profile-wrap">
          <a href="{{ $publicProfileRoute }}"
             class="action-btn nav-profile-toggle-btn"
             id="nav-profile-toggle-btn"
             aria-label="My Profile"
             title="{{ $navAuthUser->name ?: $navAuthUser->username }} - My Profile"
             style="text-decoration: none;">
            @if ($hasUploadedAvatar)
              <img src="{{ asset($navAuthUser->avatar) }}" alt="{{ $navAuthUser->name ?: $navAuthUser->username }}" class="nav-profile-avatar-img">
            @else
              <i data-lucide="user-circle" class="nav-profile-default-icon" style="width: 20px; height: 20px;"></i>
            @endif
          </a>
        </div>
      @endauth

      @php
        $headerActiveLocale = app()->getLocale() === 'ta' ? 'ta' : 'en';
        $headerLangBtnLabel = $headerActiveLocale === 'ta' ? 'தமிழ்' : 'EN';
      @endphp
      <button class="action-btn header-lang-btn" id="header-lang-btn" onclick="toggleLanguage()" type="button" title="{{ $headerActiveLocale === 'ta' ? 'Switch to English' : 'Switch to தமிழ்' }}">
        <i data-lucide="globe" style="width: 16px; height: 16px;"></i> <span id="header-lang-text">{{ $headerLangBtnLabel }}</span>
      </button>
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
        <a href="{{ route('signup') }}" class="action-btn btn-register" style="text-decoration: none;" title="Register">
          <i data-lucide="user-plus" style="width: 16px; height: 16px;"></i> <span>Register</span>
        </a>
      @endauth
    </div>
  </div>
</header>

<div class="floating-lang-widget">
  <button class="floating-lang-btn" id="floating-lang-btn" onclick="toggleLanguage()" title="{{ $headerActiveLocale === 'ta' ? 'Switch to English' : 'Switch to தமிழ்' }}">
    <span id="floating-lang-text">{{ $headerLangBtnLabel }}</span>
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

<script>
  window.APP_LOCALE = @json(app()->getLocale() === 'ta' ? 'ta' : 'en');
  window.LOCALE_SWITCH_URLS = {
    ta: @json(route('locale.switch', 'ta')),
    en: @json(route('locale.switch', 'en'))
  };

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

        // Multi-category megamenu sidebar hover, focus, and click filtering
        const sidebarLinks = item.querySelectorAll('.mega-sidebar-link[data-mega-target]');
        const panels = item.querySelectorAll('.mega-posts-panel[data-mega-panel]');
        if (sidebarLinks.length && panels.length) {
          const activateTarget = (link) => {
            const target = link.getAttribute('data-mega-target');
            sidebarLinks.forEach(l => {
              const isMatch = l === link;
              l.classList.toggle('active', isMatch);
              if (l.hasAttribute('aria-selected')) {
                l.setAttribute('aria-selected', isMatch ? 'true' : 'false');
              }
            });
            panels.forEach(p => p.classList.toggle('active', p.getAttribute('data-mega-panel') === target));
          };

          sidebarLinks.forEach(link => {
            link.addEventListener('mouseenter', () => activateTarget(link));
            link.addEventListener('focus', () => activateTarget(link));
            link.addEventListener('click', () => activateTarget(link));
          });
        }
      });
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', function () {
        initNavDropdowns();
        recalculateNavbarOverflow();
      });
    } else {
      initNavDropdowns();
      recalculateNavbarOverflow();
    }

    window.addEventListener('load', recalculateNavbarOverflow);
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(recalculateNavbarOverflow);
    }

    let navResizeTimer = null;
    window.addEventListener('resize', function () {
      if (navResizeTimer) clearTimeout(navResizeTimer);
      navResizeTimer = setTimeout(recalculateNavbarOverflow, 60);
    });
  })();

  function recalculateNavbarOverflow() {
    const navBar = document.getElementById('dynamic-nav-bar');
    const moreItem = document.getElementById('nav-more-item');
    const moreScroll = document.getElementById('nav-more-scroll');
    if (!navBar || !moreItem || !moreScroll) return;

    // Skip calculation when desktop navbar is hidden on mobile breakpoints
    if (window.getComputedStyle(navBar).display === 'none') return;

    // 1. Restore any previously JS-moved items in original order
    moreScroll.querySelectorAll('[data-js-overflow-entry="1"]').forEach(el => el.remove());

    const manageableItems = Array.from(navBar.children).filter(
      el => !el.classList.contains('nav-home-item') && el !== moreItem
    );

    manageableItems.forEach(item => {
      item.style.display = '';
      item.removeAttribute('data-js-overflow');
    });

    const hasServerOverflow = moreItem.getAttribute('data-has-server-overflow') === '1';
    moreItem.style.display = hasServerOverflow ? '' : 'none';

    const navContent = navBar.closest('.nav-content');
    if (!navContent) return;

    const brandLogo = navContent.querySelector('.brand-logo');
    const navActions = navContent.querySelector('.nav-actions');
    const contentStyle = window.getComputedStyle(navContent);
    const padX = parseFloat(contentStyle.paddingLeft || '0') + parseFloat(contentStyle.paddingRight || '0');
    const contentGap = parseFloat(contentStyle.columnGap || contentStyle.gap || '16') || 16;
    const brandW = brandLogo ? brandLogo.getBoundingClientRect().width : 0;
    const actionsW = navActions ? navActions.getBoundingClientRect().width : 0;

    // Reserve brand logo, all right-side controls (.nav-actions), both flex gaps, and an 8px safety buffer
    const availableNavWidth = Math.max(
      0,
      Math.floor(navContent.clientWidth - padX - brandW - actionsW - (contentGap * 2) - 8)
    );

    const navBarStyle = window.getComputedStyle(navBar);
    const navBarGap = parseFloat(navBarStyle.columnGap || navBarStyle.gap || '4') || 4;

    const getUsedWidth = () => {
      const visibleChildren = Array.from(navBar.children).filter(
        el => window.getComputedStyle(el).display !== 'none'
      );
      if (visibleChildren.length === 0) return 0;
      const itemsWidth = visibleChildren.reduce(
        (sum, el) => sum + el.getBoundingClientRect().width,
        0
      );
      return itemsWidth + navBarGap * Math.max(0, visibleChildren.length - 1);
    };

    const overflowsControls = () => {
      if (getUsedWidth() > availableNavWidth) return true;
      if (navBar.scrollWidth > navBar.clientWidth + 1) return true;
      if (navActions) {
        const actionsLeft = navActions.getBoundingClientRect().left;
        const visibleChildren = Array.from(navBar.children).filter(
          el => window.getComputedStyle(el).display !== 'none'
        );
        const lastVisible = visibleChildren[visibleChildren.length - 1];
        if (lastVisible && lastVisible.getBoundingClientRect().right > actionsLeft - 8) {
          return true;
        }
      }
      return false;
    };

    const buildOverflowEntry = (li) => {
      const mainLink = li.querySelector(':scope > a.nav-link');
      const title = mainLink ? (mainLink.querySelector('span')?.textContent || mainLink.textContent).trim() : '';
      const href = mainLink ? mainLink.getAttribute('href') : '#';

      const subLinks = [];
      const catLinks = li.querySelectorAll('.mega-sidebar-link[data-mega-target^="cat-"]');
      const overflowSources = catLinks.length
        ? catLinks
        : li.querySelectorAll('.mega-sidebar-link[data-mega-target^="sub-"], .nav-dropdown .dropdown-link');
      overflowSources.forEach(sub => {
        subLinks.push({
          text: (sub.querySelector('span')?.textContent || sub.textContent).trim(),
          href: sub.getAttribute('href') || '#'
        });
      });

      if (subLinks.length > 0) {
        const wrapper = document.createElement('div');
        wrapper.className = 'more-has-submenu';
        wrapper.setAttribute('data-js-overflow-entry', '1');

        const parentA = document.createElement('a');
        parentA.href = href;
        parentA.className = 'dropdown-link more-parent-link';
        const span = document.createElement('span');
        span.textContent = title;
        parentA.appendChild(span);

        const subBox = document.createElement('div');
        subBox.className = 'more-submenu';
        subLinks.forEach(s => {
          const a = document.createElement('a');
          a.href = s.href;
          a.className = 'dropdown-link';
          const sSpan = document.createElement('span');
          sSpan.textContent = s.text;
          a.appendChild(sSpan);
          subBox.appendChild(a);
        });

        wrapper.append(parentA, subBox);
        return wrapper;
      }

      const a = document.createElement('a');
      a.href = href;
      a.className = 'dropdown-link';
      a.setAttribute('data-js-overflow-entry', '1');
      const span = document.createElement('span');
      span.textContent = title;
      a.appendChild(span);
      return a;
    };

    // 2. Move rightmost items into More until remaining items + More fit cleanly without touching .nav-actions
    const jsMovedEntries = [];
    for (let i = manageableItems.length - 1; i >= 0; i--) {
      if (!overflowsControls()) {
        break;
      }
      const item = manageableItems[i];
      item.style.display = 'none';
      item.setAttribute('data-js-overflow', '1');
      moreItem.style.display = '';
      jsMovedEntries.unshift(buildOverflowEntry(item));
    }

    // Insert JS-moved items at the top of More dropdown (before server overflow items)
    const firstServerEl = moreScroll.querySelector('[data-server-overflow="1"]');
    jsMovedEntries.forEach(entry => {
      if (firstServerEl) {
        moreScroll.insertBefore(entry, firstServerEl);
      } else {
        moreScroll.appendChild(entry);
      }
    });
  }

  function toggleNavSearch(event) {
    if (event) event.stopPropagation();
    const wrap = document.getElementById('nav-search-wrap');
    const btn = document.getElementById('nav-search-toggle-btn');
    const input = document.getElementById('main-search-input');
    if (!wrap) return;

    const isOpen = wrap.classList.toggle('open');
    if (btn) btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    if (isOpen && input) {
      setTimeout(() => input.focus(), 40);
    }
  }

  document.addEventListener('click', function (event) {
    const wrap = document.getElementById('nav-search-wrap');
    const btn = document.getElementById('nav-search-toggle-btn');
    if (wrap && wrap.classList.contains('open') && !wrap.contains(event.target)) {
      wrap.classList.remove('open');
      if (btn) btn.setAttribute('aria-expanded', 'false');
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      const wrap = document.getElementById('nav-search-wrap');
      const btn = document.getElementById('nav-search-toggle-btn');
      if (wrap && wrap.classList.contains('open')) {
        wrap.classList.remove('open');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      }
    }
  });
</script>
<script src="{{ asset('js/form-validation.js') }}" defer></script>
