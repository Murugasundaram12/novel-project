<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Competition;
use App\Models\CompetitionEntry;
use App\Models\CompetitionReview;
use App\Models\Discussion;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase5HomepageAndProfileStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_live_competitions_rankings_reviews_discussions_and_stories(): void
    {
        $author = User::create([
            'username' => 'home_writer',
            'name' => 'Home Writer',
            'email' => 'homewriter@example.com',
            'password' => bcrypt('password'),
            'role' => 'author',
            'status' => 1,
            'slug' => 'home-writer',
        ]);

        $category = Category::create([
            'lang_id' => 1,
            'name' => 'Fantasy',
            'name_slug' => 'fantasy',
            'parent_id' => 0,
            'show_on_menu' => 1,
        ]);

        $compStory = Post::create([
            'lang_id' => 1,
            'title' => 'Homepage Competition Novel',
            'title_slug' => 'homepage-competition-novel',
            'category_id' => $category->id,
            'user_id' => $author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'content' => '<p>Story</p>',
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'date_published' => now(),
        ]);
        $compStory->forceFill(['pageviews' => 250])->save();

        $regularStory = Post::create([
            'lang_id' => 1,
            'title' => 'Homepage Regular Novel',
            'title_slug' => 'homepage-regular-novel',
            'category_id' => $category->id,
            'user_id' => $author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'content' => '<p>Regular</p>',
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'date_published' => now(),
        ]);
        $regularStory->forceFill(['pageviews' => 120])->save();

        $competition = Competition::create([
            'title' => 'Homepage Live Contest',
            'slug' => 'homepage-live-contest',
            'badge_text' => 'FANTASY',
            'prize_pool' => '₹5,000',
            'status' => 'live',
            'created_by' => $author->id,
        ]);

        CompetitionEntry::create([
            'competition_id' => $competition->id,
            'post_id' => $compStory->id,
            'user_id' => $author->id,
            'status' => 'approved',
        ]);

        CompetitionReview::create([
            'competition_id' => $competition->id,
            'user_id' => $author->id,
            'rating' => 5,
            'review_text' => 'Awesome homepage contest!',
            'status' => 'approved',
        ]);

        Discussion::create([
            'competition_id' => $competition->id,
            'user_id' => $author->id,
            'title' => 'Homepage Discussion Topic',
            'slug' => 'homepage-discussion-topic',
            'body' => 'Let us discuss!',
            'status' => 'open',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Live Competitions')
            ->assertSee('Homepage Live Contest')
            ->assertSee('Story Rankings')
            ->assertSee('Top Ranked Writers')
            ->assertSee('Competition Reviews')
            ->assertSee('Awesome homepage contest!')
            ->assertSee('Discussions')
            ->assertSee('Homepage Discussion Topic')
            ->assertSee('Regular Stories')
            ->assertSee('Homepage Regular Novel')
            ->assertSee('Competition Stories')
            ->assertSee('Homepage Competition Novel');
    }

    public function test_author_profile_displays_lifetime_stats_bar(): void
    {
        $author = User::create([
            'username' => 'stats_author',
            'name' => 'Stats Author',
            'email' => 'stats@example.com',
            'password' => bcrypt('password'),
            'role' => 'author',
            'status' => 1,
            'slug' => 'stats-author',
        ]);

        $category = Category::create([
            'lang_id' => 1,
            'name' => 'Drama',
            'name_slug' => 'drama',
            'parent_id' => 0,
            'show_on_menu' => 1,
        ]);

        $statsNovel = Post::create([
            'lang_id' => 1,
            'title' => 'Stats Novel',
            'title_slug' => 'stats-novel',
            'category_id' => $category->id,
            'user_id' => $author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'content' => '<p>Body</p>',
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'date_published' => now(),
        ]);
        $statsNovel->forceFill(['pageviews' => 450])->save();

        $this->get(route('frontend.author.profile', 'stats-author'))
            ->assertOk()
            ->assertSee('Total Views')
            ->assertSee('450')
            ->assertSee('Avg. Rating')
            ->assertSee('Reactions')
            ->assertSee('Comments');
    }
}
