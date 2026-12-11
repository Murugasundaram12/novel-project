<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Competition;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\GeneralSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PreDeploymentSeoFixesTest extends TestCase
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

        $this->category = Category::where('parent_id', 0)->where('show_on_menu', 1)->first();
        $this->author = User::create([
            'name' => 'SEO Verified Author',
            'username' => 'seo_author',
            'slug' => 'seo-verified-author',
            'email' => 'seo_author@example.test',
            'about_me' => 'Renowned Tamil historical novelist.',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_AUTHOR,
            'status' => 1,
        ]);

        Cache::forget('sitemap_xml_v1');
    }

    public function test_sitemap_xml_is_valid_xml_and_excludes_non_public_content(): void
    {
        $publicPost = Post::create([
            'title' => 'Public Sitemap Story',
            'title_slug' => 'public-sitemap-story',
            'summary' => 'Public story summary for OpenGraph and sitemap.',
            'post_type' => 'article',
            'content' => '<p>Public content</p>',
            'category_id' => $this->category->id,
            'user_id' => $this->author->id,
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'need_auth' => 0,
            'date_published' => now()->subDay(),
        ]);

        $draftPost = Post::create([
            'title' => 'Draft Hidden Story',
            'title_slug' => 'draft-hidden-story',
            'post_type' => 'article',
            'content' => '<p>Draft</p>',
            'category_id' => $this->category->id,
            'user_id' => $this->author->id,
            'status' => 0,
            'visibility' => 1,
            'is_scheduled' => 0,
            'need_auth' => 0,
        ]);

        $invisiblePost = Post::create([
            'title' => 'Visibility Off Story',
            'title_slug' => 'visibility-off-story',
            'post_type' => 'article',
            'content' => '<p>Hidden</p>',
            'category_id' => $this->category->id,
            'user_id' => $this->author->id,
            'status' => 1,
            'visibility' => 0,
            'is_scheduled' => 0,
            'need_auth' => 0,
        ]);

        $scheduledPost = Post::create([
            'title' => 'Future Scheduled Story',
            'title_slug' => 'future-scheduled-story',
            'post_type' => 'article',
            'content' => '<p>Future</p>',
            'category_id' => $this->category->id,
            'user_id' => $this->author->id,
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 1,
            'need_auth' => 0,
            'date_published' => now()->addDays(5),
        ]);

        $authOnlyPost = Post::create([
            'title' => 'Members Only Story',
            'title_slug' => 'members-only-story',
            'post_type' => 'article',
            'content' => '<p>Members only</p>',
            'category_id' => $this->category->id,
            'user_id' => $this->author->id,
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'need_auth' => 1,
        ]);

        $resp = $this->get('/sitemap.xml');
        $resp->assertStatus(200);
        $this->assertStringContainsString('application/xml', (string) $resp->headers->get('Content-Type'));

        $xml = simplexml_load_string($resp->getContent());
        $this->assertNotFalse($xml, 'Sitemap output must be valid XML.');

        $content = $resp->getContent();
        $this->assertStringContainsString('/post/' . $publicPost->title_slug, $content);
        $this->assertStringContainsString('/' . $this->category->name_slug . '<', $content);
        $this->assertStringContainsString('/profile/seo-verified-author', $content);

        $this->assertStringNotContainsString($draftPost->title_slug, $content);
        $this->assertStringNotContainsString($invisiblePost->title_slug, $content);
        $this->assertStringNotContainsString($scheduledPost->title_slug, $content);
        $this->assertStringNotContainsString($authOnlyPost->title_slug, $content);
    }

    public function test_robots_txt_allows_public_and_blocks_admin(): void
    {
        $robotsPath = public_path('robots.txt');
        $this->assertFileExists($robotsPath);
        $robots = file_get_contents($robotsPath);

        $this->assertStringContainsString('Allow: /', $robots);
        $this->assertStringContainsString('Disallow: /admin', $robots);
        $this->assertStringContainsString('Sitemap: /sitemap.xml', $robots);
    }

    public function test_canonical_and_opengraph_tags_render_on_homepage_story_category_and_author(): void
    {
        $post = Post::create([
            'title' => 'OG Tag Test Novel',
            'title_slug' => 'og-tag-test-novel',
            'summary' => 'Custom OpenGraph summary for the novel.',
            'post_type' => 'article',
            'content' => '<p>Story body</p>',
            'category_id' => $this->category->id,
            'user_id' => $this->author->id,
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'need_auth' => 0,
            'date_published' => now()->subDay(),
        ]);

        $home = $this->get('/');
        $home->assertStatus(200)
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('<meta property="og:title"', false)
            ->assertSee('<meta property="og:type" content="website">', false);

        $story = $this->get(route('frontend.post.show', $post->title_slug));
        $story->assertStatus(200)
            ->assertSee('<link rel="canonical" href="' . route('frontend.post.show', $post->title_slug) . '">', false)
            ->assertSee('<meta property="og:title" content="OG Tag Test Novel', false)
            ->assertSee('<meta property="og:type" content="article">', false);

        $cat = $this->get(route('frontend.category', $this->category->name_slug));
        $cat->assertStatus(200)
            ->assertSee('<link rel="canonical" href="' . route('frontend.category', $this->category->name_slug) . '">', false)
            ->assertSee('<meta property="og:title"', false);

        $author = $this->get(route('frontend.author.profile', 'seo-verified-author'));
        $author->assertStatus(200)
            ->assertSee('<link rel="canonical" href="' . route('frontend.author.profile', 'seo-verified-author') . '">', false)
            ->assertSee('<meta property="og:type" content="profile">', false);
    }
}
