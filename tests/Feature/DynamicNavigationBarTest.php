<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\GeneralSetting;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\GeneralSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DynamicNavigationBarTest extends TestCase
{
    use RefreshDatabase;

    protected User $author;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AdminUserSeeder::class);
        $this->seed(GeneralSettingsSeeder::class);

        $this->author = User::where('email', 'admin@gmail.com')->first();
    }

    public function test_navbar_renders_dynamic_items_home_active_state_and_menu_limit_overflow(): void
    {
        $settings = GeneralSetting::getSettings();
        $settings->update(['menu_limit' => 2, 'show_home_link' => 1]);

        $cat1 = Category::create([
            'lang_id' => 2,
            'name' => 'Romance',
            'name_slug' => 'romance',
            'parent_id' => 0,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);

        $page1 = Page::create([
            'lang_id' => 2,
            'title' => 'About Us',
            'slug' => 'about-us',
            'page_order' => 2,
            'parent_id' => 0,
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'page',
        ]);

        $overflowParent = Page::create([
            'lang_id' => 2,
            'title' => 'Community',
            'slug' => 'community',
            'link' => '/community',
            'page_order' => 3,
            'parent_id' => 0,
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'link',
        ]);

        Page::create([
            'lang_id' => 2,
            'title' => 'Contests',
            'slug' => 'contests',
            'link' => '/contests',
            'page_order' => 4,
            'parent_id' => $overflowParent->id,
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'link',
        ]);

        // Homepage: Home item is active
        $homeRes = $this->get(route('home'));
        $homeRes->assertOk()
            ->assertSee('dynamic-navigation-bar', false)
            ->assertSee('Romance')
            ->assertSee('About Us')
            ->assertSee('more-nav-item', false)
            ->assertSee('Community')
            ->assertSee('Contests')
            ->assertSee('more-has-submenu', false);

        // Category route: Romance nav-item gets active state
        $this->get(route('frontend.category', $cat1->name_slug))
            ->assertOk()
            ->assertSee('nav-item has-mega-menu active', false);
    }

    public function test_multi_category_and_single_category_megamenus_and_standard_dropdown(): void
    {
        $multiCat = Category::create([
            'lang_id' => 2,
            'name' => 'Novels',
            'name_slug' => 'novels',
            'parent_id' => 0,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);

        $subCat = Category::create([
            'lang_id' => 2,
            'name' => 'Thriller',
            'name_slug' => 'thriller',
            'parent_id' => $multiCat->id,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);

        $singleCat = Category::create([
            'lang_id' => 2,
            'name' => 'Poetry',
            'name_slug' => 'poetry',
            'parent_id' => 0,
            'category_order' => 2,
            'show_on_menu' => 1,
        ]);

        Post::create([
            'title' => 'Thriller Mega Post',
            'title_slug' => 'thriller-mega-post',
            'category_id' => $multiCat->id,
            'subcategory_id' => $subCat->id,
            'user_id' => $this->author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
            'date_published' => now()->subMinute(),
        ]);

        Post::create([
            'title' => 'Poetry Single Post',
            'title_slug' => 'poetry-single-post',
            'category_id' => $singleCat->id,
            'user_id' => $this->author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
            'date_published' => now()->subMinute(),
        ]);

        // Non-category parent with child uses standard dropdown
        $parentPage = Page::create([
            'lang_id' => 2,
            'title' => 'Help',
            'slug' => 'help',
            'page_order' => 3,
            'parent_id' => 0,
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'page',
        ]);

        Page::create([
            'lang_id' => 2,
            'title' => 'FAQ',
            'slug' => 'faq',
            'page_order' => 1,
            'parent_id' => $parentPage->id,
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'page',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('nav-mega-menu--multi', false)
            ->assertSee('data-mega-target="all"', false)
            ->assertSee('data-mega-target="sub-' . $subCat->id . '"', false)
            ->assertSee('Thriller Mega Post')
            ->assertSee('nav-mega-menu--single', false)
            ->assertSee('Poetry Single Post')
            ->assertSee('nav-item has-dropdown', false)
            ->assertSee('FAQ');
    }

    public function test_right_side_search_toggle_and_search_page_results(): void
    {
        $cat = Category::create([
            'lang_id' => 1,
            'name' => 'Drama',
            'name_slug' => 'drama',
            'parent_id' => 0,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);

        Post::create([
            'title' => 'Crimson Moon Story',
            'title_slug' => 'crimson-moon-story',
            'summary' => 'A romantic tale.',
            'category_id' => $cat->id,
            'user_id' => $this->author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
            'date_published' => now()->subMinute(),
        ]);

        Post::create([
            'title' => 'Hidden Crimson Draft',
            'title_slug' => 'hidden-crimson-draft',
            'category_id' => $cat->id,
            'user_id' => $this->author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 0,
            'visibility' => 1,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="nav-search-toggle-btn"', false)
            ->assertSee('id="nav-search-dropdown"', false)
            ->assertSee(route('frontend.search'), false);

        $this->get(route('frontend.search', ['q' => 'Crimson']))
            ->assertOk()
            ->assertSee('Crimson Moon Story')
            ->assertDontSee('Hidden Crimson Draft');
    }

    public function test_english_locale_falls_back_to_tamil_categories_without_mixing_page_and_category_ids(): void
    {
        // Create Tamil categories (lang_id = 1) with an explicit ID collision scenario
        $cat = Category::create([
            'lang_id' => 1,
            'name' => 'Historical Novels',
            'name_slug' => 'historical-novels',
            'parent_id' => 0,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);

        $subCat = Category::create([
            'lang_id' => 1,
            'name' => 'Chola History',
            'name_slug' => 'chola-history',
            'parent_id' => $cat->id,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);

        // Create English pages (lang_id = 2) and force one page's ID to match $cat->id
        $enPage = Page::create([
            'lang_id' => 2,
            'title' => 'About Us',
            'slug' => 'about-us-en',
            'page_order' => 2,
            'parent_id' => 0,
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'page',
        ]);

        if ($enPage->id !== $cat->id) {
            \Illuminate\Support\Facades\DB::table('pages')
                ->where('id', $enPage->id)
                ->update(['id' => $cat->id]);
        }

        Page::create([
            'lang_id' => 2,
            'title' => 'Contact Us',
            'slug' => 'contact-us-en',
            'page_order' => 3,
            'parent_id' => 0,
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'page',
        ]);

        // Verify NavigationService tree directly:
        // - Historical Novels (category) has 1 child (Chola History)
        // - About Us (page with same ID as category) has 0 children
        $navService = app(\App\Services\NavigationService::class);
        $tree = $navService->getMenuTree(2, true);

        $catNode = $tree->firstWhere('item_type', 'category');
        $aboutNode = $tree->firstWhere('item_name', 'About Us');

        $this->assertNotNull($catNode);
        $this->assertCount(1, $catNode->children);
        $this->assertEquals('Chola History', $catNode->children->first()->item_name);

        $this->assertNotNull($aboutNode);
        $this->assertCount(0, $aboutNode->children);

        // Verify English homepage renders Home, Historical Novels, Chola History, About Us, Contact Us, and resize JS
        $this->withSession(['locale' => 'en'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Home')
            ->assertSee('Historical Novels')
            ->assertSee('Chola History')
            ->assertSee('About Us')
            ->assertSee('Contact Us')
            ->assertSee('recalculateNavbarOverflow', false);

        // Verify Tamil (lang_id = 1) navigation tree & non-English locale rendering
        $taTree = $navService->getMenuTree(1, true);
        $this->assertNotNull($taTree->firstWhere('item_name', 'Historical Novels'));
        $this->assertNull($taTree->firstWhere('item_name', 'About Us'));

        $this->get(route('locale.switch', 'ar'));
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('முகப்பு')
            ->assertSee('Historical Novels')
            ->assertDontSee('About Us');
    }

    public function test_navbar_profile_icon_links_directly_to_profile_page_without_dropdown(): void
    {
        // 1. Guest: no profile icon
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('id="nav-profile-toggle-btn"', false)
            ->assertDontSee('id="nav-profile-dropdown"', false)
            ->assertDontSee('id="header-theme-btn"', false)
            ->assertDontSee('id="mobile-menu-toggle-btn"', false);

        // 2. Normal active user: profile icon is a direct link to public profile, no dropdown or Followers & Following item
        $normalUser = User::factory()->create([
            'name' => 'Reader Priya',
            'username' => 'reader_priya',
            'slug' => 'reader-priya',
            'email' => 'priya-private@example.com',
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $publicProfileUrl = route('frontend.author.profile', $normalUser->slug);

        $this->actingAs($normalUser)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('href="' . $publicProfileUrl . '"', false)
            ->assertSee('id="nav-profile-toggle-btn"', false)
            ->assertDontSee('id="nav-profile-dropdown"', false)
            ->assertDontSee('Followers &amp; Following', false)
            ->assertDontSee('priya-private@example.com')
            ->assertDontSee('Admin Panel');

        // Clicking profile icon navigates to public profile
        $this->actingAs($normalUser)
            ->get($publicProfileUrl)
            ->assertOk()
            ->assertSee('Reader Priya');

        // 3. Admin: sees direct profile icon link + Admin Panel separately
        $adminProfileUrl = route('frontend.author.profile', $this->author->slug ?: $this->author->username);
        $this->actingAs($this->author)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('href="' . $adminProfileUrl . '"', false)
            ->assertSee('id="nav-profile-toggle-btn"', false)
            ->assertDontSee('id="nav-profile-dropdown"', false)
            ->assertSee('Admin Panel');
    }

    public function test_theme_and_hamburger_buttons_removed_while_mobile_nav_remains_accessible(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('id="header-theme-btn"', false)
            ->assertDontSee('id="mobile-menu-toggle-btn"', false)
            ->assertDontSee('id="mobile-drawer"', false)
            ->assertSee('id="dynamic-nav-bar"', false)
            ->assertSee('id="nav-search-toggle-btn"', false)
            ->assertSee('id="header-lang-btn"', false)
            ->assertSee('id="floating-theme-btn"', false);

        $stylesCss = file_get_contents(public_path('styles.css'));
        $this->assertNotFalse($stylesCss);
        $this->assertStringContainsString('.dynamic-navigation-bar { display: flex; }', $stylesCss);
    }

    public function test_english_and_tamil_locale_switching_persists_and_syncs_with_frontend(): void
    {
        $cat = Category::create([
            'lang_id' => 1,
            'name' => 'தமிழ் நாவல்கள்',
            'name_slug' => 'tamil-novels',
            'parent_id' => 0,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);

        // 1. Default English active
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('window.APP_LOCALE = "en"', false)
            ->assertSee('<span id="header-lang-text">EN</span>', false)
            ->assertSee('Home')
            ->assertSee('தமிழ் நாவல்கள்');

        // 2. Switch English -> Tamil and verify persistence across refresh & category navigation
        $this->get(route('locale.switch', 'ta'))->assertRedirect();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('window.APP_LOCALE = "ta"', false)
            ->assertSee('<span id="header-lang-text">தமிழ்</span>', false)
            ->assertSee('முகப்பு')
            ->assertSee('தமிழ் நாவல்கள்');

        $this->get(route('frontend.category', $cat->name_slug))
            ->assertOk()
            ->assertSee('window.APP_LOCALE = "ta"', false)
            ->assertSee('<span id="header-lang-text">தமிழ்</span>', false);

        // 3. Switch Tamil -> English and verify persistence
        $this->get(route('locale.switch', 'en'))->assertRedirect();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('window.APP_LOCALE = "en"', false)
            ->assertSee('<span id="header-lang-text">EN</span>', false)
            ->assertSee('Home');

        // 4. Verify app.js binds currentLanguage from window.APP_LOCALE and matching button labels
        $appJs = file_get_contents(public_path('app.js'));
        $this->assertNotFalse($appJs);
        $this->assertStringContainsString('window.APP_LOCALE', $appJs);
        $this->assertStringContainsString('btnText: "தமிழ்"', $appJs);
        $this->assertStringContainsString('btnText: "EN"', $appJs);
    }
}
