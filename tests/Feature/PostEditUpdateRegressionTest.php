<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\GalleryItem;
use App\Models\Post;
use App\Models\PostFile;
use App\Models\PostImage;
use App\Models\PostQuizAnswer;
use App\Models\PostQuizQuestion;
use App\Models\PostQuizResult;
use App\Models\SortedListItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PostEditUpdateRegressionTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $authorA;
    protected User $authorB;
    protected Category $cat1;
    protected Category $sub1;
    protected Category $cat2;
    protected Category $sub2;

    /** @var array<int, string> */
    protected array $cleanupPaths = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => 1,
        ]);

        $this->authorA = User::factory()->create([
            'role' => User::ROLE_AUTHOR,
            'status' => 1,
        ]);

        $this->authorB = User::factory()->create([
            'role' => User::ROLE_AUTHOR,
            'status' => 1,
        ]);

        $this->cat1 = Category::create([
            'lang_id' => 1,
            'name' => 'Historical',
            'name_slug' => 'historical',
            'parent_id' => 0,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);

        $this->sub1 = Category::create([
            'lang_id' => 1,
            'name' => 'Chola',
            'name_slug' => 'chola',
            'parent_id' => $this->cat1->id,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);

        $this->cat2 = Category::create([
            'lang_id' => 2,
            'name' => 'Romance',
            'name_slug' => 'romance',
            'parent_id' => 0,
            'category_order' => 2,
            'show_on_menu' => 1,
        ]);

        $this->sub2 = Category::create([
            'lang_id' => 2,
            'name' => 'Modern Love',
            'name_slug' => 'modern-love',
            'parent_id' => $this->cat2->id,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);
    }

    protected function tearDown(): void
    {
        foreach ($this->cleanupPaths as $relativePath) {
            $full = public_path($relativePath);
            if (is_file($full)) {
                @unlink($full);
            }
        }

        parent::tearDown();
    }

    protected function trackFile(?string $relativePath): void
    {
        if ($relativePath && str_starts_with($relativePath, 'uploads/')) {
            $this->cleanupPaths[] = $relativePath;
        }
    }

    public function test_article_common_fields_booleans_and_publishing_persist_and_reload(): void
    {
        $post = Post::create([
            'lang_id' => 1,
            'title' => 'Initial Article Title',
            'title_slug' => 'initial-article-title',
            'summary' => 'Initial summary',
            'keywords' => 'init, key',
            'category_id' => $this->cat1->id,
            'subcategory_id' => $this->sub1->id,
            'user_id' => $this->authorA->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'content' => '<p>Initial body</p>',
            'optional_url' => 'https://example.com/old',
            'image_description' => 'Old caption',
            'visibility' => 1,
            'show_right_column' => 1,
            'is_featured' => 1,
            'is_breaking' => 1,
            'is_slider' => 1,
            'is_recommended' => 1,
            'need_auth' => 1,
            'is_scheduled' => 1,
            'status' => 1,
            'date_published' => '2026-12-01 10:00:00',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.posts.edit', $post->id))
            ->assertOk()
            ->assertSee('Initial Article Title')
            ->assertSee('2026-12-01T10:00');

        // Update all fields and uncheck all optional booleans
        $this->actingAs($this->admin)
            ->put(route('admin.posts.update', $post->id), [
                'title' => 'Updated Article Title',
                'title_slug' => 'updated-article-title',
                'summary' => 'Updated summary text',
                'keywords' => 'updated, keywords',
                'content' => '<p>Updated body content</p>',
                'tags' => 'drama, serial',
                'optional_url' => 'https://example.com/new',
                'image_description' => 'New caption',
                'lang_id' => 2,
                'category_id' => $this->cat2->id,
                'subcategory_id' => $this->sub2->id,
                'user_id' => $this->authorB->id,
                'visibility' => 0,
                'show_right_column' => 0,
                'date_published' => '2026-12-05T14:30',
                'status' => 0,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post->refresh();
        $this->assertSame('Updated Article Title', $post->title);
        $this->assertSame('updated-article-title', $post->title_slug);
        $this->assertSame('Updated summary text', $post->summary);
        $this->assertSame('updated, keywords', $post->keywords);
        $this->assertStringContainsString('Updated body content', $post->content);
        $this->assertSame('https://example.com/new', $post->optional_url);
        $this->assertSame('New caption', $post->image_description);
        $this->assertSame(2, (int) $post->lang_id);
        $this->assertSame($this->cat2->id, (int) $post->category_id);
        $this->assertSame($this->sub2->id, (int) $post->subcategory_id);
        $this->assertSame($this->authorB->id, (int) $post->user_id);
        $this->assertFalse((bool) $post->visibility);
        $this->assertFalse((bool) $post->show_right_column);
        $this->assertFalse((bool) $post->is_featured);
        $this->assertFalse((bool) $post->is_breaking);
        $this->assertFalse((bool) $post->is_slider);
        $this->assertFalse((bool) $post->is_recommended);
        $this->assertFalse((bool) $post->need_auth);
        $this->assertFalse((bool) $post->is_scheduled);
        $this->assertSame(0, (int) $post->status);
        $this->assertSame('2026-12-05 14:30:00', $post->date_published->format('Y-m-d H:i:s'));

        $this->actingAs($this->admin)
            ->get(route('admin.posts.edit', $post->id))
            ->assertOk()
            ->assertSee('Updated Article Title')
            ->assertSee('2026-12-05T14:30')
            ->assertSee('drama, serial');
    }

    public function test_main_image_replacement_url_priority_and_removal_plus_additional_images_and_files(): void
    {
        $post = Post::create([
            'lang_id' => 1,
            'title' => 'Media Test Post',
            'title_slug' => 'media-test-post',
            'category_id' => $this->cat1->id,
            'user_id' => $this->admin->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
        ]);

        // 1. Upload initial main image, additional image, and downloadable file
        $img1 = UploadedFile::fake()->image('cover1.jpg', 600, 400);
        $add1 = UploadedFile::fake()->image('extra1.png', 300, 300);
        $file1 = UploadedFile::fake()->create('chapter1.pdf', 100, 'application/pdf');

        $this->actingAs($this->admin)
            ->put(route('admin.posts.update', $post->id), [
                'title' => 'Media Test Post',
                'main_image' => $img1,
                'additional_images' => [$add1],
                'post_files' => [$file1],
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post->refresh();
        $firstMain = $post->image_default;
        $this->assertNotEmpty($firstMain);
        $this->assertFileExists(public_path($firstMain));
        $this->trackFile($firstMain);

        $addImgModel = $post->additionalImages()->first();
        $fileModel = $post->files()->first();
        $this->assertNotNull($addImgModel);
        $this->assertNotNull($fileModel);
        $this->trackFile($addImgModel->image_path);
        $this->trackFile($fileModel->file_path);

        // 2. Replace main image with URL -> clears local image_default and Edit shows URL
        $this->actingAs($this->admin)
            ->put(route('admin.posts.update', $post->id), [
                'title' => 'Media Test Post',
                'image_url' => 'https://cdn.example.com/custom-cover.jpg',
                'remove_additional_images' => [$addImgModel->id],
                'remove_post_files' => [$fileModel->id],
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post->refresh();
        $this->assertNull($post->image_default);
        $this->assertSame('https://cdn.example.com/custom-cover.jpg', $post->image_url);
        $this->assertFileDoesNotExist(public_path($firstMain));
        $this->assertCount(0, $post->additionalImages);
        $this->assertCount(0, $post->files);

        $this->actingAs($this->admin)
            ->get(route('admin.posts.edit', $post->id))
            ->assertOk()
            ->assertSee('https://cdn.example.com/custom-cover.jpg');

        // 3. Explicit remove_main_image clears image_url and image_*
        $this->actingAs($this->admin)
            ->put(route('admin.posts.update', $post->id), [
                'title' => 'Media Test Post',
                'remove_main_image' => 1,
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post->refresh();
        $this->assertNull($post->image_default);
        $this->assertNull($post->getRawOriginal('image_url'));
    }

    public function test_gallery_and_sorted_list_update_show_item_numbers_and_new_items(): void
    {
        $galleryPost = Post::create([
            'lang_id' => 1,
            'title' => 'Gallery Edit Test',
            'title_slug' => 'gallery-edit-test',
            'category_id' => $this->cat1->id,
            'user_id' => $this->admin->id,
            'post_type' => Post::FORMAT_GALLERY,
            'show_item_numbers' => 1,
            'status' => 1,
            'visibility' => 1,
        ]);

        GalleryItem::create([
            'post_id' => $galleryPost->id,
            'title' => 'Old Slide',
            'description' => '<p>Old slide desc</p>',
            'image_path' => 'uploads/posts/gallery/existing.jpg',
            'item_order' => 1,
        ]);

        // Uncheck show_item_numbers, keep item 1 with cleared image, add item 2 with description
        $this->actingAs($this->admin)
            ->put(route('admin.posts.update', $galleryPost->id), [
                'title' => 'Gallery Edit Test Updated',
                'gallery_orders' => [1, 2],
                'gallery_titles' => ['Updated Slide 1', 'New Slide 2'],
                'gallery_existing_images' => ['', ''],
                'gallery_image_urls' => ['', ''],
                'gallery_image_descriptions' => ['Cap 1', 'Cap 2'],
                'gallery_descriptions' => ['<p>Updated desc 1</p>', '<p>Brand new desc 2</p>'],
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $galleryPost->refresh();
        $this->assertFalse((bool) $galleryPost->show_item_numbers);
        $items = $galleryPost->galleryItems()->get();
        $this->assertCount(2, $items);
        $this->assertSame('Updated Slide 1', $items[0]->title);
        $this->assertSame('', $items[0]->image_path);
        $this->assertSame('New Slide 2', $items[1]->title);
        $this->assertStringContainsString('Brand new desc 2', $items[1]->description);

        $sortedPost = Post::create([
            'lang_id' => 1,
            'title' => 'Sorted List Test',
            'title_slug' => 'sorted-list-test',
            'category_id' => $this->cat1->id,
            'user_id' => $this->admin->id,
            'post_type' => Post::FORMAT_SORTED_LIST,
            'show_item_numbers' => 0,
            'status' => 1,
            'visibility' => 1,
        ]);

        SortedListItem::create([
            'post_id' => $sortedPost->id,
            'title' => 'Item 1',
            'content' => '<p>Body 1</p>',
            'item_order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.posts.update', $sortedPost->id), [
                'title' => 'Sorted List Updated',
                'show_item_numbers' => 1,
                'list_orders' => [1],
                'list_titles' => ['Item 1 Edited'],
                'list_existing_images' => [''],
                'list_image_urls' => [''],
                'list_contents' => ['<p>Body 1 Edited</p>'],
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $sortedPost->refresh();
        $this->assertTrue((bool) $sortedPost->show_item_numbers);
        $this->assertSame('Item 1 Edited', $sortedPost->sortedListItems->first()->title);
        $this->assertNull($sortedPost->sortedListItems->first()->image_path);
    }

    public function test_video_and_audio_upload_removal_and_frontend_video_rendering(): void
    {
        $videoPost = Post::create([
            'lang_id' => 1,
            'title' => 'Video Post Test',
            'title_slug' => 'video-post-test',
            'category_id' => $this->cat1->id,
            'user_id' => $this->admin->id,
            'post_type' => Post::FORMAT_VIDEO,
            'status' => 1,
            'visibility' => 1,
            'date_published' => now()->subMinute(),
        ]);

        $videoFile = UploadedFile::fake()->create('clip.mp4', 200, 'video/mp4');
        $this->actingAs($this->admin)
            ->put(route('admin.posts.update', $videoPost->id), [
                'title' => 'Video Post Test',
                'video_file' => $videoFile,
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $videoPost->refresh();
        $savedVideo = $videoPost->video_path;
        $this->assertNotEmpty($savedVideo);
        $this->trackFile($savedVideo);

        // Frontend renders uploaded video_path
        $this->get(route('frontend.post.show', $videoPost->title_slug))
            ->assertOk()
            ->assertSee('<video controls', false)
            ->assertSee($savedVideo, false);

        // Remove video file
        $this->actingAs($this->admin)
            ->put(route('admin.posts.update', $videoPost->id), [
                'title' => 'Video Post Test',
                'remove_video_file' => 1,
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $videoPost->refresh();
        $this->assertNull($videoPost->video_path);
        $this->assertFileDoesNotExist(public_path($savedVideo));

        // Audio upload & removal
        $audioPost = Post::create([
            'lang_id' => 1,
            'title' => 'Audio Post Test',
            'title_slug' => 'audio-post-test',
            'category_id' => $this->cat1->id,
            'user_id' => $this->admin->id,
            'post_type' => Post::FORMAT_AUDIO,
            'status' => 1,
            'visibility' => 1,
        ]);

        $audioFile = UploadedFile::fake()->create('episode.mp3', 150, 'audio/mpeg');
        $this->actingAs($this->admin)
            ->put(route('admin.posts.update', $audioPost->id), [
                'title' => 'Audio Post Test',
                'audio_file' => $audioFile,
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $audioPost->refresh();
        $savedAudio = $audioPost->audio_path;
        $this->assertNotEmpty($savedAudio);
        $this->trackFile($savedAudio);

        $this->actingAs($this->admin)
            ->put(route('admin.posts.update', $audioPost->id), [
                'title' => 'Audio Post Test',
                'remove_audio_file' => 1,
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $audioPost->refresh();
        $this->assertNull($audioPost->audio_path);
        $this->assertFileDoesNotExist(public_path($savedAudio));
    }

    public function test_trivia_quiz_preserves_existing_images_and_correct_answer_after_edit(): void
    {
        $quiz = Post::create([
            'lang_id' => 1,
            'title' => 'Trivia Quiz Edit',
            'title_slug' => 'trivia-quiz-edit',
            'category_id' => $this->cat1->id,
            'user_id' => $this->admin->id,
            'post_type' => Post::FORMAT_TRIVIA_QUIZ,
            'status' => 1,
            'visibility' => 1,
        ]);

        $q = PostQuizQuestion::create([
            'post_id' => $quiz->id,
            'question' => 'Old Q1',
            'image_path' => 'uploads/posts/quiz/questions/q1.jpg',
            'answer_format' => 'small_boxes',
            'question_order' => 1,
        ]);

        PostQuizAnswer::create([
            'question_id' => $q->id,
            'post_id' => $quiz->id,
            'answer_text' => 'Wrong A',
            'image_path' => 'uploads/posts/quiz/answers/a1.jpg',
            'is_correct' => 0,
        ]);
        PostQuizAnswer::create([
            'question_id' => $q->id,
            'post_id' => $quiz->id,
            'answer_text' => 'Right B',
            'image_path' => 'uploads/posts/quiz/answers/a2.jpg',
            'is_correct' => 1,
        ]);

        PostQuizResult::create([
            'post_id' => $quiz->id,
            'result_title' => 'Winner',
            'image_path' => 'uploads/posts/quiz/results/r1.jpg',
            'min_correct_count' => 1,
            'max_correct_count' => 1,
            'result_order' => 1,
        ]);

        // Update text without re-uploading images
        $this->actingAs($this->admin)
            ->put(route('admin.posts.update', $quiz->id), [
                'title' => 'Trivia Quiz Edit Updated',
                'quiz_questions' => ['Updated Q1'],
                'quiz_question_orders' => [1],
                'quiz_question_formats' => ['small_boxes'],
                'quiz_question_existing_images' => ['uploads/posts/quiz/questions/q1.jpg'],
                'quiz_question_image_urls' => [''],
                'quiz_answers' => [
                    ['Updated Wrong A', 'Updated Right B'],
                ],
                'quiz_answer_existing_images' => [
                    ['uploads/posts/quiz/answers/a1.jpg', 'uploads/posts/quiz/answers/a2.jpg'],
                ],
                'quiz_answer_image_urls' => [
                    ['', ''],
                ],
                'quiz_correct_answers' => [1],
                'quiz_result_titles' => ['Updated Winner'],
                'quiz_result_existing_images' => ['uploads/posts/quiz/results/r1.jpg'],
                'quiz_result_image_urls' => [''],
                'quiz_result_min' => [1],
                'quiz_result_max' => [1],
                'quiz_result_orders' => [1],
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $quiz->refresh();
        $newQ = $quiz->quizQuestions()->with('answers')->first();
        $newRes = $quiz->quizResults()->first();

        $this->assertSame('uploads/posts/quiz/questions/q1.jpg', $newQ->image_path);
        $this->assertSame('uploads/posts/quiz/answers/a1.jpg', $newQ->answers[0]->image_path);
        $this->assertSame('uploads/posts/quiz/answers/a2.jpg', $newQ->answers[1]->image_path);
        $this->assertSame(0, (int) $newQ->answers[0]->is_correct);
        $this->assertSame(1, (int) $newQ->answers[1]->is_correct);
        $this->assertSame('uploads/posts/quiz/results/r1.jpg', $newRes->image_path);
    }

    public function test_personality_quiz_assigns_answers_to_recreated_result_ids_and_preserves_images(): void
    {
        $quiz = Post::create([
            'lang_id' => 1,
            'title' => 'Personality Quiz Edit',
            'title_slug' => 'personality-quiz-edit',
            'category_id' => $this->cat1->id,
            'user_id' => $this->admin->id,
            'post_type' => Post::FORMAT_PERSONALITY_QUIZ,
            'status' => 1,
            'visibility' => 1,
        ]);

        $r1 = PostQuizResult::create([
            'post_id' => $quiz->id,
            'result_title' => 'Adventurer',
            'image_path' => 'uploads/posts/quiz/results/adv.jpg',
            'result_order' => 1,
        ]);
        $r2 = PostQuizResult::create([
            'post_id' => $quiz->id,
            'result_title' => 'Thinker',
            'image_path' => 'uploads/posts/quiz/results/thk.jpg',
            'result_order' => 2,
        ]);

        $q = PostQuizQuestion::create([
            'post_id' => $quiz->id,
            'question' => 'Weekend plan?',
            'answer_format' => 'text',
            'question_order' => 1,
        ]);

        PostQuizAnswer::create([
            'question_id' => $q->id,
            'post_id' => $quiz->id,
            'answer_text' => 'Travel',
            'assigned_result_id' => $r1->id,
        ]);
        PostQuizAnswer::create([
            'question_id' => $q->id,
            'post_id' => $quiz->id,
            'answer_text' => 'Read',
            'assigned_result_id' => $r2->id,
        ]);

        // Edit page renders index-based option values (0, 1) and selects the right result
        $this->actingAs($this->admin)
            ->get(route('admin.posts.edit', $quiz->id))
            ->assertOk()
            ->assertSee('<option value="0" selected># 1 - Adventurer</option>', false)
            ->assertSee('<option value="1" selected># 2 - Thinker</option>', false);

        // Submit update selecting index 1 for first answer and index 0 for second
        $this->actingAs($this->admin)
            ->put(route('admin.posts.update', $quiz->id), [
                'title' => 'Personality Quiz Updated',
                'quiz_result_ids' => [$r1->id, $r2->id],
                'quiz_result_titles' => ['Adventurer V2', 'Thinker V2'],
                'quiz_result_existing_images' => ['uploads/posts/quiz/results/adv.jpg', 'uploads/posts/quiz/results/thk.jpg'],
                'quiz_result_image_urls' => ['', ''],
                'quiz_result_orders' => [1, 2],
                'quiz_questions' => ['Weekend plan V2?'],
                'quiz_question_orders' => [1],
                'quiz_question_formats' => ['text'],
                'quiz_answers' => [['Travel', 'Read']],
                'quiz_answer_results' => [['1', '0']],
                'status' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $quiz->refresh();
        $newResults = $quiz->quizResults()->orderBy('result_order')->get();
        $newAnswers = $quiz->quizQuestions()->with('answers')->first()->answers;

        $this->assertNotSame($r1->id, $newResults[0]->id);
        $this->assertSame('uploads/posts/quiz/results/adv.jpg', $newResults[0]->image_path);
        $this->assertSame($newResults[1]->id, (int) $newAnswers[0]->assigned_result_id);
        $this->assertSame($newResults[0]->id, (int) $newAnswers[1]->assigned_result_id);
    }

    public function test_validation_failure_preserves_old_inputs_and_existing_media_and_enforces_security(): void
    {
        $post = Post::create([
            'lang_id' => 1,
            'title' => 'Author A Story',
            'title_slug' => 'author-a-story',
            'category_id' => $this->cat1->id,
            'subcategory_id' => $this->sub1->id,
            'user_id' => $this->authorA->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'image_url' => 'https://example.com/keep.jpg',
            'status' => 1,
            'visibility' => 1,
        ]);

        // Author B cannot edit/update Author A's post
        $this->actingAs($this->authorB)
            ->put(route('admin.posts.update', $post->id), ['title' => 'Hacked'])
            ->assertForbidden();

        // Invalid subcategory mismatch fails validation and preserves DB + image_url
        $this->actingAs($this->admin)
            ->from(route('admin.posts.edit', $post->id))
            ->put(route('admin.posts.update', $post->id), [
                'title' => 'Should Not Save',
                'lang_id' => 2,
                'category_id' => $this->cat1->id,
                'subcategory_id' => $this->sub2->id, // belongs to cat2!
                'remove_main_image' => 1,
                'date_published' => '2026-12-25T09:00',
                'scheduled_post' => 1,
            ])
            ->assertRedirect(route('admin.posts.edit', $post->id))
            ->assertSessionHasErrors('subcategory_id');

        $post->refresh();
        $this->assertSame('Author A Story', $post->title);
        $this->assertSame('https://example.com/keep.jpg', $post->image_url);
    }
}
