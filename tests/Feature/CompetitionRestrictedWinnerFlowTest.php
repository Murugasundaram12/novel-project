<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Competition;
use App\Models\CompetitionAuditLog;
use App\Models\CompetitionEntry;
use App\Models\Post;
use App\Models\Reaction;
use App\Models\RolePermission;
use App\Models\User;
use App\Services\RankingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CompetitionRestrictedWinnerFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RolePermission::updateOrCreate(['role' => User::ROLE_ADMIN], [
            'role_name' => 'Admin',
            'admin_panel_access' => 1,
            'manage_all_posts' => 1,
        ]);

        RolePermission::updateOrCreate(['role' => User::ROLE_AUTHOR], [
            'role_name' => 'Author',
            'admin_panel_access' => 1,
            'manage_all_posts' => 0,
        ]);
    }

    protected function makeUser(string $suffix, string $role = User::ROLE_AUTHOR): User
    {
        return User::create([
            'username' => 'rwf_' . $suffix,
            'name' => 'RWF ' . $suffix,
            'email' => "rwf_{$suffix}@example.com",
            'password' => bcrypt('password'),
            'role' => $role,
            'status' => User::STATUS_ACTIVE,
            'slug' => 'rwf-' . $suffix,
        ]);
    }

    protected function makeCategory(): Category
    {
        return Category::create([
            'lang_id' => 1,
            'name' => 'Contest Cat',
            'name_slug' => 'contest-cat-' . uniqid(),
            'parent_id' => 0,
            'show_on_menu' => 0,
        ]);
    }

    protected function makePost(User $author, Category $category, string $title, int $views): Post
    {
        $post = Post::create([
            'lang_id' => 1,
            'title' => $title,
            'title_slug' => Str::slug($title) . '-' . uniqid(),
            'summary' => 'Summary',
            'category_id' => $category->id,
            'user_id' => $author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'content' => '<p>Body</p>',
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'need_auth' => false,
            'date_published' => now()->subHour(),
        ]);

        $post->forceFill(['pageviews' => $views])->save();

        return $post;
    }

    public function test_restricted_top_3_winner_selection_disqualification_and_promotion(): void
    {
        $admin = $this->makeUser('admin', User::ROLE_ADMIN);
        $author = $this->makeUser('author', User::ROLE_AUTHOR);
        $category = $this->makeCategory();

        $competition = Competition::create([
            'title' => 'Top 3 Restricted Contest',
            'slug' => 'top-3-restricted-contest',
            'status' => 'live',
            'created_by' => $admin->id,
        ]);

        // 4 approved entries ordered by views: 400 (#1), 300 (#2), 200 (#3), 100 (#4)
        $p1 = $this->makePost($author, $category, 'Rank 1 Story', 400);
        $p2 = $this->makePost($author, $category, 'Rank 2 Story', 300);
        $p3 = $this->makePost($author, $category, 'Rank 3 Story', 200);
        $p4 = $this->makePost($author, $category, 'Rank 4 Story', 100);

        $e1 = CompetitionEntry::create(['competition_id' => $competition->id, 'post_id' => $p1->id, 'user_id' => $author->id, 'status' => 'approved']);
        $e2 = CompetitionEntry::create(['competition_id' => $competition->id, 'post_id' => $p2->id, 'user_id' => $author->id, 'status' => 'approved']);
        $e3 = CompetitionEntry::create(['competition_id' => $competition->id, 'post_id' => $p3->id, 'user_id' => $author->id, 'status' => 'approved']);
        $e4 = CompetitionEntry::create(['competition_id' => $competition->id, 'post_id' => $p4->id, 'user_id' => $author->id, 'status' => 'approved']);

        // Rank 4 cannot be marked as winner
        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.winner', $e4), [
                'is_winner' => 1,
                'winner_rank' => 3,
                'winner_title' => '3rd Place',
            ])
            ->assertSessionHas('error', 'Only eligible Top 3 leaderboard entries can be selected as official winners.');
        $this->assertFalse($e4->fresh()->is_winner);

        // winner_rank 4 is rejected by validation
        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.winner', $e1), [
                'is_winner' => 1,
                'winner_rank' => 4,
            ])
            ->assertSessionHasErrors('winner_rank');

        // Top 3 (#1 and #2) can be marked as winners; duplicate rank #1 is blocked
        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.winner', $e1), [
                'is_winner' => 1,
                'winner_rank' => 1,
                'winner_title' => '1st Place',
            ])
            ->assertSessionHas('success');

        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.winner', $e2), [
                'is_winner' => 1,
                'winner_rank' => 1,
            ])
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.winner', $e2), [
                'is_winner' => 1,
                'winner_rank' => 2,
                'winner_title' => '2nd Place',
            ])
            ->assertSessionHas('success');

        $this->assertTrue($e2->fresh()->is_winner);

        // Disqualification requires non-empty reason (tag-only rejected)
        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.disqualify', $e2), [
                'disqualification_reason' => '<b>  </b>',
            ])
            ->assertSessionHasErrors('disqualification_reason');

        // Disqualifying #2 clears its winner status and promotes #4 into Top 3 (#3)
        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.disqualify', $e2), [
                'disqualification_reason' => 'Plagiarism rule violation confirmed.',
            ])
            ->assertSessionHas('success');

        $e2->refresh();
        $this->assertTrue($e2->is_disqualified);
        $this->assertFalse($e2->is_winner);
        $this->assertNull($e2->winner_rank);
        $this->assertSame('Plagiarism rule violation confirmed.', $e2->disqualification_reason);
        $this->assertSame($admin->id, $e2->disqualified_by);

        $this->assertDatabaseHas('competition_audit_logs', [
            'competition_id' => $competition->id,
            'competition_entry_id' => $e2->id,
            'action' => 'entry_disqualified',
            'reason' => 'Plagiarism rule violation confirmed.',
        ]);

        // #4 is now Rank #3 and eligible for winner selection
        $leaderboard = app(RankingService::class)->getCompetitionLeaderboard($competition);
        $this->assertCount(3, $leaderboard);
        $this->assertSame($e4->id, $leaderboard[2]->entry->id);
        $this->assertSame(3, $leaderboard[2]->rank);

        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.winner', $e4), [
                'is_winner' => 1,
                'winner_rank' => 3,
                'winner_title' => '3rd Place',
            ])
            ->assertSessionHas('success');

        $this->assertTrue($e4->fresh()->is_winner);

        // Public detail and winners hide disqualified entry and private disqualification reason
        $this->get(route('competitions.show', $competition->slug))
            ->assertOk()
            ->assertSee('Rank 1 Story')
            ->assertSee('Rank 4 Story')
            ->assertDontSee('Rank 2 Story')
            ->assertDontSee('Plagiarism rule violation confirmed.');

        $this->get(route('competitions.winners'))
            ->assertOk()
            ->assertSee('Rank 1 Story')
            ->assertSee('Rank 4 Story')
            ->assertDontSee('Rank 2 Story');
    }

    public function test_ranking_freeze_post_freeze_overrides_audit_log_and_authorization(): void
    {
        $admin = $this->makeUser('fadmin', User::ROLE_ADMIN);
        $author = $this->makeUser('fauthor', User::ROLE_AUTHOR);
        $category = $this->makeCategory();

        $competition = Competition::create([
            'title' => 'Frozen Contest',
            'slug' => 'frozen-contest',
            'status' => 'live',
            'created_by' => $admin->id,
        ]);

        $p1 = $this->makePost($author, $category, 'Freeze Top Story', 500);
        $p2 = $this->makePost($author, $category, 'Freeze Second Story', 100);

        $e1 = CompetitionEntry::create(['competition_id' => $competition->id, 'post_id' => $p1->id, 'user_id' => $author->id, 'status' => 'approved']);
        $e2 = CompetitionEntry::create(['competition_id' => $competition->id, 'post_id' => $p2->id, 'user_id' => $author->id, 'status' => 'approved']);

        // Unauthorized author receives 403 on all moderation/freeze endpoints
        $this->actingAs($author)->post(route('admin.competitions.freeze', $competition))->assertForbidden();
        $this->actingAs($author)->post(route('admin.competitions.entries.disqualify', $e1), ['disqualification_reason' => 'No permission'])->assertForbidden();
        $this->actingAs($author)->post(route('admin.competitions.entries.reinstate', $e1))->assertForbidden();
        $this->actingAs($author)->post(route('admin.competitions.entries.winner', $e1), ['is_winner' => 1, 'winner_rank' => 1])->assertForbidden();

        // Admin freezes competition
        $this->actingAs($admin)
            ->post(route('admin.competitions.freeze', $competition))
            ->assertSessionHas('success');

        $competition->refresh();
        $e1->refresh();
        $e2->refresh();

        $this->assertTrue($competition->isFrozen());
        $this->assertSame($admin->id, $competition->frozen_by);
        $this->assertSame('closed', $competition->status);
        $this->assertSame(1, $e1->frozen_rank);
        $this->assertSame(60.0, $e1->frozen_score);
        $this->assertSame(2, $e2->frozen_rank);

        // Post-freeze metric increases do NOT alter frozen competition standings
        $p2->forceFill(['pageviews' => 99999])->save();
        Comment::create(['post_id' => $p2->id, 'name' => 'R', 'email' => 'r@e.com', 'comment' => 'Late comment', 'status' => 1]);
        Reaction::create(['post_id' => $p2->id, 're_like' => 500]);

        $rankingService = app(RankingService::class);
        $frozenLeaderboard = $rankingService->getCompetitionLeaderboard($competition);
        $this->assertSame($e1->id, $frozenLeaderboard[0]->entry->id);
        $this->assertSame(1, $frozenLeaderboard[0]->rank);
        $this->assertSame(500, $frozenLeaderboard[0]->raw_views);
        $this->assertSame($e2->id, $frozenLeaderboard[1]->entry->id);
        $this->assertSame(100, $frozenLeaderboard[1]->raw_views);

        // Post-freeze winner change without mandatory reason is blocked
        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.winner', $e1), [
                'is_winner' => 1,
                'winner_rank' => 1,
            ])
            ->assertSessionHas('error');

        // Post-freeze winner change WITH audit reason succeeds and logs audit record
        $this->actingAs($admin)
            ->post(route('admin.competitions.entries.winner', $e1), [
                'is_winner' => 1,
                'winner_rank' => 1,
                'winner_title' => 'Grand Winner',
                'override_reason' => 'Board approved final winner after freeze.',
            ])
            ->assertSessionHas('success');

        $this->assertTrue($e1->fresh()->is_winner);
        $this->assertDatabaseHas('competition_audit_logs', [
            'competition_id' => $competition->id,
            'competition_entry_id' => $e1->id,
            'action' => 'post_freeze_winner_override',
            'reason' => 'Board approved final winner after freeze.',
        ]);

        // Public detail shows frozen indicator without leaking audit log reason
        $this->get(route('competitions.show', $competition->slug))
            ->assertOk()
            ->assertSee('Final Frozen Rankings')
            ->assertDontSee('Board approved final winner after freeze.');

        // General story rankings still reflect live pageviews (p2 = 99999 > p1 = 500)
        $general = $rankingService->getStoryRankings('all', 10);
        $this->assertSame($p2->id, $general->first()->id);
        $this->assertSame(99999, $general->first()->period_views);
    }
}
