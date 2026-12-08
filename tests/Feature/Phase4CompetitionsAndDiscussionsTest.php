<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Competition;
use App\Models\CompetitionEntry;
use App\Models\Post;
use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase4CompetitionsAndDiscussionsTest extends TestCase
{
    use RefreshDatabase;

    protected function seedUsersAndPosts(): array
    {
        RolePermission::updateOrCreate(['role' => 'admin'], [
            'role_name' => 'Admin',
            'admin_panel_access' => 1,
            'manage_all_posts' => 1,
            'add_post' => 1,
        ]);

        RolePermission::updateOrCreate(['role' => 'author'], [
            'role_name' => 'Author',
            'admin_panel_access' => 1,
            'manage_all_posts' => 0,
            'add_post' => 1,
        ]);

        $admin = User::create([
            'username' => 'admin_comp',
            'name' => 'Admin Comp',
            'email' => 'admincomp@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $author = User::create([
            'username' => 'author_comp',
            'name' => 'Author Comp',
            'email' => 'authorcomp@example.com',
            'password' => bcrypt('password'),
            'role' => 'author',
            'status' => 1,
        ]);

        $otherAuthor = User::create([
            'username' => 'other_comp',
            'name' => 'Other Comp',
            'email' => 'othercomp@example.com',
            'password' => bcrypt('password'),
            'role' => 'author',
            'status' => 1,
        ]);

        $category = Category::create([
            'lang_id' => 1,
            'name' => 'Love',
            'name_slug' => 'love',
            'parent_id' => 0,
            'show_on_menu' => 1,
        ]);

        $authorPost = Post::create([
            'lang_id' => 1,
            'title' => 'Competition Entry Story',
            'title_slug' => 'competition-entry-story',
            'category_id' => $category->id,
            'user_id' => $author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'content' => '<p>Story body</p>',
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'date_published' => now(),
        ]);

        $regularPost = Post::create([
            'lang_id' => 1,
            'title' => 'Regular Standalone Story',
            'title_slug' => 'regular-standalone-story',
            'category_id' => $category->id,
            'user_id' => $otherAuthor->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'content' => '<p>Regular body</p>',
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'date_published' => now(),
        ]);

        return [$admin, $author, $otherAuthor, $category, $authorPost, $regularPost];
    }

    public function test_admin_can_create_competition_and_author_cannot_access_admin_competitions(): void
    {
        [$admin, $author, , $category] = $this->seedUsersAndPosts();

        $this->actingAs($author)
            ->get(route('admin.competitions.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('admin.competitions.store'), [
                'title' => 'Anti-Hero Love Stories',
                'badge_text' => 'ANTI HERO - ROMANCE',
                'category_id' => $category->id,
                'prize_pool' => '₹5,000',
                'start_date' => '2026-07-01',
                'end_date' => '2026-12-31',
                'status' => 'live',
                'description' => 'Write an engaging anti-hero romance novel.',
                'rules' => '<p>Minimum 10 episodes.</p><script>alert(1)</script>',
            ])
            ->assertRedirect(route('admin.competitions.index'));

        $comp = Competition::where('title', 'Anti-Hero Love Stories')->first();
        $this->assertNotNull($comp);
        $this->assertStringNotContainsString('<script>', (string) $comp->rules);

        $this->get(route('competitions.index'))
            ->assertOk()
            ->assertSee('Anti-Hero Love Stories');
    }

    public function test_author_entry_request_admin_approval_and_winner_workflow(): void
    {
        [$admin, $author, , $category, $authorPost, $regularPost] = $this->seedUsersAndPosts();

        $competition = Competition::create([
            'title' => 'Mega Novel Contest',
            'slug' => 'mega-novel-contest',
            'category_id' => $category->id,
            'prize_pool' => '₹10,000',
            'status' => 'live',
            'created_by' => $admin->id,
        ]);

        // Author cannot submit another author's story
        $this->actingAs($author)
            ->post(route('competitions.entry_request.store'), [
                'competition_id' => $competition->id,
                'post_id' => $regularPost->id,
            ])
            ->assertSessionHas('error');

        $this->assertEquals(0, CompetitionEntry::count());

        // Author submits their own story
        $this->actingAs($author)
            ->post(route('competitions.entry_request.store'), [
                'competition_id' => $competition->id,
                'post_id' => $authorPost->id,
            ])
            ->assertSessionHas('success');

        $entry = CompetitionEntry::first();
        $this->assertNotNull($entry);
        $this->assertSame('pending', $entry->status);

        // Admin approves entry and marks as winner
        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.approve', $entry))
            ->assertSessionHas('success');

        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.winner', $entry), [
                'is_winner' => 1,
                'winner_rank' => 1,
                'winner_title' => '1st Place',
            ])
            ->assertSessionHas('success');

        $this->get(route('competitions.show', $competition->slug))
            ->assertOk()
            ->assertSee('Competition Entry Story')
            ->assertSee('1st Place');

        $this->get(route('competitions.winners'))
            ->assertOk()
            ->assertSee('Competition Entry Story');

        $this->get(route('competitions.stories'))
            ->assertOk()
            ->assertSee('Competition Entry Story');

        $this->get(route('stories.regular'))
            ->assertOk()
            ->assertSee('Regular Standalone Story');
    }

    public function test_competition_reviews_and_discussions_work(): void
    {
        [$admin, $author] = $this->seedUsersAndPosts();

        $competition = Competition::create([
            'title' => 'Summer Story Fest',
            'slug' => 'summer-story-fest',
            'status' => 'live',
            'created_by' => $admin->id,
        ]);

        $this->actingAs($author)
            ->post(route('competitions.reviews.store'), [
                'competition_id' => $competition->id,
                'rating' => 5,
                'review_text' => 'Great contest theme and well organized!',
            ])
            ->assertSessionHas('success');

        $this->get(route('competitions.reviews'))
            ->assertOk()
            ->assertSee('Great contest theme and well organized!');

        $this->actingAs($author)
            ->post(route('discussions.store'), [
                'title' => 'How to submit entry request?',
                'competition_id' => $competition->id,
                'body' => 'Please share the steps to submit.',
            ])
            ->assertRedirect();

        $this->get(route('discussions.index'))
            ->assertOk()
            ->assertSee('How to submit entry request?');

        $this->actingAs($admin)
            ->post(route('discussions.reply', 'how-to-submit-entry-request'), [
                'body' => 'Go to Entry Request page and choose your story.',
            ])
            ->assertSessionHas('success');

        $this->get(route('discussions.show', 'how-to-submit-entry-request'))
            ->assertOk()
            ->assertSee('Go to Entry Request page and choose your story.');
    }
}
