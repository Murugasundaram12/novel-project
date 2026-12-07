@php
    $navService = app(\App\Services\NavigationService::class);
    $currentLang = (session('locale') === 'en' || app()->getLocale() === 'en') ? 2 : 1;
    $menuTree = $navService->getMenuTree($currentLang, true);
    $settings = \App\Models\GeneralSetting::getSettings();
    $showHome = (bool) ($settings->show_home_link ?? true);
    $menuLimit = (int) ($settings->menu_limit ?? 8);

    // Apply menu limit: Visible items vs Overflow items for "More (...)"
    $visibleItems = $menuTree->take($menuLimit);
    $overflowItems = $menuTree->slice($menuLimit);
@endphp

<ul class="nav-menu-list dynamic-navigation-bar">
    <!-- 1. Home Menu Toggle -->
    @if ($showHome)
        <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
            <a href="{{ url('/') }}" class="nav-link" title="Home">
                <i data-lucide="home" style="width: 15px; height: 15px;"></i>
                <span>{{ $currentLang == 2 ? 'Home' : 'முகப்பு' }}</span>
            </a>
        </li>
    @endif

    <!-- 2. Main Visible Navigation Items -->
    @foreach ($visibleItems as $navItem)
        @include('components.navigation.item', ['item' => $navItem])
    @endforeach

    <!-- 3. Dynamic "More (...)" Dropdown for Extra Items -->
    @if ($overflowItems->isNotEmpty())
        @include('components.navigation.more-dropdown', ['items' => $overflowItems, 'currentLang' => $currentLang])
    @endif
</ul>

