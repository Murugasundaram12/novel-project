<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Competition;
use App\Models\CompetitionEntry;
use App\Models\Post;
use App\Models\PostPageview;
use App\Models\User;
use App\Services\RankingService;
use App\Services\ViewTrackingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StoryViewTrackingHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected User $author;
    protected User $readerA;
    protected User $readerB;
    protected Category $category;
    protected Post $post;

    protected function setUp(): void
    {
        parent::setUp();

        $this->author = User::factory()->create(['role' => User::ROLE_AUTHOR, 'status' => 1]);
        $this->readerA = User::factory()->create([
            'role' => User::ROLE_USER,
            'status' => 1,
            'password' => Hash::make('ReaderPass123!'),
        ]);
        $this->readerB = User::factory()->create(['role' => User::ROLE_USER, 'status' => 1]);

        $this->category = Category::create([
            'lang_id' => 1,
            'name' => 'Novels',
            'name_slug' => 'novels',
            'parent_id' => 0,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);

        $this->post = Post::create([
            'lang_id' => 1,
            'title' => 'View Tracked Novel',
            'title_slug' => 'view-tracked-novel',
            'category_id' => $this->category->id,
            'user_id' => $this->author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'content' => '<p>Story content</p>',
            'status' => 1,
            'visibility' => 1,
            'date_published' => now()->subMinute(),
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_1_author_self_view_does_not_increment_or_log_pageview(): void
    {
        $this->actingAs($this->author)
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();

        $this->assertSame(0, (int) $this->post->fresh()->pageviews);
        $this->assertSame(0, PostPageview::where('post_id', $this->post->id)->count());
    }

    public function test_2_and_3_authenticated_reader_increments_once_per_day_even_on_refreshes(): void
    {
        $this->actingAs($this->readerA)
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();

        $this->actingAs($this->readerA)
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();

        $this->app['session']->flush();
        $this->actingAs($this->readerA)
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();

        $this->assertSame(1, (int) $this->post->fresh()->pageviews);
        $this->assertSame(1, PostPageview::where('post_id', $this->post->id)->count());
    }

    public function test_4_guest_repeated_visits_increment_only_once_per_day(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.10', 'HTTP_USER_AGENT' => 'Mozilla/5.0'])
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.10', 'HTTP_USER_AGENT' => 'Mozilla/5.0'])
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();

        $this->assertSame(1, (int) $this->post->fresh()->pageviews);
        $this->assertSame(1, PostPageview::where('post_id', $this->post->id)->count());
    }

    public function test_5_known_bots_and_automated_clients_do_not_increment(): void
    {
        $bots = [
            'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)',
            'curl/8.4.0',
            'python-requests/2.31.0',
            'facebookexternalhit/1.1',
        ];

        foreach ($bots as $idx => $ua) {
            $this->app['session']->flush();
            $this->withServerVariables([
                'REMOTE_ADDR' => '198.51.100.' . ($idx + 1),
                'HTTP_USER_AGENT' => $ua,
            ])->get(route('frontend.post.show', $this->post->title_slug))
                ->assertOk();
        }

        $this->assertSame(0, (int) $this->post->fresh()->pageviews);
        $this->assertSame(0, PostPageview::where('post_id', $this->post->id)->count());
    }

    public function test_6_prefetch_and_prerender_requests_do_not_increment(): void
    {
        $this->withHeaders(['Sec-Purpose' => 'prefetch'])
            ->withServerVariables(['REMOTE_ADDR' => '198.51.100.50', 'HTTP_USER_AGENT' => 'Mozilla/5.0'])
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();

        $this->withHeaders(['Purpose' => 'prefetch'])
            ->withServerVariables(['REMOTE_ADDR' => '198.51.100.51', 'HTTP_USER_AGENT' => 'Mozilla/5.0'])
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();

        $this->withHeaders(['X-Moz' => 'prefetch'])
            ->withServerVariables(['REMOTE_ADDR' => '198.51.100.52', 'HTTP_USER_AGENT' => 'Mozilla/5.0'])
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();

        $this->assertSame(0, (int) $this->post->fresh()->pageviews);
    }

    public function test_7_guest_user_agent_rotation_does_not_inflate_views_and_raw_ip_is_not_stored(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.77', 'HTTP_USER_AGENT' => 'Mozilla/5.0 Chrome/120'])
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();

        // New session + rotated User-Agent from same IP
        $this->app['session']->flush();
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.77', 'HTTP_USER_AGENT' => 'Mozilla/5.0 Firefox/122'])
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();

        $this->assertSame(1, (int) $this->post->fresh()->pageviews);
        $record = PostPageview::where('post_id', $this->post->id)->first();
        $this->assertNotNull($record);
        $this->assertNull($record->ip_address);
    }

    public function test_8_guest_viewing_then_logging_in_does_not_create_duplicate_view(): void
    {
        // Guest views story first
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.88', 'HTTP_USER_AGENT' => 'Mozilla/5.0'])
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();
        $this->assertSame(1, (int) $this->post->fresh()->pageviews);

        // Visitor logs in via login route (session regenerates, preserving viewed_post_* flag)
        $this->post(route('login'), [
            'email' => $this->readerA->email,
            'password' => 'ReaderPass123!',
        ])->assertRedirect(route('home'));

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.88', 'HTTP_USER_AGENT' => 'Mozilla/5.0'])
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();

        $this->assertSame(1, (int) $this->post->fresh()->pageviews);
        $this->assertSame(1, PostPageview::where('post_id', $this->post->id)->count());
    }

    public function test_9_different_authenticated_users_can_each_generate_a_view_even_on_same_ip(): void
    {
        $this->actingAs($this->readerA)
            ->withServerVariables(['REMOTE_ADDR' => '203.0.113.99', 'HTTP_USER_AGENT' => 'Mozilla/5.0'])
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();

        $this->app['session']->flush();
        $this->actingAs($this->readerB)
            ->withServerVariables(['REMOTE_ADDR' => '203.0.113.99', 'HTTP_USER_AGENT' => 'Mozilla/5.0'])
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();

        $this->assertSame(2, (int) $this->post->fresh()->pageviews);
        $this->assertSame(2, PostPageview::where('post_id', $this->post->id)->count());
    }

    public function test_10_concurrent_or_duplicate_service_calls_without_session_do_not_double_count(): void
    {
        $service = app(ViewTrackingService::class);
        $req1 = Request::create('/post/' . $this->post->title_slug, 'GET', [], [], [], [
            'REMOTE_ADDR' => '203.0.113.120',
            'HTTP_USER_AGENT' => 'Mozilla/5.0',
        ]);
        $req2 = Request::create('/post/' . $this->post->title_slug, 'GET', [], [], [], [
            'REMOTE_ADDR' => '203.0.113.120',
            'HTTP_USER_AGENT' => 'Mozilla/5.0',
        ]);

        $this->assertTrue($service->recordPostView($this->post, $req1));
        $this->assertFalse($service->recordPostView($this->post, $req2));
        $this->assertSame(1, (int) $this->post->fresh()->pageviews);
        $this->assertSame(1, PostPageview::where('post_id', $this->post->id)->count());
    }

    public function test_11_next_day_legitimate_view_increments_again(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-10 10:00:00'));

        $this->actingAs($this->readerA)
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();
        $this->assertSame(1, (int) $this->post->fresh()->pageviews);

        Carbon::setTestNow(Carbon::parse('2026-12-11 09:00:00'));

        $this->actingAs($this->readerA)
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();

        $this->assertSame(2, (int) $this->post->fresh()->pageviews);
        $this->assertSame(2, PostPageview::where('post_id', $this->post->id)->count());
    }

    public function test_12_and_13_competition_leaderboard_uses_hardened_views_and_frozen_remains_unchanged(): void
    {
        $comp = Competition::create([
            'title' => 'View Tracking Comp',
            'slug' => 'view-tracking-comp',
            'status' => 'active',
        ]);

        $entry = CompetitionEntry::create([
            'competition_id' => $comp->id,
            'post_id' => $this->post->id,
            'user_id' => $this->author->id,
            'status' => 'approved',
        ]);

        // Author self-view & bot view do not increase leaderboard views
        $this->actingAs($this->author)->get(route('frontend.post.show', $this->post->title_slug))->assertOk();
        $this->app['session']->flush();
        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.1', 'HTTP_USER_AGENT' => 'Googlebot/2.1'])
            ->get(route('frontend.post.show', $this->post->title_slug))->assertOk();

        // Legitimate reader view increases leaderboard raw_views to 1
        $this->app['session']->flush();
        $this->actingAs($this->readerA)
            ->withServerVariables(['REMOTE_ADDR' => '198.51.100.2', 'HTTP_USER_AGENT' => 'Mozilla/5.0'])
            ->get(route('frontend.post.show', $this->post->title_slug))
            ->assertOk();

        $rankingService = app(RankingService::class);
        $liveBoard = $rankingService->getCompetitionLeaderboard($comp);
        $this->assertSame(1, $liveBoard->first()->raw_views);

        // Freeze competition rankings (snapshot raw_views = 1)
        $comp->update([
            'status' => 'closed',
            'frozen_at' => now(),
            'frozen_by' => $this->author->id,
        ]);
        $entry->update([
            'frozen_rank' => 1,
            'frozen_score' => 60.0,
            'frozen_views' => 1,
            'frozen_comments' => 0,
            'frozen_reactions' => 0,
        ]);

        // Subsequent readerB view increments posts.pageviews to 2, but frozen leaderboard remains 1
        $this->app['session']->flush();
        $this->actingAs($this->readerB)->get(route('frontend.post.show', $this->post->title_slug))->assertOk();
        $this->assertSame(2, (int) $this->post->fresh()->pageviews);

        $frozenBoard = $rankingService->getCompetitionLeaderboard($comp->fresh());
        $this->assertTrue($frozenBoard->first()->is_frozen);
        $this->assertSame(1, $frozenBoard->first()->raw_views);
    }
}
