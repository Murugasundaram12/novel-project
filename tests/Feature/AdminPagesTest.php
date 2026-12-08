<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\RolePermission;
use App\Models\User;
use App\Services\NavigationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function seedUsers(): array
    {
        RolePermission::updateOrCreate(['role' => 'admin'], [
            'role_name' => 'Admin',
            'admin_panel_access' => 1,
            'general_settings' => 1,
        ]);

        RolePermission::updateOrCreate(['role' => 'author'], [
            'role_name' => 'Author',
            'admin_panel_access' => 1,
            'general_settings' => 0,
        ]);

        RolePermission::updateOrCreate(['role' => 'user'], [
            'role_name' => 'User',
            'admin_panel_access' => 0,
            'general_settings' => 0,
        ]);

        $admin = User::create([
            'username' => 'pages_admin',
            'name' => 'Pages Admin',
            'email' => 'pagesadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $author = User::create([
            'username' => 'pages_author',
            'name' => 'Pages Author',
            'email' => 'pagesauthor@example.com',
            'password' => bcrypt('password'),
            'role' => 'author',
            'status' => 1,
        ]);

        $reader = User::create([
            'username' => 'pages_reader',
            'name' => 'Pages Reader',
            'email' => 'pagesreader@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 1,
        ]);

        return [$admin, $author, $reader];
    }

    public function test_admin_pages_endpoints_enforce_general_settings_permission(): void
    {
        [$admin, $author, $reader] = $this->seedUsers();
        $page = Page::create([
            'lang_id' => 1,
            'title' => 'About Us',
            'slug' => 'about-us',
            'content' => '<p>About</p>',
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'page',
        ]);

        $this->actingAs($admin)->get(route('admin.pages.index'))->assertOk()->assertSee('About Us');

        $this->actingAs($reader)->get(route('admin.pages.index'))->assertForbidden();
        $this->actingAs($author)->get(route('admin.pages.index'))->assertForbidden();
        $this->actingAs($author)->get(route('admin.pages.create'))->assertForbidden();
        $this->actingAs($author)->post(route('admin.pages.store'), ['title' => 'X'])->assertForbidden();
        $this->actingAs($author)->get(route('admin.pages.edit', $page))->assertForbidden();
        $this->actingAs($author)->put(route('admin.pages.update', $page), ['title' => 'X'])->assertForbidden();
        $this->actingAs($author)->delete(route('admin.pages.destroy', $page))->assertForbidden();
    }

    public function test_admin_can_create_edit_and_delete_page_and_content_is_sanitized(): void
    {
        [$admin] = $this->seedUsers();

        $this->actingAs($admin)
            ->post(route('admin.pages.store'), [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'lang_id' => 1,
                'location' => 'footer',
                'visibility' => 1,
                'description' => 'Privacy details',
                'keywords' => 'privacy, policy',
                'content' => '<h2>Policy</h2><p>Safe text</p><script>alert("xss")</script>',
            ])
            ->assertRedirect(route('admin.pages.index'));

        $page = Page::where('slug', 'privacy-policy')->first();
        $this->assertNotNull($page);
        $this->assertSame('page', $page->page_type);
        $this->assertStringContainsString('<h2>Policy</h2>', (string) $page->content);
        $this->assertStringNotContainsString('<script>', (string) $page->content);

        // Frontend renders visible static page
        $this->get(route('frontend.page.show', $page->slug))
            ->assertOk()
            ->assertSee('Privacy Policy')
            ->assertSee('Safe text');

        // Edit page (including duplicate slug handling)
        $other = Page::create([
            'lang_id' => 1,
            'title' => 'Terms',
            'slug' => 'terms',
            'visibility' => 1,
            'location' => 'footer',
            'page_type' => 'page',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.pages.update', $page), [
                'title' => 'Updated Privacy Policy',
                'slug' => 'terms',
                'lang_id' => 1,
                'location' => 'main',
                'visibility' => 0,
                'content' => '<p>Updated</p><img src="x" onerror="alert(1)">',
            ])
            ->assertRedirect(route('admin.pages.index'));

        $page->refresh();
        $this->assertSame('Updated Privacy Policy', $page->title);
        $this->assertNotSame($other->slug, $page->slug);
        $this->assertStringNotContainsString('onerror', (string) $page->content);

        // Hidden page returns 404 on frontend
        $this->get(route('frontend.page.show', $page->slug))->assertNotFound();

        // Delete eligible page
        $this->actingAs($admin)
            ->delete(route('admin.pages.destroy', $page))
            ->assertRedirect(route('admin.pages.index'));

        $this->assertNull(Page::find($page->id));
    }

    public function test_invalid_language_circular_parent_and_parent_with_children_delete_are_blocked(): void
    {
        [$admin] = $this->seedUsers();

        $parent = Page::create([
            'lang_id' => 1,
            'title' => 'Guidelines',
            'slug' => 'guidelines',
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'page',
            'parent_id' => 0,
        ]);

        $child = Page::create([
            'lang_id' => 1,
            'title' => 'Author Rules',
            'slug' => 'author-rules',
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'page',
            'parent_id' => $parent->id,
        ]);

        // Invalid language rejected
        $this->actingAs($admin)
            ->post(route('admin.pages.store'), [
                'title' => 'Bad Lang',
                'lang_id' => 99,
                'location' => 'main',
                'visibility' => 1,
            ])
            ->assertSessionHasErrors(['lang_id']);

        // Self-parent rejected
        $this->actingAs($admin)
            ->put(route('admin.pages.update', $parent), [
                'title' => 'Guidelines',
                'lang_id' => 1,
                'location' => 'main',
                'visibility' => 1,
                'parent_id' => $parent->id,
            ])
            ->assertSessionHasErrors(['parent_id']);

        // Circular parent rejected (parent cannot become child of its own child)
        $this->actingAs($admin)
            ->put(route('admin.pages.update', $parent), [
                'title' => 'Guidelines',
                'lang_id' => 1,
                'location' => 'main',
                'visibility' => 1,
                'parent_id' => $child->id,
            ])
            ->assertSessionHasErrors(['parent_id']);

        // Non-existent parent rejected
        $this->actingAs($admin)
            ->post(route('admin.pages.store'), [
                'title' => 'Orphan',
                'lang_id' => 1,
                'location' => 'main',
                'visibility' => 1,
                'parent_id' => 99999,
            ])
            ->assertSessionHasErrors(['parent_id']);

        // Deleting parent with children is blocked
        $this->actingAs($admin)
            ->delete(route('admin.pages.destroy', $parent))
            ->assertSessionHas('error');

        $this->assertNotNull(Page::find($parent->id));
    }

    public function test_custom_links_cannot_be_managed_via_pages_and_locations_respect_navigation_logic(): void
    {
        [$admin] = $this->seedUsers();

        $navLink = Page::create([
            'lang_id' => 1,
            'title' => 'External Nav Link',
            'slug' => 'external-nav-link',
            'link' => '/writers',
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'link',
        ]);

        $mainPage = Page::create([
            'lang_id' => 1,
            'title' => 'Main Nav Page',
            'slug' => 'main-nav-page',
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'page',
        ]);

        $footerPage = Page::create([
            'lang_id' => 1,
            'title' => 'Footer Policy Page',
            'slug' => 'footer-policy-page',
            'visibility' => 1,
            'location' => 'footer',
            'page_type' => 'page',
        ]);

        // Index only lists static pages, not custom nav links
        $this->actingAs($admin)
            ->get(route('admin.pages.index'))
            ->assertOk()
            ->assertSee('Main Nav Page')
            ->assertSee('Footer Policy Page')
            ->assertDontSee('External Nav Link');

        // Custom nav link cannot be edited/deleted via Admin Pages CRUD or opened on /page/{slug}
        $this->actingAs($admin)->get(route('admin.pages.edit', $navLink))->assertNotFound();
        $this->actingAs($admin)->put(route('admin.pages.update', $navLink), [
            'title' => 'Hacked',
            'lang_id' => 1,
            'location' => 'main',
            'visibility' => 1,
        ])->assertNotFound();
        $this->actingAs($admin)->delete(route('admin.pages.destroy', $navLink))->assertNotFound();
        $this->get(route('frontend.page.show', $navLink->slug))->assertNotFound();

        // Main page appears in NavigationService::getMenuLinks(), footer page does not
        $menuNames = app(NavigationService::class)->getMenuLinks(1, true)->pluck('item_name')->all();
        $this->assertContains('Main Nav Page', $menuNames);
        $this->assertNotContains('Footer Policy Page', $menuNames);
    }

    public function test_homepage_footer_renders_visible_footer_pages_and_excludes_hidden_links_and_duplicates(): void
    {
        $visibleFooter = Page::create([
            'lang_id' => 1,
            'title' => 'Disclaimer Policy',
            'slug' => 'disclaimer-policy',
            'visibility' => 1,
            'location' => 'footer',
            'page_type' => 'page',
        ]);

        Page::create([
            'lang_id' => 1,
            'title' => 'Hidden Footer Page',
            'slug' => 'hidden-footer-page',
            'visibility' => 0,
            'location' => 'footer',
            'page_type' => 'page',
        ]);

        Page::create([
            'lang_id' => 1,
            'title' => 'Footer Custom Link',
            'slug' => 'footer-custom-link',
            'link' => '/writers',
            'visibility' => 1,
            'location' => 'footer',
            'page_type' => 'link',
        ]);

        Page::create([
            'lang_id' => 1,
            'title' => 'Winners',
            'slug' => 'competition-winners',
            'visibility' => 1,
            'location' => 'footer',
            'page_type' => 'page',
        ]);

        $response = $this->get('/');
        $response->assertOk();

        $footerHtml = \Illuminate\Support\Str::after($response->getContent(), '<footer class="app-footer">');
        $this->assertStringContainsString('Disclaimer Policy', $footerHtml);
        $this->assertStringContainsString('/page/' . $visibleFooter->slug, $footerHtml);
        $this->assertStringNotContainsString('Hidden Footer Page', $footerHtml);
        $this->assertStringNotContainsString('Footer Custom Link', $footerHtml);
        $this->assertSame(1, substr_count($footerHtml, '>Winners<'));
    }
}
