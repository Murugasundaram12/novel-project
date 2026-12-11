<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Competition;
use App\Models\CompetitionEntry;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\GeneralSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HomePageReferenceSectionsTest extends TestCase
{
    use RefreshDatabase;

    protected User $author;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AdminUserSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(GeneralSettingsSeeder::class);

        $this->category = Category::where('parent_id', 0)->first();
        $this->author = User::create([
            'name' => 'Reference Author',
            'username' => 'ref_author',
            'slug' => 'ref-author',
            'email' => 'ref_author@example.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_AUTHOR,
            'status' => 1,
        ]);

        Cache::forget('home_platform_stats_v1');
        Cache::forget('home_highlights_v1');
    }

    public function test_homepage_renders_all_14_reference_sections_and_footer(): void
    {
        $regularPost = Post::create([
            'title' => 'Regular Reference Story',
            'title_slug' => 'regular-reference-story',
            'post_type' => 'article',
            'content' => '<p>Regular story content</p>',
            'category_id' => $this->category->id,
            'user_id' => $this->author->id,
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'pageviews' => 120,
            'date_published' => now()->subDay(),
        ]);

        $compPost = Post::create([
            'title' => 'Winning Competition Novel',
            'title_slug' => 'winning-competition-novel',
            'post_type' => 'article',
            'content' => '<p>Competition story content</p>',
            'category_id' => $this->category->id,
            'user_id' => $this->author->id,
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'pageviews' => 540,
            'date_published' => now(),
        ]);

        $competition = Competition::create([
            'title' => 'Reference Novel Contest 2026',
            'slug' => 'reference-novel-contest-2026',
            'description' => 'Contest description',
            'status' => 'live',
            'prize_pool' => 'Rs. 10,000',
            'category_id' => $this->category->id,
        ]);

        CompetitionEntry::create([
            'competition_id' => $competition->id,
            'post_id' => $compPost->id,
            'user_id' => $this->author->id,
            'status' => 'approved',
            'is_disqualified' => false,
            'is_winner' => true,
            'winner_rank' => 1,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);

        $response->assertSee('Live Competitions', false);
        $response->assertSee('Competition Winners', false);
        $response->assertSee('Rank #1', false);
        $response->assertSee('Winning Competition Novel', false);
        $response->assertSee('Story Rankings', false);
        $response->assertSee('Top Ranked Writers', false);
        $response->assertSee('Tamil Novels Hub Stats', false);
        $response->assertSee('Highlights', false);
        $response->assertSee('Writing Streak King', false);
        $response->assertSee('Fastest Growing Story', false);
        $response->assertSee('Meet Our Writers', false);
        $response->assertSee('Trending Stories', false);
        $response->assertSee('Trending Today', false);
        $response->assertSee('Hot This Week', false);
        $response->assertSee('Most Visited', false);
        $response->assertSee('New Releases', false);
        $response->assertSee('Competition Reviews', false);
        $response->assertSee('Discussions', false);
        $response->assertSee('Regular Stories', false);
        $response->assertSee('Regular Reference Story', false);
        $response->assertSee('Competition Stories', false);
        $response->assertSee('Genres', false);
        $response->assertSee('id="footer-newsletter-form"', false);
        $response->assertSee('Contact Us', false);
        $response->assertSee('Tamil Novels Hub. All rights reserved.', false);
    }
}
