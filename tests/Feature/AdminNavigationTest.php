<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\GeneralSetting;
use App\Models\Page;
use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNavigationTest extends TestCase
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
            'username' => 'nav_admin',
            'name' => 'Nav Admin',
            'email' => 'navadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $author = User::create([
            'username' => 'nav_author',
            'name' => 'Nav Author',
            'email' => 'navauthor@example.com',
            'password' => bcrypt('password'),
            'role' => 'author',
            'status' => 1,
        ]);

        $reader = User::create([
            'username' => 'nav_reader',
            'name' => 'Nav Reader',
            'email' => 'navreader@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 1,
        ]);

        return [$admin, $author, $reader];
    }

    public function test_navigation_endpoints_enforce_general_settings_permission(): void
    {
        [$admin, $author, $reader] = $this->seedUsers();
        $link = Page::create([
            'lang_id' => 1,
            'title' => 'Sample Link',
            'slug' => 'sample-link',
            'link' => '/writers',
            'page_order' => 1,
            'parent_id' => 0,
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'link',
        ]);

        // Admin can access
        $this->actingAs($admin)->get(route('admin.navigation'))->assertOk();
        $this->actingAs($admin)->get(route('navigation'))->assertOk();

        // Reader without admin_panel_access receives 403
        $this->actingAs($reader)->get(route('admin.navigation'))->assertForbidden();

        // Author (has admin_panel_access=1, general_settings=0) receives 403 on every endpoint
        $this->actingAs($author)->get(route('admin.navigation'))->assertForbidden();
        $this->actingAs($author)->get(route('navigation'))->assertForbidden();
        $this->actingAs($author)->post(route('admin.navigation.store'), [
            'lang_id' => 1,
            'title' => 'Blocked',
            'visibility' => 1,
        ])->assertForbidden();
        $this->actingAs($author)->get(route('admin.navigation.edit', ['link', $link->id]))->assertForbidden();
        $this->actingAs($author)->put(route('admin.navigation.update', ['link', $link->id]), [
            'title' => 'Blocked',
            'visibility' => 1,
        ])->assertForbidden();
        $this->actingAs($author)->delete(route('admin.navigation.destroy', ['link', $link->id]))->assertForbidden();
        $this->actingAs($author)->postJson(route('admin.navigation.sort'), [
            'items' => [['id' => $link->id, 'type' => 'link']],
        ])->assertForbidden();
        $this->actingAs($author)->postJson(route('admin.navigation.home-toggle'), ['show_home_link' => 0])->assertForbidden();
        $this->actingAs($author)->postJson(route('admin.navigation.menu-limit'), ['menu_limit' => 5])->assertForbidden();
        $this->actingAs($author)->postJson(route('admin.navigation.visibility'), [
            'type' => 'link',
            'id' => $link->id,
            'visibility' => 0,
        ])->assertForbidden();
    }

    public function test_admin_can_crud_custom_link_and_invalid_language_is_rejected(): void
    {
        [$admin] = $this->seedUsers();

        // Invalid language rejected
        $this->actingAs($admin)
            ->postJson(route('admin.navigation.store'), [
                'lang_id' => 99,
                'title' => 'Bad Lang Link',
                'link' => '/bad',
                'visibility' => 1,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['lang_id']);

        // Create valid custom link
        $createResp = $this->actingAs($admin)
            ->postJson(route('admin.navigation.store'), [
                'lang_id' => 1,
                'title' => 'Competitions Link',
                'link' => '/competitions',
                'page_order' => 2,
                'parent_id' => 0,
                'visibility' => 1,
            ]);
        $createResp->assertOk()->assertJsonPath('success', true);

        $link = Page::where('title', 'Competitions Link')->first();
        $this->assertNotNull($link);

        // Update link
        $this->actingAs($admin)
            ->putJson(route('admin.navigation.update', ['link', $link->id]), [
                'title' => 'Updated Competitions',
                'link' => '/competitions',
                'parent_id' => 0,
                'page_order' => 3,
                'visibility' => 1,
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertSame('Updated Competitions', $link->fresh()->title);

        // Delete link
        $this->actingAs($admin)
            ->deleteJson(route('admin.navigation.destroy', ['link', $link->id]))
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertNull(Page::find($link->id));
    }

    public function test_hierarchy_validation_prevents_self_circular_cross_lang_and_invalid_parents(): void
    {
        [$admin] = $this->seedUsers();

        $parentTa = Page::create([
            'lang_id' => 1,
            'title' => 'Parent Tamil',
            'slug' => 'parent-tamil',
            'link' => '/p-ta',
            'page_order' => 1,
            'parent_id' => 0,
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'link',
        ]);

        $childTa = Page::create([
            'lang_id' => 1,
            'title' => 'Child Tamil',
            'slug' => 'child-tamil',
            'link' => '/c-ta',
            'page_order' => 2,
            'parent_id' => 0,
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'link',
        ]);

        $englishLink = Page::create([
            'lang_id' => 2,
            'title' => 'English Link',
            'slug' => 'english-link',
            'link' => '/en',
            'page_order' => 1,
            'parent_id' => 0,
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'link',
        ]);

        $category = Category::create([
            'lang_id' => 1,
            'name' => 'Cat 1',
            'name_slug' => 'cat-1',
            'parent_id' => 0,
            'show_on_menu' => 1,
        ]);

        // Valid parent assignment succeeds
        $this->actingAs($admin)
            ->putJson(route('admin.navigation.update', ['link', $childTa->id]), [
                'title' => 'Child Tamil',
                'link' => '/c-ta',
                'parent_id' => $parentTa->id,
                'visibility' => 1,
            ])
            ->assertOk();

        // Self-parent rejected
        $this->actingAs($admin)
            ->putJson(route('admin.navigation.update', ['link', $parentTa->id]), [
                'title' => 'Parent Tamil',
                'parent_id' => $parentTa->id,
                'visibility' => 1,
            ])
            ->assertStatus(422);

        // Circular parent rejected (parentTa cannot become child of its own child childTa)
        $this->actingAs($admin)
            ->putJson(route('admin.navigation.update', ['link', $parentTa->id]), [
                'title' => 'Parent Tamil',
                'parent_id' => $childTa->id,
                'visibility' => 1,
            ])
            ->assertStatus(422);

        // Non-existent parent rejected
        $this->actingAs($admin)
            ->putJson(route('admin.navigation.update', ['link', $childTa->id]), [
                'title' => 'Child Tamil',
                'parent_id' => 99999,
                'visibility' => 1,
            ])
            ->assertStatus(422);

        // Cross-language parent rejected
        $this->actingAs($admin)
            ->putJson(route('admin.navigation.update', ['link', $childTa->id]), [
                'title' => 'Child Tamil',
                'parent_id' => $englishLink->id,
                'visibility' => 1,
            ])
            ->assertStatus(422);

        // Incompatible parent_type rejected
        $this->actingAs($admin)
            ->putJson(route('admin.navigation.update', ['link', $childTa->id]), [
                'title' => 'Child Tamil',
                'parent_id' => $category->id,
                'parent_type' => 'category',
                'visibility' => 1,
            ])
            ->assertStatus(422);
    }

    public function test_sort_validation_and_navigation_settings_work(): void
    {
        [$admin] = $this->seedUsers();

        $link1 = Page::create([
            'lang_id' => 1,
            'title' => 'Link 1',
            'slug' => 'link-1',
            'link' => '/1',
            'page_order' => 1,
            'parent_id' => 0,
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'link',
        ]);
        $link2 = Page::create([
            'lang_id' => 1,
            'title' => 'Link 2',
            'slug' => 'link-2',
            'link' => '/2',
            'page_order' => 2,
            'parent_id' => 0,
            'visibility' => 1,
            'location' => 'main',
            'page_type' => 'link',
        ]);

        // Valid sort updates order
        $this->actingAs($admin)
            ->postJson(route('admin.navigation.sort'), [
                'items' => [
                    ['id' => $link2->id, 'type' => 'link', 'children' => []],
                    ['id' => $link1->id, 'type' => 'link', 'children' => []],
                ],
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertEquals(1, $link2->fresh()->page_order);
        $this->assertEquals(2, $link1->fresh()->page_order);

        // Invalid ID rejected
        $this->actingAs($admin)
            ->postJson(route('admin.navigation.sort'), [
                'items' => [['id' => 99999, 'type' => 'link']],
            ])
            ->assertStatus(422);

        // Duplicate ID rejected
        $this->actingAs($admin)
            ->postJson(route('admin.navigation.sort'), [
                'items' => [
                    ['id' => $link1->id, 'type' => 'link'],
                    ['id' => $link1->id, 'type' => 'link'],
                ],
            ])
            ->assertStatus(422);

        // Malformed payload rejected
        $this->actingAs($admin)
            ->postJson(route('admin.navigation.sort'), [
                'items' => [['id' => 'bad', 'type' => 'unknown']],
            ])
            ->assertStatus(422);

        // Home link toggle, menu limit, visibility toggle
        $this->actingAs($admin)
            ->postJson(route('admin.navigation.home-toggle'), ['show_home_link' => 0])
            ->assertOk()
            ->assertJsonPath('show_home_link', 0);

        $this->actingAs($admin)
            ->postJson(route('admin.navigation.menu-limit'), ['menu_limit' => 5])
            ->assertOk()
            ->assertJsonPath('menu_limit', 5);

        $this->actingAs($admin)
            ->postJson(route('admin.navigation.visibility'), [
                'type' => 'link',
                'id' => $link1->id,
                'visibility' => 0,
            ])
            ->assertOk();

        $this->assertEquals(0, (int) $link1->fresh()->visibility);
        $this->assertEquals(5, (int) GeneralSetting::getSettings()->menu_limit);
    }
}
