<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\PostPageview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class Phase3ViewTrackingAndRankingsTest extends TestCase
{
    use RefreshDatabase;

    protected function createAuthorAndCategory(string $suffix = '1'): array
    {
        $author = User::create([
            'username' => 'author_' . $suffix,
            'name' => 'Author ' . $suffix,
            'email' => "author{$suffix}@example.com",
            'password' => bcrypt('password'),
            'role' => 'author',
            'status' => 1,
            'slug' => 'author-' . $suffix,
        ]);

        $category = Category::create([
            'lang_id' => 1,
            'name' => 'Romance ' . $suffix,
            'name_slug' => 'romance-' . $suffix,
            'parent_id' => 0,
            'show_on_menu' => 1,
        ]);

        return [$author, $category];
    }

    protected function createVisiblePost(User $author, Category $category, string $title, int $pageviews = 0): Post
    {
        $post = Post::create([
            'lang_id' => 1,
            'title' => $title,
            'title_slug' => \Illuminate\Support\Str::slug($title) . '-' . uniqid(),
            'summary' => 'Summary for ' . $title,
            'category_id' => $category->id,
            'user_id' => $author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'content' => '<p>Story content</p>',
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'date_published' => now(),
        ]);

        if ($pageviews > 0) {
            $post->forceFill(['pageviews' => $pageviews])->save();
        }

        return $post;
    }

    public function test_unique_daily_view_tracking_prevents_duplicate_views_from_same_viewer(): void
    {
        [$author, $category] = $this->createAuthorAndCategory('vt');
        $post = $this->createVisiblePost($author, $category, 'Tracked Story');

        // First guest visit from IP 10.0.0.10
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.10', 'HTTP_USER_AGENT' => 'TestBrowser/1.0'])
            ->get(route('frontend.post.show', $post->title_slug))
            ->assertOk();

        $this->assertEquals(1, $post->fresh()->pageviews);
        $this->assertEquals(1, PostPageview::where('post_id', $post->id)->count());

        // Repeat visit from same IP & UA (even with fresh session) should NOT increment
        $this->app['session']->flush();
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.10', 'HTTP_USER_AGENT' => 'TestBrowser/1.0'])
            ->get(route('frontend.post.show', $post->title_slug))
            ->assertOk();

        $this->assertEquals(1, $post->fresh()->pageviews);
        $this->assertEquals(1, PostPageview::where('post_id', $post->id)->count());

        // Second distinct guest IP should increment
        $this->app['session']->flush();
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.11', 'HTTP_USER_AGENT' => 'TestBrowser/1.0'])
            ->get(route('frontend.post.show', $post->title_slug))
            ->assertOk();

        $this->assertEquals(2, $post->fresh()->pageviews);
        $this->assertEquals(2, PostPageview::where('post_id', $post->id)->count());
    }

    public function test_story_rankings_filter_by_today_week_month_last_month_and_all_time(): void
    {
        [$author, $category] = $this->createAuthorAndCategory('sr');
        $todayStory = $this->createVisiblePost($author, $category, 'Today Hit Story', 10);
        $lastMonthStory = $this->createVisiblePost($author, $category, 'Last Month Classic', 500);

        $today = Carbon::today()->toDateString();
        $lastMonthDate = Carbon::now()->subMonthNoOverflow()->startOfMonth()->addDays(5)->toDateString();

        // Today views for todayStory
        for ($i = 1; $i <= 3; $i++) {
            PostPageview::create([
                'post_id' => $todayStory->id,
                'post_user_id' => $author->id,
                'viewer_key' => 'g:today_' . $i,
                'view_date' => $today,
            ]);
        }

        // Last month views for lastMonthStory
        for ($i = 1; $i <= 4; $i++) {
            PostPageview::create([
                'post_id' => $lastMonthStory->id,
                'post_user_id' => $author->id,
                'viewer_key' => 'g:lm_' . $i,
                'view_date' => $lastMonthDate,
            ]);
        }

        // Today ranking shows Today Hit Story, excludes Last Month Classic from ranking list
        $todayResponse = $this->get(route('rankings.stories', ['period' => 'today']));
        $todayResponse->assertOk();
        $todayMain = \Illuminate\Support\Str::after($todayResponse->getContent(), '<main');
        $this->assertStringContainsString('Today Hit Story', $todayMain);
        $this->assertStringNotContainsString('Last Month Classic', $todayMain);

        // Last month ranking shows Last Month Classic, excludes Today Hit Story from ranking list
        $lastMonthResponse = $this->get(route('rankings.stories', ['period' => 'last_month']));
        $lastMonthResponse->assertOk();
        $lastMonthMain = \Illuminate\Support\Str::after($lastMonthResponse->getContent(), '<main');
        $this->assertStringContainsString('Last Month Classic', $lastMonthMain);
        $this->assertStringNotContainsString('Today Hit Story', $lastMonthMain);

        // All time ranking shows both, with Last Month Classic (500 pageviews) ranked above Today Hit Story (10)
        $allResponse = $this->get(route('rankings.stories', ['period' => 'all']));
        $allResponse->assertOk();
        $allResponse->assertSeeInOrder(['Last Month Classic', 'Today Hit Story']);
    }

    public function test_writer_rankings_page_and_alias_work_with_date_periods(): void
    {
        [$authorOne, $category] = $this->createAuthorAndCategory('w1');
        [$authorTwo] = $this->createAuthorAndCategory('w2');

        $storyOne = $this->createVisiblePost($authorOne, $category, 'Author One Novel', 120);
        $storyTwo = $this->createVisiblePost($authorTwo, $category, 'Author Two Novel', 30);

        $today = Carbon::today()->toDateString();
        PostPageview::create([
            'post_id' => $storyTwo->id,
            'post_user_id' => $authorTwo->id,
            'viewer_key' => 'g:w2_1',
            'view_date' => $today,
        ]);
        PostPageview::create([
            'post_id' => $storyTwo->id,
            'post_user_id' => $authorTwo->id,
            'viewer_key' => 'g:w2_2',
            'view_date' => $today,
        ]);
        PostPageview::create([
            'post_id' => $storyOne->id,
            'post_user_id' => $authorOne->id,
            'viewer_key' => 'g:w1_1',
            'view_date' => $today,
        ]);

        // Today: Author 2 has 2 views vs Author 1 has 1 view
        $this->get(route('rankings.writers', ['period' => 'today']))
            ->assertOk()
            ->assertSeeInOrder(['Author w2', 'Author w1']);

        // All time: Author 1 has 120 views vs Author 2 has 30 views
        $this->get(route('rankings.writers', ['period' => 'all']))
            ->assertOk()
            ->assertSeeInOrder(['Author w1', 'Author w2']);

        // Alias route /writes-rankings also returns 200
        $this->get('/writes-rankings?period=all')
            ->assertOk()
            ->assertSee('Top Ranked Writers');
    }
}
