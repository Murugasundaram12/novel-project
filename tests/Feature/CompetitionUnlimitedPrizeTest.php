<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Competition;
use App\Models\CompetitionAuditLog;
use App\Models\CompetitionEntry;
use App\Models\CompetitionPrize;
use App\Models\Post;
use App\Models\User;
use App\Services\RankingService;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\GeneralSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CompetitionUnlimitedPrizeTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $author;
    protected User $reader;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AdminUserSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(GeneralSettingsSeeder::class);

        $this->admin = User::where('email', 'admin@gmail.com')->first();
        $this->category = Category::where('parent_id', 0)->first();

        $this->author = User::create([
            'name' => 'Prize Author',
            'username' => 'prize_author',
            'slug' => 'prize-author',
            'email' => 'prize_author@example.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_AUTHOR,
            'status' => 1,
        ]);

        $this->reader = User::create([
            'name' => 'Prize Reader',
            'username' => 'prize_reader',
            'slug' => 'prize-reader',
            'email' => 'prize_reader@example.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_USER,
            'status' => 1,
        ]);
    }

    protected function createApprovedEntries(Competition $competition, int $count): array
    {
        $entries = [];
        for ($i = 1; $i <= $count; $i++) {
            $post = Post::create([
                'title' => "Contest Story {$i}",
                'title_slug' => "contest-story-{$competition->id}-{$i}",
                'post_type' => 'article',
                'content' => "<p>Content {$i}</p>",
                'category_id' => $this->category->id,
                'user_id' => $this->author->id,
                'status' => 1,
                'visibility' => 1,
                'is_scheduled' => 0,
                'pageviews' => ($count - $i + 1) * 100,
                'date_published' => now()->subDays($i),
            ]);

            $entries[] = CompetitionEntry::create([
                'competition_id' => $competition->id,
                'post_id' => $post->id,
                'user_id' => $this->author->id,
                'status' => 'approved',
                'is_disqualified' => false,
            ]);
        }

        return $entries;
    }

    public function test_1_new_competition_gets_three_default_prize_positions(): void
    {
        $resp = $this->actingAs($this->admin)->post(route('admin.competitions.store'), [
            'title' => 'Default Three Prize Contest',
            'category_id' => $this->category->id,
            'status' => 'live',
        ]);
        $resp->assertRedirect(route('admin.competitions.index'));

        $comp = Competition::where('title', 'Default Three Prize Contest')->firstOrFail();
        $this->assertEquals(3, $comp->prizes()->count());
        $this->assertEquals([1, 2, 3], $comp->prizes()->pluck('position')->all());
        $this->assertEquals('INR', $comp->prizeCurrency());
    }

    public function test_2_one_prize_position_allows_only_one_winner(): void
    {
        $this->actingAs($this->admin)->post(route('admin.competitions.store'), [
            'title' => 'Single Prize Contest',
            'category_id' => $this->category->id,
            'status' => 'live',
            'prize_currency' => 'INR',
            'prizes' => [
                ['position' => 1, 'title' => 'Grand Prize', 'amount' => 5000],
            ],
        ])->assertRedirect(route('admin.competitions.index'));

        $comp = Competition::where('title', 'Single Prize Contest')->firstOrFail();
        $entries = $this->createApprovedEntries($comp, 3);

        $this->actingAs($this->admin)->post(route('admin.competitions.entries.winner', $entries[0]), [
            'is_winner' => 1,
            'winner_rank' => 1,
        ])->assertSessionHas('success');

        // Rank 2 must be rejected because only 1 prize position is configured
        $this->actingAs($this->admin)->post(route('admin.competitions.entries.winner', $entries[1]), [
            'is_winner' => 1,
            'winner_rank' => 2,
        ])->assertSessionHasErrors('winner_rank');

        $this->assertEquals(1, $comp->winners()->count());
    }

    public function test_3_five_prize_positions_allow_five_winners_and_disqualification_promotion(): void
    {
        $this->actingAs($this->admin)->post(route('admin.competitions.store'), [
            'title' => 'Five Prize Contest',
            'category_id' => $this->category->id,
            'status' => 'live',
            'prize_currency' => 'INR',
            'prizes' => [
                ['position' => 1, 'title' => '1st Prize', 'amount' => 10000],
                ['position' => 2, 'title' => '2nd Prize', 'amount' => 5000],
                ['position' => 3, 'title' => '3rd Prize', 'amount' => 3000],
                ['position' => 4, 'title' => '4th Prize', 'amount' => 2000],
                ['position' => 5, 'title' => '5th Prize', 'amount' => 1000],
            ],
        ])->assertRedirect(route('admin.competitions.index'));

        $comp = Competition::where('title', 'Five Prize Contest')->firstOrFail();
        $this->assertEquals('21000.00', $comp->prize_pool);
        $entries = $this->createApprovedEntries($comp, 6);

        // Mark top 5 as winners (ranks 1..5)
        for ($i = 0; $i < 5; $i++) {
            $this->actingAs($this->admin)->post(route('admin.competitions.entries.winner', $entries[$i]), [
                'is_winner' => 1,
                'winner_rank' => $i + 1,
            ])->assertSessionHas('success');
        }

        // Rank 6 cannot be selected while 5 positions exist
        $this->actingAs($this->admin)->post(route('admin.competitions.entries.winner', $entries[5]), [
            'is_winner' => 1,
            'winner_rank' => 6,
        ])->assertSessionHasErrors('winner_rank');

        // Disqualify rank 5 entry -> rank 6 promotes into Top 5 and can win rank 5!
        $this->actingAs($this->admin)->post(route('admin.competitions.entries.disqualify', $entries[4]), [
            'disqualification_reason' => 'Plagiarism detected by review team.',
        ])->assertSessionHas('success');

        $this->actingAs($this->admin)->post(route('admin.competitions.entries.winner', $entries[5]), [
            'is_winner' => 1,
            'winner_rank' => 5,
        ])->assertSessionHas('success');

        $this->assertEquals(5, $comp->winners()->count());
    }

    public function test_4_and_5_adding_updating_removing_prizes_before_freeze_creates_audit_logs(): void
    {
        $this->actingAs($this->admin)->post(route('admin.competitions.store'), [
            'title' => 'Editable Prize Contest',
            'category_id' => $this->category->id,
            'status' => 'live',
            'prize_currency' => 'INR',
            'prizes' => [
                ['position' => 1, 'title' => '1st Prize', 'amount' => 5000],
                ['position' => 2, 'title' => '2nd Prize', 'amount' => 3000],
                ['position' => 3, 'title' => '3rd Prize', 'amount' => 2000],
            ],
        ]);
        $comp = Competition::where('title', 'Editable Prize Contest')->firstOrFail();

        // Update 1st, remove 3rd, add 4th (position 3 updated/removed)
        $this->actingAs($this->admin)->put(route('admin.competitions.update', $comp), [
            'title' => 'Editable Prize Contest',
            'category_id' => $this->category->id,
            'status' => 'live',
            'prize_currency' => 'INR',
            'prizes' => [
                ['position' => 1, 'title' => 'Champion', 'amount' => 7500],
                ['position' => 2, 'title' => '2nd Prize', 'amount' => 3000],
                ['position' => 4, 'title' => 'Special Mention', 'amount' => 1500],
            ],
        ])->assertRedirect(route('admin.competitions.index'));

        $comp->refresh();
        $this->assertEquals('12000.00', $comp->prize_pool);
        $this->assertDatabaseHas('competition_audit_logs', ['competition_id' => $comp->id, 'action' => 'prize_position_updated']);
        $this->assertDatabaseHas('competition_audit_logs', ['competition_id' => $comp->id, 'action' => 'prize_position_removed']);
        $this->assertDatabaseHas('competition_audit_logs', ['competition_id' => $comp->id, 'action' => 'prize_position_added']);
    }

    public function test_6_and_7_duplicate_positions_and_negative_amounts_are_rejected(): void
    {
        $dup = $this->actingAs($this->admin)->post(route('admin.competitions.store'), [
            'title' => 'Duplicate Position Contest',
            'category_id' => $this->category->id,
            'status' => 'live',
            'prize_currency' => 'INR',
            'prizes' => [
                ['position' => 1, 'title' => 'First', 'amount' => 1000],
                ['position' => 1, 'title' => 'Duplicate First', 'amount' => 500],
            ],
        ]);
        $dup->assertSessionHasErrors(['prizes.1.position']);

        $neg = $this->actingAs($this->admin)->post(route('admin.competitions.store'), [
            'title' => 'Negative Prize Contest',
            'category_id' => $this->category->id,
            'status' => 'live',
            'prize_currency' => 'INR',
            'prizes' => [
                ['position' => 1, 'title' => 'First', 'amount' => -100],
            ],
        ]);
        $neg->assertSessionHasErrors(['prizes.0.amount']);
    }

    public function test_10_to_15_freeze_immutability_post_freeze_block_and_authorized_override(): void
    {
        $this->actingAs($this->admin)->post(route('admin.competitions.store'), [
            'title' => 'Freeze Snapshot Contest',
            'category_id' => $this->category->id,
            'status' => 'live',
            'prize_currency' => 'INR',
            'prizes' => [
                ['position' => 1, 'title' => 'Gold Award', 'amount' => 10000],
                ['position' => 2, 'title' => 'Silver Award', 'amount' => 5000],
                ['position' => 3, 'title' => 'Bronze Award', 'amount' => 2500],
                ['position' => 4, 'title' => 'Merit Award', 'amount' => 1000],
            ],
        ]);
        $comp = Competition::where('title', 'Freeze Snapshot Contest')->firstOrFail();
        $entries = $this->createApprovedEntries($comp, 4);

        foreach ($entries as $idx => $entry) {
            $this->actingAs($this->admin)->post(route('admin.competitions.entries.winner', $entry), [
                'is_winner' => 1,
                'winner_rank' => $idx + 1,
            ])->assertSessionHas('success');
        }

        // Freeze competition
        $this->actingAs($this->admin)->post(route('admin.competitions.freeze', $comp), [
            'reason' => 'Official closing freeze.',
        ])->assertSessionHas('success');

        $entries[0]->refresh();
        $this->assertEquals(1, $entries[0]->frozen_prize_position);
        $this->assertEquals('Gold Award', $entries[0]->frozen_prize_title);
        $this->assertEquals(10000.0, $entries[0]->frozen_prize_amount);
        $this->assertEquals('INR', $entries[0]->frozen_prize_currency);

        // Editing or removing prizes after freeze is blocked
        $postFreezeEdit = $this->actingAs($this->admin)->put(route('admin.competitions.update', $comp), [
            'title' => 'Freeze Snapshot Contest',
            'category_id' => $this->category->id,
            'status' => 'closed',
            'prize_currency' => 'INR',
            'prizes' => [
                ['position' => 1, 'title' => 'Hacked Award', 'amount' => 1],
            ],
        ]);
        $postFreezeEdit->assertSessionHasErrors(['prizes']);

        // Second freeze cannot overwrite frozen snapshots
        $this->actingAs($this->admin)->post(route('admin.competitions.freeze', $comp))
            ->assertSessionHas('error');

        // Unauthorized user gets 403 on override
        $this->actingAs($this->author)->post(route('admin.competitions.entries.override_prize', $entries[0]), [
            'frozen_prize_position' => 1,
            'frozen_prize_title' => 'Unauthorized',
            'frozen_prize_amount' => 99999,
            'frozen_prize_currency' => 'INR',
            'override_reason' => 'Attempted bypass.',
        ])->assertStatus(403);

        // Authorized override requires >= 5 char reason and writes audit log
        $this->actingAs($this->admin)->post(route('admin.competitions.entries.override_prize', $entries[0]), [
            'frozen_prize_position' => 1,
            'frozen_prize_title' => 'Gold Award Adjusted',
            'frozen_prize_amount' => 12000,
            'frozen_prize_currency' => 'INR',
            'override_reason' => 'Sponsor bonus added via board approval.',
        ])->assertSessionHas('success');

        $entries[0]->refresh();
        $this->assertEquals(12000.0, $entries[0]->frozen_prize_amount);
        $this->assertDatabaseHas('competition_audit_logs', [
            'competition_id' => $comp->id,
            'competition_entry_id' => $entries[0]->id,
            'action' => 'post_freeze_prize_override',
            'reason' => 'Sponsor bonus added via board approval.',
        ]);

        // Landing page & winners page show winner-specific prize amount
        $home = $this->get('/');
        $home->assertStatus(200)->assertSee('₹12,000', false)->assertSee('₹5,000', false);
    }

    public function test_19_legacy_frozen_competition_without_prizes_uses_legacy_prize_pool_fallback(): void
    {
        $legacyComp = Competition::create([
            'title' => 'Legacy Frozen Contest',
            'slug' => 'legacy-frozen-contest',
            'category_id' => $this->category->id,
            'prize_pool' => '10000',
            'status' => 'closed',
            'frozen_at' => now()->subDay(),
            'frozen_by' => $this->admin->id,
        ]);

        $entries = $this->createApprovedEntries($legacyComp, 1);
        $entries[0]->update([
            'is_winner' => true,
            'winner_rank' => 1,
            'winner_title' => 'Winner',
            'frozen_rank' => 1,
            'frozen_score' => 100.0,
        ]);

        $display = $entries[0]->fresh()->resolvedPrizeDisplay();
        $this->assertTrue($display->is_legacy);
        $this->assertNull($display->amount);
        $this->assertEquals('₹10,000', $display->legacy_pool);
    }
}
