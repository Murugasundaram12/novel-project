<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\GalleryItem;
use App\Models\MediaImage;
use App\Models\Post;
use App\Models\PostFile;
use App\Models\PostQuizQuestion;
use App\Models\PostQuizResult;
use App\Models\SortedListItem;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\GeneralSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class Phase1SecurityAndMediaTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $authorA;
    protected User $authorB;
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

        $this->authorA = User::factory()->create([
            'name' => 'Author A',
            'username' => 'author_a',
            'slug' => 'author-a',
            'role' => User::ROLE_AUTHOR,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->authorB = User::factory()->create([
            'name' => 'Author B',
            'username' => 'author_b',
            'slug' => 'author-b',
            'role' => User::ROLE_AUTHOR,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->reader = User::factory()->create([
            'name' => 'Reader User',
            'username' => 'reader_user',
            'slug' => 'reader-user',
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    public function test_safe_html_formatting_preserved_and_xss_removed_on_create_and_update(): void
    {
        $dirtyHtml = '<h2 style="text-align:center;">Chapter 1</h2>'
            . '<p><strong>Bold</strong> <em>Italic</em> <u>Underline</u></p>'
            . '<ul><li>Item 1</li></ul>'
            . '<table><tbody><tr><td>Cell</td></tr></tbody></table>'
            . '<p><a href="https://example.com" onclick="alert(1)">Safe Link</a></p>'
            . '<p><a href="javascript:alert(2)">Bad JS Link</a></p>'
            . '<img src="https://example.com/pic.jpg" onerror="alert(3)" alt="Pic">'
            . '<script>alert("xss")</script>'
            . '<iframe src="https://evil.example/embed"></iframe>';

        $this->actingAs($this->authorA)
            ->post(route('admin.posts.store'), [
                'post_type' => Post::FORMAT_ARTICLE,
                'title' => 'Formatted Chapter',
                'category_id' => $this->category->id,
                'content' => $dirtyHtml,
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::where('title', 'Formatted Chapter')->firstOrFail();

        $this->assertStringContainsString('Chapter 1', $post->content);
        $this->assertStringContainsString('<strong>Bold</strong>', $post->content);
        $this->assertStringContainsString('<em>Italic</em>', $post->content);
        $this->assertStringContainsString('<u>Underline</u>', $post->content);
        $this->assertStringContainsString('<ul><li>Item 1</li></ul>', $post->content);
        $this->assertStringContainsString('<table>', $post->content);
        $this->assertStringContainsString('https://example.com', $post->content);
        $this->assertStringNotContainsString('<script', $post->content);
        $this->assertStringNotContainsString('onclick', $post->content);
        $this->assertStringNotContainsString('onerror', $post->content);
        $this->assertStringNotContainsString('javascript:', $post->content);
        $this->assertStringNotContainsString('evil.example', $post->content);

        // Update workflow also sanitizes HTML
        $this->actingAs($this->authorA)
            ->put(route('admin.posts.update', $post->id), [
                'title' => 'Formatted Chapter Updated',
                'category_id' => $this->category->id,
                'content' => '<p style="text-align:right;">Updated</p><img src="x" onerror="alert(9)">',
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post->refresh();
        $this->assertStringContainsString('Updated', $post->content);
        $this->assertStringNotContainsString('onerror', $post->content);
    }

    public function test_video_embed_allowlist_and_rejection_of_unsafe_embeds(): void
    {
        // Unsafe embed rejected
        $this->actingAs($this->authorA)
            ->post(route('admin.posts.store'), [
                'post_type' => Post::FORMAT_VIDEO,
                'title' => 'Unsafe Video Post',
                'category_id' => $this->category->id,
                'video_embed_code' => '<iframe src="https://evil.example/video"></iframe><script>alert(1)</script>',
                'status' => 1,
            ])
            ->assertSessionHasErrors(['video_embed_code']);

        // Approved YouTube HTTPS embed accepted
        $this->actingAs($this->authorA)
            ->post(route('admin.posts.store'), [
                'post_type' => Post::FORMAT_VIDEO,
                'title' => 'Approved YouTube Video',
                'category_id' => $this->category->id,
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'video_embed_code' => '<iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" width="560" height="315" allowfullscreen></iframe>',
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::where('title', 'Approved YouTube Video')->firstOrFail();
        $this->assertStringContainsString('https://www.youtube.com/embed/dQw4w9WgXcQ', $post->video_embed_code);

        // Update with unsafe embed is also rejected
        $this->actingAs($this->authorA)
            ->put(route('admin.posts.update', $post->id), [
                'title' => 'Approved YouTube Video',
                'category_id' => $this->category->id,
                'video_embed_code' => '<iframe src="http://insecure.example/embed"></iframe>',
                'status' => 1,
            ])
            ->assertSessionHasErrors(['video_embed_code']);
    }

    public function test_video_and_audio_create_update_and_preserve_existing_media(): void
    {
        $videoFile1 = UploadedFile::fake()->create('intro.mp4', 200, 'video/mp4');
        $this->actingAs($this->authorA)
            ->post(route('admin.posts.store'), [
                'post_type' => Post::FORMAT_VIDEO,
                'title' => 'Video Novel Part 1',
                'category_id' => $this->category->id,
                'video_url' => 'https://vimeo.com/123456',
                'video_file' => $videoFile1,
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $videoPost = Post::where('title', 'Video Novel Part 1')->firstOrFail();
        $firstVideoPath = $videoPost->video_path;
        $this->assertNotNull($firstVideoPath);
        $this->assertFileExists(public_path($firstVideoPath));

        // Update title without uploading a new video file -> existing video_path preserved
        $this->actingAs($this->authorA)
            ->put(route('admin.posts.update', $videoPost->id), [
                'title' => 'Video Novel Part 1 Edited',
                'category_id' => $this->category->id,
                'video_url' => 'https://vimeo.com/654321',
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $videoPost->refresh();
        $this->assertEquals($firstVideoPath, $videoPost->video_path);
        $this->assertEquals('https://vimeo.com/654321', $videoPost->video_url);
        $this->assertFileExists(public_path($firstVideoPath));

        // Replace video_file -> old file removed, new file saved
        $videoFile2 = UploadedFile::fake()->create('chapter2.webm', 250, 'video/webm');
        $this->actingAs($this->authorA)
            ->put(route('admin.posts.update', $videoPost->id), [
                'title' => 'Video Novel Part 1 Replaced',
                'category_id' => $this->category->id,
                'video_file' => $videoFile2,
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $videoPost->refresh();
        $this->assertNotEquals($firstVideoPath, $videoPost->video_path);
        $this->assertFileDoesNotExist(public_path($firstVideoPath));
        $this->assertFileExists(public_path($videoPost->video_path));
        @unlink(public_path($videoPost->video_path));

        // Audio create & update
        $audioFile1 = UploadedFile::fake()->create('ep1.mp3', 150, 'audio/mpeg');
        $this->actingAs($this->authorA)
            ->post(route('admin.posts.store'), [
                'post_type' => Post::FORMAT_AUDIO,
                'title' => 'Audio Novel Ep 1',
                'category_id' => $this->category->id,
                'audio_file' => $audioFile1,
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $audioPost = Post::where('title', 'Audio Novel Ep 1')->firstOrFail();
        $firstAudioPath = $audioPost->audio_path;
        $this->assertNotNull($firstAudioPath);
        $this->assertFileExists(public_path($firstAudioPath));

        // Update without new audio file preserves audio_path
        $this->actingAs($this->authorA)
            ->put(route('admin.posts.update', $audioPost->id), [
                'title' => 'Audio Novel Ep 1 Updated',
                'category_id' => $this->category->id,
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $audioPost->refresh();
        $this->assertEquals($firstAudioPath, $audioPost->audio_path);

        // Replace audio file removes old audio file
        $audioFile2 = UploadedFile::fake()->create('ep1_v2.mp3', 180, 'audio/mpeg');
        $this->actingAs($this->authorA)
            ->put(route('admin.posts.update', $audioPost->id), [
                'title' => 'Audio Novel Ep 1 Replaced',
                'category_id' => $this->category->id,
                'audio_file' => $audioFile2,
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $audioPost->refresh();
        $this->assertNotEquals($firstAudioPath, $audioPost->audio_path);
        $this->assertFileDoesNotExist(public_path($firstAudioPath));
        $this->assertFileExists(public_path($audioPost->audio_path));
        @unlink(public_path($audioPost->audio_path));
    }

    public function test_media_library_ownership_and_admin_permissions(): void
    {
        $mediaA = MediaImage::create([
            'user_id' => $this->authorA->id,
            'file_name' => 'author_a_cover.jpg',
            'file_path' => 'uploads/images/author_a_cover.jpg',
            'file_size' => '12 KB',
        ]);

        $mediaB = MediaImage::create([
            'user_id' => $this->authorB->id,
            'file_name' => 'author_b_cover.jpg',
            'file_path' => 'uploads/images/author_b_cover.jpg',
            'file_size' => '14 KB',
        ]);

        // Author A sees only Author A's media
        $this->actingAs($this->authorA)
            ->getJson(route('admin.media.index'))
            ->assertOk()
            ->assertJsonFragment(['file_name' => 'author_a_cover.jpg'])
            ->assertJsonMissing(['file_name' => 'author_b_cover.jpg']);

        // Author A cannot delete Author B's media
        $this->actingAs($this->authorA)
            ->deleteJson(route('admin.media.destroy', $mediaB->id))
            ->assertStatus(403);
        $this->assertDatabaseHas('media_images', ['id' => $mediaB->id]);

        // Author A can delete own media
        $this->actingAs($this->authorA)
            ->deleteJson(route('admin.media.destroy', $mediaA->id))
            ->assertOk()
            ->assertJson(['success' => true]);
        $this->assertDatabaseMissing('media_images', ['id' => $mediaA->id]);

        // Ordinary reader gets 403
        $this->actingAs($this->reader)
            ->getJson(route('admin.media.index'))
            ->assertStatus(403);

        // Admin sees and can delete any media
        $this->actingAs($this->admin)
            ->getJson(route('admin.media.index'))
            ->assertOk()
            ->assertJsonFragment(['file_name' => 'author_b_cover.jpg']);

        $this->actingAs($this->admin)
            ->deleteJson(route('admin.media.destroy', $mediaB->id))
            ->assertOk();
        $this->assertDatabaseMissing('media_images', ['id' => $mediaB->id]);
    }

    public function test_invalid_post_file_types_rejected_and_safe_attachments_saved(): void
    {
        $badFile = UploadedFile::fake()->create('shell.php', 10, 'application/x-php');

        $this->actingAs($this->authorA)
            ->post(route('admin.posts.store'), [
                'post_type' => Post::FORMAT_ARTICLE,
                'title' => 'Bad Attachment Post',
                'category_id' => $this->category->id,
                'post_files' => [$badFile],
                'status' => 1,
            ])
            ->assertSessionHasErrors(['post_files.0']);

        $goodFile = UploadedFile::fake()->create('my dangerous name.pdf', 50, 'application/pdf');

        $this->actingAs($this->authorA)
            ->post(route('admin.posts.store'), [
                'post_type' => Post::FORMAT_ARTICLE,
                'title' => 'Good Attachment Post',
                'category_id' => $this->category->id,
                'post_files' => [$goodFile],
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::where('title', 'Good Attachment Post')->firstOrFail();
        $attachment = PostFile::where('post_id', $post->id)->firstOrFail();
        $this->assertStringNotContainsString('dangerous', $attachment->file_path);
        $this->assertStringEndsWith('.pdf', $attachment->file_path);
        $this->assertFileExists(public_path($attachment->file_path));
        @unlink(public_path($attachment->file_path));
    }

    public function test_gallery_sorted_list_and_quiz_descriptions_are_sanitized_on_create_and_update(): void
    {
        // 1. Gallery description sanitization
        $this->actingAs($this->authorA)
            ->post(route('admin.posts.store'), [
                'post_type' => Post::FORMAT_GALLERY,
                'title' => 'Sanitized Gallery',
                'category_id' => $this->category->id,
                'gallery_titles' => ['Slide 1'],
                'gallery_descriptions' => ['<p><strong>Safe</strong></p><script>alert(1)</script><img src="x" onerror="alert(2)">'],
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $galleryPost = Post::where('title', 'Sanitized Gallery')->firstOrFail();
        $galleryItem = $galleryPost->galleryItems()->firstOrFail();
        $this->assertStringContainsString('<strong>Safe</strong>', $galleryItem->description);
        $this->assertStringNotContainsString('<script', $galleryItem->description);
        $this->assertStringNotContainsString('onerror', $galleryItem->description);

        // Update gallery item
        $this->actingAs($this->authorA)
            ->put(route('admin.posts.update', $galleryPost->id), [
                'title' => 'Sanitized Gallery',
                'category_id' => $this->category->id,
                'gallery_titles' => ['Slide 1 Updated'],
                'gallery_descriptions' => ['<p><em>Updated</em></p><iframe src="https://evil.example/x"></iframe>'],
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $galleryItem = $galleryPost->galleryItems()->firstOrFail();
        $this->assertStringContainsString('<em>Updated</em>', $galleryItem->description);
        $this->assertStringNotContainsString('evil.example', $galleryItem->description);

        // 2. Sorted list content sanitization
        $this->actingAs($this->authorA)
            ->post(route('admin.posts.store'), [
                'post_type' => Post::FORMAT_SORTED_LIST,
                'title' => 'Sanitized List',
                'category_id' => $this->category->id,
                'list_titles' => ['Item 1'],
                'list_contents' => ['<ul><li>One</li></ul><a href="javascript:alert(1)">Bad</a>'],
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $listPost = Post::where('title', 'Sanitized List')->firstOrFail();
        $listItem = $listPost->sortedListItems()->firstOrFail();
        $this->assertStringContainsString('<ul><li>One</li></ul>', $listItem->content);
        $this->assertStringNotContainsString('javascript:', $listItem->content);

        // 3. Quiz question & result descriptions sanitization
        $this->actingAs($this->authorA)
            ->post(route('admin.posts.store'), [
                'post_type' => Post::FORMAT_TRIVIA_QUIZ,
                'title' => 'Sanitized Quiz',
                'category_id' => $this->category->id,
                'quiz_result_titles' => ['Winner'],
                'quiz_result_descriptions' => ['<p><b>Great!</b></p><script>alert(1)</script>'],
                'quiz_result_min' => [0],
                'quiz_result_max' => [5],
                'quiz_questions' => ['Q1'],
                'quiz_question_descriptions' => ['<p>Hint</p><img src="x" onerror="alert(3)">'],
                'quiz_answers' => [['Yes', 'No']],
                'quiz_correct_answers' => [0],
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $quizPost = Post::where('title', 'Sanitized Quiz')->firstOrFail();
        $qRes = $quizPost->quizResults()->firstOrFail();
        $qQues = $quizPost->quizQuestions()->firstOrFail();
        $this->assertStringContainsString('<b>Great!</b>', $qRes->description);
        $this->assertStringNotContainsString('<script', $qRes->description);
        $this->assertStringContainsString('<p>Hint</p>', $qQues->description);
        $this->assertStringNotContainsString('onerror', $qQues->description);
    }

    public function test_legacy_sanitize_command_dry_run_and_force_update(): void
    {
        $post = Post::create([
            'title' => 'Legacy Post',
            'title_slug' => 'legacy-post',
            'category_id' => $this->category->id,
            'user_id' => $this->authorA->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'content' => '<p><strong>Legacy</strong></p><script>alert(1)</script>',
            'status' => 1,
            'visibility' => 1,
        ]);

        $gallery = GalleryItem::create([
            'post_id' => $post->id,
            'title' => 'Legacy Slide',
            'description' => '<p>Slide</p><img src="x" onerror="alert(2)">',
            'image_path' => 'images/cards/card-01.jpg',
            'item_order' => 1,
        ]);

        $list = SortedListItem::create([
            'post_id' => $post->id,
            'title' => 'Legacy List',
            'content' => '<p>List</p><a href="javascript:alert(3)">Link</a>',
            'image_path' => 'images/cards/card-01.jpg',
            'item_order' => 1,
        ]);

        $question = PostQuizQuestion::create([
            'post_id' => $post->id,
            'question' => 'Legacy Q',
            'description' => '<p>Q</p><script>alert(4)</script>',
            'question_order' => 1,
        ]);

        $result = PostQuizResult::create([
            'post_id' => $post->id,
            'result_title' => 'Legacy R',
            'description' => '<p>R</p><iframe src="https://evil.example/r"></iframe>',
            'min_correct_count' => 0,
            'max_correct_count' => 1,
            'result_order' => 1,
        ]);

        // Dry-run reports 5 records and does not modify DB
        $this->artisan('posts:sanitize-content --dry-run')
            ->expectsOutputToContain('Total records requiring sanitization: 5')
            ->assertExitCode(0);

        $post->refresh();
        $this->assertStringContainsString('<script>', $post->content);

        // Apply with --force updates all 5 records cleanly
        $this->artisan('posts:sanitize-content --force')
            ->expectsOutputToContain('Updated 5 record(s).')
            ->assertExitCode(0);

        $post->refresh();
        $gallery->refresh();
        $list->refresh();
        $question->refresh();
        $result->refresh();

        $this->assertStringContainsString('<strong>Legacy</strong>', $post->content);
        $this->assertStringNotContainsString('<script', $post->content);
        $this->assertStringNotContainsString('onerror', $gallery->description);
        $this->assertStringNotContainsString('javascript:', $list->content);
        $this->assertStringNotContainsString('<script', $question->description);
        $this->assertStringNotContainsString('evil.example', $result->description);
    }

    public function test_failed_video_replacement_preserves_existing_video_and_unauthorized_media_upload_blocked(): void
    {
        $validVideo = UploadedFile::fake()->create('orig.mp4', 150, 'video/mp4');
        $this->actingAs($this->authorA)
            ->post(route('admin.posts.store'), [
                'post_type' => Post::FORMAT_VIDEO,
                'title' => 'Original Video',
                'category_id' => $this->category->id,
                'video_file' => $validVideo,
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::where('title', 'Original Video')->firstOrFail();
        $originalPath = $post->video_path;
        $this->assertFileExists(public_path($originalPath));

        // Attempt replacement with an invalid PHP file -> rejected, original video preserved
        $badReplacement = UploadedFile::fake()->create('hack.php', 50, 'application/x-php');
        $this->actingAs($this->authorA)
            ->put(route('admin.posts.update', $post->id), [
                'title' => 'Original Video',
                'category_id' => $this->category->id,
                'video_file' => $badReplacement,
                'status' => 1,
            ])
            ->assertSessionHasErrors(['video_file']);

        $post->refresh();
        $this->assertEquals($originalPath, $post->video_path);
        $this->assertFileExists(public_path($originalPath));
        @unlink(public_path($originalPath));

        // Unauthorized reader cannot upload media
        $img = UploadedFile::fake()->image('pic.jpg');
        $this->actingAs($this->reader)
            ->postJson(route('admin.media.store'), ['file' => $img])
            ->assertStatus(403);
    }
}
