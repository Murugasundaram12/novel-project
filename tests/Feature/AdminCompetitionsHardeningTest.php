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

class AdminCompetitionsHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function seedFixture(): array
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
            'username' => 'comp_admin',
            'name' => 'Comp Admin',
            'email' => 'compadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $authorA = User::create([
            'username' => 'comp_author_a',
            'name' => 'Author A',
            'email' => 'compauthora@example.com',
            'password' => bcrypt('password'),
            'role' => 'author',
            'status' => 1,
        ]);

        $authorB = User::create([
            'username' => 'comp_author_b',
            'name' => 'Author B',
            'email' => 'compauthorb@example.com',
            'password' => bcrypt('password'),
            'role' => 'author',
            'status' => 1,
        ]);

        $catRomance = Category::create([
            'lang_id' => 1,
            'name' => 'Romance',
            'name_slug' => 'romance',
            'parent_id' => 0,
        ]);

        $catThriller = Category::create([
            'lang_id' => 1,
            'name' => 'Thriller',
            'name_slug' => 'thriller',
            'parent_id' => 0,
        ]);

        $romancePost = Post::create([
            'lang_id' => 1,
            'title' => 'Romance Contest Story',
            'title_slug' => 'romance-contest-story',
            'category_id' => $catRomance->id,
            'user_id' => $authorA->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'date_published' => now(),
        ]);

        $thrillerPost = Post::create([
            'lang_id' => 1,
            'title' => 'Thriller Story',
            'title_slug' => 'thriller-story',
            'category_id' => $catThriller->id,
            'user_id' => $authorA->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'date_published' => now(),
        ]);

        $otherAuthorPost = Post::create([
            'lang_id' => 1,
            'title' => 'Author B Romance',
            'title_slug' => 'author-b-romance',
            'category_id' => $catRomance->id,
            'user_id' => $authorB->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'date_published' => now(),
        ]);

        return [$admin, $authorA, $authorB, $catRomance, $catThriller, $romancePost, $thrillerPost, $otherAuthorPost];
    }

    public function test_entry_submission_enforces_deadline_category_match_ownership_and_duplicate_prevention(): void
    {
        [$admin, $authorA, , $catRomance, , $romancePost, $thrillerPost, $otherAuthorPost] = $this->seedFixture();

        $expiredComp = Competition::create([
            'title' => 'Expired Contest',
            'slug' => 'expired-contest',
            'category_id' => $catRomance->id,
            'end_date' => now()->subDays(2)->toDateString(),
            'status' => 'live',
            'created_by' => $admin->id,
        ]);

        $activeComp = Competition::create([
            'title' => 'Active Romance Contest',
            'slug' => 'active-romance-contest',
            'category_id' => $catRomance->id,
            'end_date' => now()->addDays(5)->toDateString(),
            'status' => 'live',
            'created_by' => $admin->id,
        ]);

        // Submission after end_date rejected
        $this->actingAs($authorA)
            ->post(route('competitions.entry_request.store'), [
                'competition_id' => $expiredComp->id,
                'post_id' => $romancePost->id,
            ])
            ->assertSessionHas('error');

        // Category mismatch rejected
        $this->actingAs($authorA)
            ->post(route('competitions.entry_request.store'), [
                'competition_id' => $activeComp->id,
                'post_id' => $thrillerPost->id,
            ])
            ->assertSessionHas('error');

        // Another author's post rejected
        $this->actingAs($authorA)
            ->post(route('competitions.entry_request.store'), [
                'competition_id' => $activeComp->id,
                'post_id' => $otherAuthorPost->id,
            ])
            ->assertSessionHas('error');

        // Eligible matching category accepted
        $this->actingAs($authorA)
            ->post(route('competitions.entry_request.store'), [
                'competition_id' => $activeComp->id,
                'post_id' => $romancePost->id,
            ])
            ->assertSessionHas('success');

        // Duplicate entry safely rejected
        $this->actingAs($authorA)
            ->post(route('competitions.entry_request.store'), [
                'competition_id' => $activeComp->id,
                'post_id' => $romancePost->id,
            ])
            ->assertSessionHas('error');

        $this->assertEquals(1, CompetitionEntry::where('competition_id', $activeComp->id)->count());
    }

    public function test_public_competition_detail_and_winners_hide_draft_or_unpublished_posts(): void
    {
        [$admin, $authorA, $authorB, $catRomance, , $romancePost, , $otherAuthorPost] = $this->seedFixture();

        $comp = Competition::create([
            'title' => 'Visibility Contest',
            'slug' => 'visibility-contest',
            'category_id' => $catRomance->id,
            'status' => 'live',
            'created_by' => $admin->id,
        ]);

        CompetitionEntry::create([
            'competition_id' => $comp->id,
            'post_id' => $romancePost->id,
            'user_id' => $authorA->id,
            'status' => 'approved',
            'is_winner' => true,
            'winner_rank' => 1,
            'winner_title' => '1st Place',
        ]);

        CompetitionEntry::create([
            'competition_id' => $comp->id,
            'post_id' => $otherAuthorPost->id,
            'user_id' => $authorB->id,
            'status' => 'approved',
            'is_winner' => true,
            'winner_rank' => 2,
            'winner_title' => '2nd Place',
        ]);

        // Unpublish Author B's story
        $otherAuthorPost->update(['status' => 0]);

        $this->get(route('competitions.show', $comp->slug))
            ->assertOk()
            ->assertSee('Romance Contest Story')
            ->assertDontSee('Author B Romance');

        $this->get(route('competitions.winners'))
            ->assertOk()
            ->assertSee('Romance Contest Story')
            ->assertDontSee('Author B Romance');
    }

    public function test_competition_deletion_protection_and_winner_rank_and_date_validation(): void
    {
        [$admin, $authorA, $authorB, $catRomance, , $romancePost, , $otherAuthorPost] = $this->seedFixture();

        // Date validation: nullable start_date with end_date works; end_date < start_date rejected
        $this->actingAs($admin)
            ->post(route('admin.competitions.store'), [
                'title' => 'Nullable Start Contest',
                'category_id' => $catRomance->id,
                'start_date' => null,
                'end_date' => '2026-12-31',
                'status' => 'live',
            ])
            ->assertRedirect(route('admin.competitions.index'));

        $this->actingAs($admin)
            ->post(route('admin.competitions.store'), [
                'title' => 'Bad Date Contest',
                'category_id' => $catRomance->id,
                'start_date' => '2026-12-31',
                'end_date' => '2026-12-01',
                'status' => 'live',
            ])
            ->assertSessionHasErrors(['end_date']);

        $compWithEntries = Competition::where('title', 'Nullable Start Contest')->firstOrFail();

        $emptyComp = Competition::create([
            'title' => 'Empty Contest',
            'slug' => 'empty-contest',
            'status' => 'upcoming',
            'created_by' => $admin->id,
        ]);

        $entry1 = CompetitionEntry::create([
            'competition_id' => $compWithEntries->id,
            'post_id' => $romancePost->id,
            'user_id' => $authorA->id,
            'status' => 'approved',
        ]);

        $entry2 = CompetitionEntry::create([
            'competition_id' => $compWithEntries->id,
            'post_id' => $otherAuthorPost->id,
            'user_id' => $authorB->id,
            'status' => 'approved',
        ]);

        // Competition with approved entries cannot be deleted
        $this->actingAs($admin)
            ->delete(route('admin.competitions.destroy', $compWithEntries))
            ->assertSessionHas('error');
        $this->assertNotNull(Competition::find($compWithEntries->id));

        // Empty competition without approved entries/winners CAN be deleted
        $this->actingAs($admin)
            ->delete(route('admin.competitions.destroy', $emptyComp))
            ->assertRedirect(route('admin.competitions.index'));
        $this->assertNull(Competition::find($emptyComp->id));

        // Mark entry1 as winner rank 1
        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.winner', $entry1), [
                'is_winner' => 1,
                'winner_rank' => 1,
                'winner_title' => '1st Place',
            ])
            ->assertSessionHas('success');

        // Duplicate rank 1 on entry2 in same competition rejected
        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.winner', $entry2), [
                'is_winner' => 1,
                'winner_rank' => 1,
                'winner_title' => 'Also 1st',
            ])
            ->assertSessionHas('error');
        $this->assertFalse((bool) $entry2->fresh()->is_winner);

        // Current winner can update own rank/title
        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.winner', $entry1), [
                'is_winner' => 1,
                'winner_rank' => 1,
                'winner_title' => 'Grand Winner',
            ])
            ->assertSessionHas('success');
        $this->assertSame('Grand Winner', $entry1->fresh()->winner_title);

        // Same rank 1 allowed in a different competition
        $otherComp = Competition::create([
            'title' => 'Second Contest',
            'slug' => 'second-contest',
            'category_id' => $catRomance->id,
            'status' => 'completed',
            'created_by' => $admin->id,
        ]);
        $otherCompEntry = CompetitionEntry::create([
            'competition_id' => $otherComp->id,
            'post_id' => $romancePost->id,
            'user_id' => $authorA->id,
            'status' => 'approved',
        ]);
        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.winner', $otherCompEntry), [
                'is_winner' => 1,
                'winner_rank' => 1,
                'winner_title' => '1st Place',
            ])
            ->assertSessionHas('success');

        // Rejected entry cannot be marked winner
        $this->actingAs($admin)->post(route('admin.competitions.entries.reject', $entry2))->assertSessionHas('success');
        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.winner', $entry2), [
                'is_winner' => 1,
                'winner_rank' => 2,
            ])
            ->assertSessionHas('error');
        $this->assertFalse((bool) $entry2->fresh()->is_winner);
    }
}
