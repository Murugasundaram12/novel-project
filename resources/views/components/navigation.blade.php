@php
    $navService = app(\App\Services\NavigationService::class);
    $currentLang = (session('locale') === 'en' || app()->getLocale() === 'en') ? 2 : 1;
    $isTamil = $currentLang === 1;
    $menuTree = $navService->getMenuTree($currentLang, true);
    $settings = \App\Models\GeneralSetting::getSettings();
    $menuLimit = max(1, (int) ($settings->menu_limit ?? 8));

    // Category & Subcategory nodes from NavigationService (preserves Tamil fallback & parent-child tree)
    $genreCategories = $menuTree->where('item_type', 'category')->values();
    $currentPath = trim(request()->path(), '/');
    $activeCategoryRouteSlug = request()->routeIs('frontend.category*', 'frontend.subcategory*')
        ? (string) (request()->route('parent_slug') ?? request()->route('category_slug') ?? '')
        : '';
    $activeGenreCategory = $genreCategories->first(function ($cat) use ($currentPath, $activeCategoryRouteSlug) {
        if ($activeCategoryRouteSlug !== '' && ($cat->item_slug ?? '') === $activeCategoryRouteSlug) {
            return true;
        }
        $catPath = trim((string) (parse_url($cat->item_url, PHP_URL_PATH) ?? ''), '/');
        if ($catPath !== '' && $catPath === $currentPath) {
            return true;
        }
        return ($cat->children ?? collect())->contains(function ($sub) use ($currentPath) {
            $subPath = trim((string) (parse_url($sub->item_url, PHP_URL_PATH) ?? ''), '/');
            return $subPath !== '' && $subPath === $currentPath;
        });
    }) ?? $genreCategories->first();
    $activeGenreCategoryId = $activeGenreCategory?->item_id;

    // Resolve localized About page slug cleanly without duplicating static pages
    $aboutPage = \App\Models\Page::visible()
        ->staticPages()
        ->whereIn('slug', $isTamil ? ['about-us', 'about-us-en'] : ['about-us-en', 'about-us'])
        ->orderByRaw('CASE WHEN lang_id = ? THEN 0 ELSE 1 END', [$currentLang])
        ->first();
    $aboutUrl = $aboutPage ? route('frontend.page.show', $aboutPage->slug) : route('frontend.page.show', 'about-us');

    // Canonical paths already covered by the 8 structured navigation items
    $fixedPaths = [
        '',
        'story-rankings',
        'writer-rankings',
        'writes-rankings',
        'writers',
        'competitions',
        'competition-entry-request',
        'competition-winners',
        'competition-reviews',
        'discussions',
        'all-competition-stories',
        'regular-stories',
        'contact',
        'page/about-us',
        'page/about-us-en',
        'page/contact-us',
        'page/contact-us-en',
    ];

    // Preserve additional custom links from /admin/navigation inside "More (...)" without duplicates
    $customMoreItems = $menuTree->filter(function ($item) use ($fixedPaths) {
        if ($item->item_type === 'category') {
            return false;
        }
        $path = trim((string) (parse_url($item->item_url, PHP_URL_PATH) ?? ''), '/');
        return !in_array($path, $fixedPaths, true);
    })->values();

    $labels = $isTamil ? [
        'home' => 'முகப்பு',
        'rankings' => 'தரவரிசைகள்',
        'story_rankings' => 'கதை தரவரிசைகள்',
        'writer_rankings' => 'எழுத்தாளர் தரவரிசைகள்',
        'writers' => 'எழுத்தாளர்கள்',
        'competitions' => 'போட்டிகள்',
        'entry_request' => 'போட்டி நுழைவு கோரிக்கை',
        'all_winners' => 'வெற்றியாளர்கள்',
        'comp_reviews' => 'போட்டி மதிப்புரைகள்',
        'discussions' => 'கலந்துரையாடல்கள்',
        'stories' => 'கதைகள்',
        'comp_stories' => 'போட்டிக் கதைகள்',
        'regular_stories' => 'வழக்கமான கதைகள்',
        'genre' => 'வகைகள்',
        'category' => 'பிரிவுகள்',
        'subcategory' => 'உட்பிரிவுகள்',
        'no_subcategories' => 'உட்பிரிவுகள் எதுவும் இல்லை',
        'about' => 'எங்களைப் பற்றி',
        'contact_us' => 'தொடர்புக்கு',
    ] : [
        'home' => 'Home',
        'rankings' => 'Rankings',
        'story_rankings' => 'Story Rankings',
        'writer_rankings' => 'Writer Rankings',
        'writers' => 'Writers',
        'competitions' => 'Competitions',
        'entry_request' => 'Entry Request',
        'all_winners' => 'All Winners',
        'comp_reviews' => 'Competition Reviews',
        'discussions' => 'Discussions',
        'stories' => 'Stories',
        'comp_stories' => 'Competition Stories',
        'regular_stories' => 'Regular Stories',
        'genre' => 'Genre',
        'category' => 'Category',
        'subcategory' => 'Subcategory',
        'no_subcategories' => 'No subcategories available',
        'about' => 'About',
        'contact_us' => 'Contact Us',
    ];

    $rankingsActive = request()->routeIs('rankings.*');
    $writersActive = request()->routeIs('writers.*');
    $competitionsActive = request()->routeIs('competitions.index', 'competitions.show', 'competitions.entry_request', 'competitions.winners', 'competitions.reviews', 'discussions.*');
    $storiesActive = request()->routeIs('competitions.stories', 'stories.regular');
    $genreActive = request()->routeIs('frontend.category*', 'frontend.subcategory*');
    $aboutActive = request()->is('page/about-us*');
    $contactActive = request()->routeIs('contact.*') || request()->is('page/contact-us*');
@endphp

<ul class="nav-menu-list dynamic-navigation-bar" id="dynamic-nav-bar" data-menu-limit="{{ $menuLimit }}">
    <!-- 1. Home -->
    <li class="nav-item nav-home-item {{ request()->is('/') ? 'active' : '' }}">
        <a href="{{ route('home') }}" class="nav-link" title="{{ $labels['home'] }}">
            <i data-lucide="home" style="width: 15px; height: 15px;"></i>
            <span>{{ $labels['home'] }}</span>
        </a>
    </li>

    <!-- 2. Rankings -->
    <li class="nav-item has-dropdown {{ $rankingsActive ? 'active' : '' }}">
        <a href="{{ route('rankings.stories') }}" class="nav-link">
            <span>{{ $labels['rankings'] }}</span>
            <i data-lucide="chevron-down" style="width: 14px; height: 14px; opacity: 0.7; margin-left: 4px;"></i>
        </a>
        <div class="nav-dropdown">
            <div class="nav-dropdown-scroll">
                <a href="{{ route('rankings.stories') }}" class="dropdown-link {{ request()->routeIs('rankings.stories') ? 'active' : '' }}">
                    <span>{{ $labels['story_rankings'] }}</span>
                </a>
                <a href="{{ route('rankings.writers') }}" class="dropdown-link {{ request()->routeIs('rankings.writers*') ? 'active' : '' }}">
                    <span>{{ $labels['writer_rankings'] }}</span>
                </a>
            </div>
        </div>
    </li>

    <!-- 3. Writers -->
    <li class="nav-item {{ $writersActive ? 'active' : '' }}">
        <a href="{{ route('writers.index') }}" class="nav-link">
            <span>{{ $labels['writers'] }}</span>
        </a>
    </li>

    <!-- 4. Competitions -->
    <li class="nav-item has-dropdown {{ $competitionsActive ? 'active' : '' }}">
        <a href="{{ route('competitions.index') }}" class="nav-link">
            <span>{{ $labels['competitions'] }}</span>
            <i data-lucide="chevron-down" style="width: 14px; height: 14px; opacity: 0.7; margin-left: 4px;"></i>
        </a>
        <div class="nav-dropdown">
            <div class="nav-dropdown-scroll">
                <a href="{{ route('competitions.index') }}" class="dropdown-link {{ request()->routeIs('competitions.index', 'competitions.show') ? 'active' : '' }}">
                    <span>{{ $labels['competitions'] }}</span>
                </a>
                <a href="{{ route('competitions.entry_request') }}" class="dropdown-link {{ request()->routeIs('competitions.entry_request') ? 'active' : '' }}">
                    <span>{{ $labels['entry_request'] }}</span>
                </a>
                <a href="{{ route('competitions.winners') }}" class="dropdown-link {{ request()->routeIs('competitions.winners') ? 'active' : '' }}">
                    <span>{{ $labels['all_winners'] }}</span>
                </a>
                <a href="{{ route('competitions.reviews') }}" class="dropdown-link {{ request()->routeIs('competitions.reviews') ? 'active' : '' }}">
                    <span>{{ $labels['comp_reviews'] }}</span>
                </a>
                <a href="{{ route('discussions.index') }}" class="dropdown-link {{ request()->routeIs('discussions.*') ? 'active' : '' }}">
                    <span>{{ $labels['discussions'] }}</span>
                </a>
            </div>
        </div>
    </li>

    <!-- 5. Stories -->
    <li class="nav-item has-dropdown {{ $storiesActive ? 'active' : '' }}">
        <a href="{{ route('competitions.stories') }}" class="nav-link">
            <span>{{ $labels['stories'] }}</span>
            <i data-lucide="chevron-down" style="width: 14px; height: 14px; opacity: 0.7; margin-left: 4px;"></i>
        </a>
        <div class="nav-dropdown">
            <div class="nav-dropdown-scroll">
                <a href="{{ route('competitions.stories') }}" class="dropdown-link {{ request()->routeIs('competitions.stories') ? 'active' : '' }}">
                    <span>{{ $labels['comp_stories'] }}</span>
                </a>
                <a href="{{ route('stories.regular') }}" class="dropdown-link {{ request()->routeIs('stories.regular') ? 'active' : '' }}">
                    <span>{{ $labels['regular_stories'] }}</span>
                </a>
            </div>
        </div>
    </li>

    <!-- 6. Genre (Dependent Category -> Subcategory Mega Menu) -->
    <li class="nav-item has-dropdown has-mega-menu {{ $genreActive ? 'active' : '' }}">
        <a href="{{ $genreCategories->first()?->item_url ?? route('home') }}" class="nav-link">
            <span>{{ $labels['genre'] }}</span>
            <i data-lucide="chevron-down" style="width: 14px; height: 14px; opacity: 0.7; margin-left: 4px;"></i>
        </a>
        <div class="nav-dropdown nav-mega-menu {{ $genreCategories->isNotEmpty() ? 'nav-mega-menu--multi' : 'nav-mega-menu--single' }}">
            <div class="mega-menu-layout">
                <div>
                    <div class="mega-menu-single-header" style="margin-bottom: 0.45rem;">
                        <span>{{ $labels['category'] }}</span>
                    </div>
                    <div class="mega-menu-sidebar" role="tablist" aria-label="{{ $labels['category'] }}">
                        @forelse ($genreCategories as $catItem)
                            @php
                                $isSelectedCat = (int) $catItem->item_id === (int) $activeGenreCategoryId;
                            @endphp
                            <a href="{{ $catItem->item_url }}"
                               class="mega-sidebar-link {{ $isSelectedCat ? 'active' : '' }}"
                               data-mega-target="cat-{{ $catItem->item_id }}"
                               role="tab"
                               aria-selected="{{ $isSelectedCat ? 'true' : 'false' }}"
                               aria-controls="genre-panel-{{ $catItem->item_id }}">
                                <span>{{ $catItem->item_name }}</span>
                            </a>
                        @empty
                            <span class="dropdown-link" style="opacity: 0.6;">—</span>
                        @endforelse
                    </div>
                </div>

                <div class="mega-menu-content">
                    <div class="mega-menu-single-header" style="margin-bottom: 0.45rem;">
                        <span>{{ $labels['subcategory'] }}</span>
                    </div>
                    @forelse ($genreCategories as $catItem)
                        @php
                            $isSelectedCat = (int) $catItem->item_id === (int) $activeGenreCategoryId;
                            $catChildren = $catItem->children ?? collect();
                        @endphp
                        <div id="genre-panel-{{ $catItem->item_id }}"
                             class="mega-posts-panel {{ $isSelectedCat ? 'active' : '' }}"
                             data-mega-panel="cat-{{ $catItem->item_id }}"
                             role="tabpanel">
                            @if ($catChildren->isNotEmpty())
                                <div class="nav-dropdown-scroll" style="max-height: 280px;">
                                    @foreach ($catChildren as $subItem)
                                        <a href="{{ $subItem->item_url }}" class="dropdown-link {{ request()->fullUrlIs($subItem->item_url) ? 'active' : '' }}">
                                            <span>{{ $subItem->item_name }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <div class="mega-posts-empty">
                                    {{ $labels['no_subcategories'] }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="mega-posts-empty">
                            {{ $labels['no_subcategories'] }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </li>

    <!-- 7. About -->
    <li class="nav-item {{ $aboutActive ? 'active' : '' }}">
        <a href="{{ $aboutUrl }}" class="nav-link">
            <span>{{ $labels['about'] }}</span>
        </a>
    </li>

    <!-- 8. Contact Us -->
    <li class="nav-item {{ $contactActive ? 'active' : '' }}">
        <a href="{{ route('contact.show') }}" class="nav-link">
            <span>{{ $labels['contact_us'] }}</span>
        </a>
    </li>

    <!-- Dynamic "..." (More) Dropdown for Custom Admin Navigation Links -->
    @include('components.navigation.more-dropdown', [
        'items' => $customMoreItems,
        'currentLang' => $currentLang,
        'hasServerOverflow' => $customMoreItems->isNotEmpty(),
    ])
</ul>
