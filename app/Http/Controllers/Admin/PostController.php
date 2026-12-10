<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\GalleryItem;
use App\Models\GeneralSetting;
use App\Models\Post;
use App\Models\PostFile;
use App\Models\PostImage;
use App\Models\PostQuizAnswer;
use App\Models\PostQuizQuestion;
use App\Models\PostQuizResult;
use App\Models\SortedListItem;
use App\Models\Tag;
use App\Services\HtmlSanitizerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Choose Post Format.
     */
    public function indexFormats()
    {
        if (!checkUserPermission('add_post')) {
            abort(403, 'Unauthorized. Missing add_post permission.');
        }

        $settings = GeneralSetting::getSettings();

        $formats = [
            [
                'id' => Post::FORMAT_ARTICLE,
                'name' => 'Article',
                'description' => 'An article with images and embedded videos.',
                'icon' => 'file-text',
                'color' => '#3b82f6',
                'enabled' => (bool)$settings->post_format_article,
            ],
            [
                'id' => Post::FORMAT_GALLERY,
                'name' => 'Gallery',
                'description' => 'A collection of images.',
                'icon' => 'image',
                'color' => '#10b981',
                'enabled' => (bool)$settings->post_format_gallery,
            ],
            [
                'id' => Post::FORMAT_SORTED_LIST,
                'name' => 'Sorted List',
                'description' => 'A list-based article.',
                'icon' => 'list-ordered',
                'color' => '#8b5cf6',
                'enabled' => (bool)$settings->post_format_sorted_list,
            ],
            [
                'id' => Post::FORMAT_TRIVIA_QUIZ,
                'name' => 'Trivia Quiz',
                'description' => 'Quizzes with right and wrong answers.',
                'icon' => 'help-circle',
                'color' => '#06b6d4',
                'enabled' => (bool)$settings->post_format_trivia_quiz,
            ],
            [
                'id' => Post::FORMAT_PERSONALITY_QUIZ,
                'name' => 'Personality Quiz',
                'description' => 'Quizzes with custom results.',
                'icon' => 'smile',
                'color' => '#ec4899',
                'enabled' => (bool)$settings->post_format_personality_quiz,
            ],
            [
                'id' => Post::FORMAT_VIDEO,
                'name' => 'Video',
                'description' => 'Upload or embed videos.',
                'icon' => 'video',
                'color' => '#ef4444',
                'enabled' => (bool)$settings->post_format_video,
            ],
            [
                'id' => Post::FORMAT_AUDIO,
                'name' => 'Audio',
                'description' => 'Upload audio and create a playlist.',
                'icon' => 'headphones',
                'color' => '#f59e0b',
                'enabled' => (bool)$settings->post_format_audio,
            ],
        ];

        return view('admin.post.post_format', [
            'title' => 'Choose Post Format',
            'formats' => $formats,
        ]);
    }

    /**
     * List all posts.
     */
    public function index(Request $request)
    {
        if (!checkUserPermission('add_post') && !checkUserPermission('manage_own_posts') && !checkUserPermission('manage_all_posts')) {
            abort(403, 'Unauthorized.');
        }

        $baseQuery = Post::query();
        if (!checkUserPermission('manage_all_posts')) {
            $baseQuery->where('user_id', Auth::id());
        }

        $counts = [
            'all' => (clone $baseQuery)->count(),
            'published' => (clone $baseQuery)->where('status', 1)->where('visibility', 1)->where('is_scheduled', 0)->count(),
            'pending' => (clone $baseQuery)->where('status', 1)->where('visibility', 0)->where('is_scheduled', 0)->count(),
            'drafts' => (clone $baseQuery)->where('status', 0)->count(),
            'scheduled' => (clone $baseQuery)->where('status', 1)->where('is_scheduled', 1)->count(),
            'featured' => (clone $baseQuery)->where('is_featured', 1)->count(),
            'slider' => (clone $baseQuery)->where('is_slider', 1)->count(),
        ];

        $filter = $request->input('filter', 'all');
        if (!in_array($filter, ['all', 'published', 'pending', 'drafts', 'scheduled', 'featured', 'slider'], true)) {
            $filter = 'all';
        }

        $query = Post::with(['category', 'user'])
            ->orderBy('id', 'desc');

        // Role/Ownership access check: Authors without manage_all_posts can only see their own posts
        if (!checkUserPermission('manage_all_posts')) {
            $query->where('user_id', Auth::id());
        }

        match ($filter) {
            'published' => $query->where('status', 1)->where('visibility', 1)->where('is_scheduled', 0),
            'pending' => $query->where('status', 1)->where('visibility', 0)->where('is_scheduled', 0),
            'drafts' => $query->where('status', 0),
            'scheduled' => $query->where('status', 1)->where('is_scheduled', 1),
            'featured' => $query->where('is_featured', 1),
            'slider' => $query->where('is_slider', 1),
            default => null,
        };

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($b) use ($q) {
                $b->where('title', 'like', "%{$q}%")
                  ->orWhere('summary', 'like', "%{$q}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('post_type')) {
            $query->where('post_type', $request->input('post_type'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $posts = $query->paginate(20)->withQueryString();
        $categories = Category::parents()->get();

        return view('admin.post.index', [
            'title' => 'Posts',
            'posts' => $posts,
            'categories' => $categories,
            'filter' => $filter,
            'counts' => $counts,
        ]);
    }

    /**
     * Show Post Creation Form for given format.
     */
    public function create(Request $request)
    {
        if (!checkUserPermission('add_post')) {
            abort(403, 'Unauthorized. Missing add_post permission.');
        }

        $format = $request->query('type', Post::FORMAT_ARTICLE);
        $validFormats = [
            Post::FORMAT_ARTICLE,
            Post::FORMAT_GALLERY,
            Post::FORMAT_SORTED_LIST,
            Post::FORMAT_VIDEO,
            Post::FORMAT_AUDIO,
            Post::FORMAT_TRIVIA_QUIZ,
            Post::FORMAT_PERSONALITY_QUIZ,
        ];

        if (!in_array($format, $validFormats)) {
            $format = Post::FORMAT_ARTICLE;
        }

        $categories = Category::parents()->get();

        // Load eligible authors if user has permission to assign post owners
        $users = checkUserPermission('manage_all_posts')
            ? \App\Models\User::whereIn('role', [\App\Models\User::ROLE_AUTHOR, \App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_MODERATOR])
                ->where('status', 1)
                ->orderBy('name')
                ->get()
            : collect();

        return view('admin.post.create', [
            'title' => 'Add Post - ' . ucfirst(str_replace('_', ' ', $format)),
            'format' => $format,
            'categories' => $categories,
            'users' => $users,
        ]);
    }

    /**
     * Store new Post with format-specific details.
     */
    public function store(StorePostRequest $request)
    {
        if (!checkUserPermission('add_post')) {
            abort(403, 'Unauthorized. Missing add_post permission.');
        }

        return DB::transaction(function () use ($request) {
            $sanitizer = app(HtmlSanitizerService::class);
            $validated = $request->validated();

            // 1. Generate unique slug
            $slug = Post::generateSlug($request->input('title_slug'), $validated['title']);

            // 2. Handle Main Image Upload
            $imagePaths = $this->handleMainImageUpload($request);

            // 3. Status & Scheduling
            $status = (int)($request->input('status', 1));
            $isScheduled = $request->boolean('scheduled_post');
            $datePublished = $request->filled('date_published') ? $request->input('date_published') : now();

            // 4. Post Ownership Security:
            // Authors must automatically have auth()->id() assigned as owner.
            // Only users with manage_all_posts permission can assign to another user.
            $ownerId = Auth::id();
            if (checkUserPermission('manage_all_posts') && $request->filled('user_id')) {
                $assignedId = (int)$request->input('user_id');
                $valid = \App\Models\User::where('id', $assignedId)->where('status', 1)->exists();
                if ($valid) {
                    $ownerId = $assignedId;
                }
            }

            // 5. Create Post
            $canManageAllPosts = checkUserPermission('manage_all_posts');
            $post = Post::create([
                'lang_id' => $validated['lang_id'] ?? 1,
                'title' => $validated['title'],
                'title_slug' => $slug,
                'summary' => $validated['summary'] ?? null,
                'keywords' => $validated['keywords'] ?? null,
                'category_id' => $validated['category_id'] ?? null,
                'subcategory_id' => $validated['subcategory_id'] ?? null,
                'user_id' => $ownerId,
                'post_type' => $validated['post_type'],
                'content' => $sanitizer->sanitizeRichText($validated['content'] ?? null),
                'image_big' => $imagePaths['big'] ?? null,
                'image_default' => $imagePaths['default'] ?? null,
                'image_slider' => $imagePaths['slider'] ?? null,
                'image_mid' => $imagePaths['mid'] ?? null,
                'image_small' => $imagePaths['small'] ?? null,
                'image_url' => $validated['image_url'] ?? null,
                'image_description' => $validated['image_description'] ?? null,
                'optional_url' => $validated['optional_url'] ?? null,
                'need_auth' => $request->boolean('need_auth'),
                'is_slider' => $canManageAllPosts && $request->boolean('is_slider'),
                'is_featured' => $canManageAllPosts && $request->boolean('is_featured'),
                'is_recommended' => $canManageAllPosts && $request->boolean('is_recommended'),
                'is_breaking' => $canManageAllPosts && $request->boolean('is_breaking'),
                'is_scheduled' => $isScheduled,
                'visibility' => $canManageAllPosts
                    ? ($request->has('visibility') ? (int)$request->input('visibility') : 1)
                    : 1,
                'show_right_column' => $request->has('show_right_column') ? (int)$request->input('show_right_column') : 1,
                'show_item_numbers' => $request->has('show_item_numbers') ? 1 : 0,
                'status' => $status,
                'date_published' => $datePublished,
            ]);

            // 5. Save Tags
            if ($request->filled('tags')) {
                Tag::syncPostTags($post, $request->input('tags'));
            }

            // 6. Save Additional Images
            if ($request->hasFile('additional_images')) {
                $uploadDir = public_path('uploads/posts/additional');
                if (!file_exists($uploadDir)) {
                    @mkdir($uploadDir, 0777, true);
                }
                foreach ($request->file('additional_images') as $file) {
                    if ($file->isValid()) {
                        $filename = 'add_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->move($uploadDir, $filename);
                        PostImage::create([
                            'post_id' => $post->id,
                            'image_path' => 'uploads/posts/additional/' . $filename,
                            'image_default' => 'uploads/posts/additional/' . $filename,
                        ]);
                    }
                }
            }

            // 7. Save Downloadable Files
            if ($request->hasFile('post_files')) {
                $this->storePostFiles($post, $request->file('post_files'));
            }

            // 8. Process Format-Specific Data
            $this->processFormatSpecificData($post, $request);

            return redirect()->route('admin.posts.index')
                ->with('success', 'Post created successfully!');
        });
    }

    /**
     * Process format-specific data for post.
     */
    protected function processFormatSpecificData(Post $post, Request $request): void
    {
        switch ($post->post_type) {
            case Post::FORMAT_VIDEO:
            case Post::FORMAT_AUDIO:
                $this->syncVideoAndAudioMedia($post, $request, app(HtmlSanitizerService::class));
                break;

            case Post::FORMAT_GALLERY:
                if ($request->has('gallery_titles')) {
                    $sanitizer = app(HtmlSanitizerService::class);
                    $uploadDir = public_path('uploads/posts/gallery');
                    if (!file_exists($uploadDir)) @mkdir($uploadDir, 0775, true);

                    $titles = $request->input('gallery_titles', []);
                    $descriptions = $request->input('gallery_descriptions', []);
                    $images = $request->file('gallery_images', []);
                    $orders = $request->input('gallery_orders', []);
                    $imageDescriptions = $request->input('gallery_image_descriptions', []);
                    $imageUrls = $request->input('gallery_image_urls', []);

                    foreach ($titles as $index => $itemTitle) {
                        $imgPath = $imageUrls[$index] ?? '';
                        if (isset($images[$index]) && $images[$index]->isValid()) {
                            $ext = strtolower($images[$index]->extension() ?: $images[$index]->getClientOriginalExtension() ?: 'jpg');
                            $fname = 'gal_' . Str::uuid() . '.' . $ext;
                            $images[$index]->move($uploadDir, $fname);
                            $imgPath = 'uploads/posts/gallery/' . $fname;
                        }
                        if ($itemTitle || $imgPath || !empty($descriptions[$index])) {
                            GalleryItem::create([
                                'post_id' => $post->id,
                                'title' => $itemTitle,
                                'description' => $sanitizer->sanitizeRichText($descriptions[$index] ?? null),
                                'image_path' => $imgPath ?: 'images/cards/card-01.jpg',
                                'image_description' => $imageDescriptions[$index] ?? null,
                                'item_order' => isset($orders[$index]) ? (int)$orders[$index] : ($index + 1),
                            ]);
                        }
                    }
                }
                break;

            case Post::FORMAT_SORTED_LIST:
                if ($request->has('list_titles')) {
                    $sanitizer = app(HtmlSanitizerService::class);
                    $uploadDir = public_path('uploads/posts/sorted_list');
                    if (!file_exists($uploadDir)) @mkdir($uploadDir, 0775, true);

                    $titles = $request->input('list_titles', []);
                    $contents = $request->input('list_contents', []);
                    $images = $request->file('list_images', []);
                    $orders = $request->input('list_orders', []);
                    $imageDescriptions = $request->input('list_image_descriptions', []);
                    $imageUrls = $request->input('list_image_urls', []);

                    foreach ($titles as $index => $itemTitle) {
                        $imgPath = $imageUrls[$index] ?? '';
                        if (isset($images[$index]) && $images[$index]->isValid()) {
                            $ext = strtolower($images[$index]->extension() ?: $images[$index]->getClientOriginalExtension() ?: 'jpg');
                            $fname = 'list_' . Str::uuid() . '.' . $ext;
                            $images[$index]->move($uploadDir, $fname);
                            $imgPath = 'uploads/posts/sorted_list/' . $fname;
                        }
                        if ($itemTitle || $imgPath || !empty($contents[$index])) {
                            SortedListItem::create([
                                'post_id' => $post->id,
                                'title' => $itemTitle,
                                'content' => $sanitizer->sanitizeRichText($contents[$index] ?? null),
                                'image_path' => $imgPath ?: 'images/cards/card-01.jpg',
                                'image_description' => $imageDescriptions[$index] ?? null,
                                'item_order' => isset($orders[$index]) ? (int)$orders[$index] : ($index + 1),
                            ]);
                        }
                    }
                }
                break;

            case Post::FORMAT_TRIVIA_QUIZ:
            case Post::FORMAT_PERSONALITY_QUIZ:
                $sanitizer = app(HtmlSanitizerService::class);
                // 1. Process quiz results
                $resultMap = [];
                if ($request->has('quiz_result_titles')) {
                    $resUploadDir = public_path('uploads/posts/quiz/results');
                    if (!file_exists($resUploadDir)) @mkdir($resUploadDir, 0775, true);

                    $resTitles = $request->input('quiz_result_titles', []);
                    $resDescs = $request->input('quiz_result_descriptions', []);
                    $resMin = $request->input('quiz_result_min', []);
                    $resMax = $request->input('quiz_result_max', []);
                    $resImgs = $request->file('quiz_result_images', []);
                    $resUrls = $request->input('quiz_result_image_urls', []);
                    $resOrders = $request->input('quiz_result_orders', []);

                    foreach ($resTitles as $idx => $rTitle) {
                        $rImg = $resUrls[$idx] ?? null;
                        if (isset($resImgs[$idx]) && $resImgs[$idx]->isValid()) {
                            $ext = strtolower($resImgs[$idx]->extension() ?: $resImgs[$idx]->getClientOriginalExtension() ?: 'jpg');
                            $fn = 'qres_' . Str::uuid() . '.' . $ext;
                            $resImgs[$idx]->move($resUploadDir, $fn);
                            $rImg = 'uploads/posts/quiz/results/' . $fn;
                        }
                        if ($rTitle || !empty($resDescs[$idx])) {
                            $qRes = PostQuizResult::create([
                                'post_id' => $post->id,
                                'result_title' => $rTitle ?: 'Result ' . ($idx + 1),
                                'description' => $sanitizer->sanitizeRichText($resDescs[$idx] ?? null),
                                'image_path' => $rImg,
                                'min_correct_count' => (int)($resMin[$idx] ?? 0),
                                'max_correct_count' => (int)($resMax[$idx] ?? 0),
                                'result_order' => isset($resOrders[$idx]) ? (int)$resOrders[$idx] : ($idx + 1),
                            ]);
                            $resultMap[$idx] = $qRes->id;
                        }
                    }
                }

                // 2. Process quiz questions & answers
                if ($request->has('quiz_questions')) {
                    $qUploadDir = public_path('uploads/posts/quiz/questions');
                    if (!file_exists($qUploadDir)) @mkdir($qUploadDir, 0777, true);

                    $ansUploadDir = public_path('uploads/posts/quiz/answers');
                    if (!file_exists($ansUploadDir)) @mkdir($ansUploadDir, 0777, true);

                    $questions = $request->input('quiz_questions', []);
                    $qDescriptions = $request->input('quiz_question_descriptions', []);
                    $qFormats = $request->input('quiz_question_formats', []);
                    $qOrders = $request->input('quiz_question_orders', []);
                    $qImages = $request->file('quiz_question_images', []);
                    $qImageUrls = $request->input('quiz_question_image_urls', []);

                    $answers = $request->input('quiz_answers', []); // [q_idx => [ans_idx => text]]
                    $ansImages = $request->file('quiz_answer_images', []); // [q_idx => [ans_idx => file]]
                    $ansImageUrls = $request->input('quiz_answer_image_urls', []); // [q_idx => [ans_idx => url]]
                    $correctAnswers = $request->input('quiz_correct_answers', []); // [q_idx => correct_ans_idx]
                    $ansResults = $request->input('quiz_answer_results', []); // [q_idx => [ans_idx => result_val]]

                    foreach ($questions as $qIdx => $qText) {
                        if (empty(trim($qText)) && empty($qDescriptions[$qIdx])) continue;

                        $qImg = $qImageUrls[$qIdx] ?? null;
                        if (isset($qImages[$qIdx]) && $qImages[$qIdx]->isValid()) {
                            $fn = 'q_' . uniqid() . '.' . $qImages[$qIdx]->getClientOriginalExtension();
                            $qImages[$qIdx]->move($qUploadDir, $fn);
                            $qImg = 'uploads/posts/quiz/questions/' . $fn;
                        }

                        $question = PostQuizQuestion::create([
                            'post_id' => $post->id,
                            'question' => $qText ?: 'Question ' . ($qIdx + 1),
                            'description' => $sanitizer->sanitizeRichText($qDescriptions[$qIdx] ?? null),
                            'image_path' => $qImg,
                            'answer_format' => $qFormats[$qIdx] ?? 'small_boxes',
                            'question_order' => isset($qOrders[$qIdx]) ? (int)$qOrders[$qIdx] : ($qIdx + 1),
                        ]);

                        if (isset($answers[$qIdx]) && is_array($answers[$qIdx])) {
                            foreach ($answers[$qIdx] as $aIdx => $aText) {
                                $aImg = $ansImageUrls[$qIdx][$aIdx] ?? null;
                                if (isset($ansImages[$qIdx][$aIdx]) && $ansImages[$qIdx][$aIdx]->isValid()) {
                                    $fn = 'ans_' . uniqid() . '.' . $ansImages[$qIdx][$aIdx]->getClientOriginalExtension();
                                    $ansImages[$qIdx][$aIdx]->move($ansUploadDir, $fn);
                                    $aImg = 'uploads/posts/quiz/answers/' . $fn;
                                }

                                if (empty(trim($aText)) && empty($aImg)) continue;

                                $isCorrect = (isset($correctAnswers[$qIdx]) && (string)$correctAnswers[$qIdx] === (string)$aIdx) ? 1 : 0;
                                
                                $assignedResult = null;
                                if (isset($ansResults[$qIdx][$aIdx]) && $ansResults[$qIdx][$aIdx] !== '') {
                                    $selVal = $ansResults[$qIdx][$aIdx];
                                    if (isset($resultMap[$selVal])) {
                                        $assignedResult = $resultMap[$selVal];
                                    } elseif (is_numeric($selVal)) {
                                        $assignedResult = (int)$selVal;
                                    }
                                } elseif (count($resultMap) > 0) {
                                    $assignedResult = $resultMap[$aIdx % count($resultMap)] ?? null;
                                }

                                PostQuizAnswer::create([
                                    'question_id' => $question->id,
                                    'post_id' => $post->id,
                                    'answer_text' => $aText ?: '',
                                    'image_path' => $aImg,
                                    'is_correct' => $isCorrect,
                                    'assigned_result_id' => $assignedResult,
                                ]);
                            }
                        }
                    }
                }
                break;
        }
    }

    /**
     * Helper to handle main image upload.
     */
    protected function handleMainImageUpload(Request $request): array
    {
        $paths = [];
        if ($request->hasFile('main_image') && $request->file('main_image')->isValid()) {
            $uploadDir = public_path('uploads/posts');
            if (!file_exists($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }

            $file = $request->file('main_image');
            $filename = 'post_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);

            $relative = 'uploads/posts/' . $filename;
            $paths = [
                'big' => $relative,
                'default' => $relative,
                'slider' => $relative,
                'mid' => $relative,
                'small' => $relative,
            ];
        }

        return $paths;
    }

    /**
     * Show form for editing an existing Post.
     */
    public function edit(Post $post)
    {
        // Enforce post ownership access control
        if (!checkPostOwnership($post)) {
            abort(403, 'Unauthorized action. You can only edit your own posts.');
        }

        $post->load([
            'category',
            'subcategory',
            'tags',
            'additionalImages',
            'files',
            'galleryItems',
            'sortedListItems',
            'quizQuestions.answers',
            'quizResults',
        ]);

        $categories = Category::parents()->get();
        $subcategories = $post->category_id ? Category::where('parent_id', $post->category_id)->get() : collect();

        // Load eligible authors if user has manage_all_posts permission
        $users = checkUserPermission('manage_all_posts')
            ? \App\Models\User::whereIn('role', [\App\Models\User::ROLE_AUTHOR, \App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_MODERATOR])
                ->where('status', 1)
                ->orderBy('name')
                ->get()
            : collect();

        return view('admin.post.edit', [
            'title' => 'Update ' . ucfirst(str_replace('_', ' ', $post->post_type)),
            'post' => $post,
            'format' => $post->post_type,
            'categories' => $categories,
            'subcategories' => $subcategories,
            'users' => $users,
        ]);
    }

    /**
     * Update an existing Post.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        // Enforce post ownership access control
        if (!checkPostOwnership($post)) {
            abort(403, 'Unauthorized action. You can only edit your own posts.');
        }

        return DB::transaction(function () use ($request, $post) {
            $sanitizer = app(HtmlSanitizerService::class);
            $validated = $request->validated();

            $slug = Post::generateSlug($request->input('title_slug'), $validated['title'], $post->id);

            $canManageAllPosts = checkUserPermission('manage_all_posts');
            $updateData = [
                'lang_id' => $validated['lang_id'] ?? $post->lang_id,
                'title' => $validated['title'],
                'title_slug' => $slug,
                'summary' => $validated['summary'] ?? null,
                'keywords' => $validated['keywords'] ?? null,
                'category_id' => $validated['category_id'] ?? null,
                'subcategory_id' => $validated['subcategory_id'] ?? null,
                'content' => $sanitizer->sanitizeRichText($validated['content'] ?? null),
                'image_url' => $validated['image_url'] ?? null,
                'image_description' => $validated['image_description'] ?? null,
                'optional_url' => $validated['optional_url'] ?? null,
                'need_auth' => $request->boolean('need_auth'),
                'is_slider' => $canManageAllPosts ? $request->boolean('is_slider') : $post->is_slider,
                'is_featured' => $canManageAllPosts ? $request->boolean('is_featured') : $post->is_featured,
                'is_recommended' => $canManageAllPosts ? $request->boolean('is_recommended') : $post->is_recommended,
                'is_breaking' => $canManageAllPosts ? $request->boolean('is_breaking') : $post->is_breaking,
                'is_scheduled' => $request->boolean('scheduled_post'),
                'visibility' => $canManageAllPosts ? $request->boolean('visibility', (bool) $post->visibility) : $post->visibility,
                'show_right_column' => $request->boolean('show_right_column', true),
                'show_item_numbers' => in_array($post->post_type, [Post::FORMAT_GALLERY, Post::FORMAT_SORTED_LIST], true)
                    ? $request->boolean('show_item_numbers')
                    : (bool) $post->show_item_numbers,
                'status' => (int)($request->input('status', $post->status)),
            ];

            // Post Owner reassignment security:
            // Only users with manage_all_posts can reassign ownership
            if ($canManageAllPosts && $request->filled('user_id')) {
                $assignedId = (int)$request->input('user_id');
                $valid = \App\Models\User::where('id', $assignedId)->where('status', 1)->exists();
                if ($valid) {
                    $updateData['user_id'] = $assignedId;
                }
            }

            if ($request->filled('date_published')) {
                $updateData['date_published'] = \Carbon\Carbon::parse($request->input('date_published'));
            }

            $oldMainPaths = array_values(array_unique(array_filter([
                $post->image_big,
                $post->image_default,
                $post->image_slider,
                $post->image_mid,
                $post->image_small,
            ])));

            $imagePaths = $this->handleMainImageUpload($request);
            if (!empty($imagePaths)) {
                $updateData['image_big'] = $imagePaths['big'];
                $updateData['image_default'] = $imagePaths['default'];
                $updateData['image_slider'] = $imagePaths['slider'];
                $updateData['image_mid'] = $imagePaths['mid'];
                $updateData['image_small'] = $imagePaths['small'];

                $newMainFile = $imagePaths['default'];
                DB::afterRollBack(function () use ($newMainFile) {
                    $this->deleteLocalMediaFile($newMainFile, 'uploads/posts/');
                });
                if (!empty($oldMainPaths)) {
                    DB::afterCommit(function () use ($oldMainPaths) {
                        foreach ($oldMainPaths as $oldPath) {
                            $this->deleteLocalMediaFile($oldPath, 'uploads/posts/');
                        }
                    });
                }
            } elseif ($request->boolean('remove_main_image')) {
                $updateData['image_big'] = null;
                $updateData['image_default'] = null;
                $updateData['image_slider'] = null;
                $updateData['image_mid'] = null;
                $updateData['image_small'] = null;
                $updateData['image_url'] = null;

                if (!empty($oldMainPaths)) {
                    DB::afterCommit(function () use ($oldMainPaths) {
                        foreach ($oldMainPaths as $oldPath) {
                            $this->deleteLocalMediaFile($oldPath, 'uploads/posts/');
                        }
                    });
                }
            } elseif ($request->filled('image_url') && $request->input('image_url') !== $post->image_url) {
                $updateData['image_big'] = null;
                $updateData['image_default'] = null;
                $updateData['image_slider'] = null;
                $updateData['image_mid'] = null;
                $updateData['image_small'] = null;

                if (!empty($oldMainPaths)) {
                    DB::afterCommit(function () use ($oldMainPaths) {
                        foreach ($oldMainPaths as $oldPath) {
                            $this->deleteLocalMediaFile($oldPath, 'uploads/posts/');
                        }
                    });
                }
            }

            $post->update($updateData);

            if ($request->has('tags')) {
                Tag::syncPostTags($post, $request->input('tags'));
            }

            // Remove explicitly deleted additional images (post-scoped)
            if ($request->filled('remove_additional_images')) {
                $removeImgIds = array_map('intval', (array) $request->input('remove_additional_images', []));
                $imgsToDelete = PostImage::where('post_id', $post->id)->whereIn('id', $removeImgIds)->get();
                $pathsToDelete = $imgsToDelete->flatMap(fn ($img) => array_filter([$img->image_path, $img->image_default]))->unique()->values()->all();
                PostImage::where('post_id', $post->id)->whereIn('id', $removeImgIds)->delete();
                if (!empty($pathsToDelete)) {
                    DB::afterCommit(function () use ($pathsToDelete) {
                        foreach ($pathsToDelete as $p) {
                            $this->deleteLocalMediaFile($p, 'uploads/posts/additional/');
                        }
                    });
                }
            }

            if ($request->hasFile('additional_images')) {
                $uploadDir = public_path('uploads/posts/additional');
                if (!file_exists($uploadDir)) @mkdir($uploadDir, 0777, true);
                foreach ($request->file('additional_images') as $file) {
                    if ($file->isValid()) {
                        $filename = 'add_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->move($uploadDir, $filename);
                        PostImage::create([
                            'post_id' => $post->id,
                            'image_path' => 'uploads/posts/additional/' . $filename,
                            'image_default' => 'uploads/posts/additional/' . $filename,
                        ]);
                    }
                }
            }

            // Remove explicitly deleted downloadable files (post-scoped)
            if ($request->filled('remove_post_files')) {
                $removeFileIds = array_map('intval', (array) $request->input('remove_post_files', []));
                $filesToDelete = PostFile::where('post_id', $post->id)->whereIn('id', $removeFileIds)->get();
                $filePathsToDelete = $filesToDelete->pluck('file_path')->filter()->unique()->values()->all();
                PostFile::where('post_id', $post->id)->whereIn('id', $removeFileIds)->delete();
                if (!empty($filePathsToDelete)) {
                    DB::afterCommit(function () use ($filePathsToDelete) {
                        foreach ($filePathsToDelete as $p) {
                            $this->deleteLocalMediaFile($p, 'uploads/posts/files/');
                        }
                    });
                }
            }

            if ($request->hasFile('post_files')) {
                $this->storePostFiles($post, $request->file('post_files'));
            }

            if ($post->post_type === Post::FORMAT_VIDEO || $post->post_type === Post::FORMAT_AUDIO) {
                $this->syncVideoAndAudioMedia($post, $request, $sanitizer);
            }

            if ($post->post_type === Post::FORMAT_GALLERY && $request->has('gallery_titles')) {
                $uploadDir = public_path('uploads/posts/gallery');
                if (!file_exists($uploadDir)) @mkdir($uploadDir, 0777, true);

                $titles = $request->input('gallery_titles', []);
                $descriptions = $request->input('gallery_descriptions', []);
                $images = $request->file('gallery_images', []);
                $orders = $request->input('gallery_orders', []);
                $imageDescriptions = $request->input('gallery_image_descriptions', []);
                $existingImages = $request->input('gallery_existing_images', []);
                $imageUrls = $request->input('gallery_image_urls', []);

                $post->galleryItems()->delete();
                foreach ($titles as $index => $itemTitle) {
                    $imgPath = !empty($imageUrls[$index]) ? $imageUrls[$index] : ($existingImages[$index] ?? '');
                    if (isset($images[$index]) && $images[$index]->isValid()) {
                        $ext = strtolower($images[$index]->extension() ?: $images[$index]->getClientOriginalExtension() ?: 'jpg');
                        $fname = 'gal_' . Str::uuid() . '.' . $ext;
                        $images[$index]->move($uploadDir, $fname);
                        $imgPath = 'uploads/posts/gallery/' . $fname;
                    }
                    if ($itemTitle || $imgPath || !empty($descriptions[$index])) {
                        GalleryItem::create([
                            'post_id' => $post->id,
                            'title' => $itemTitle,
                            'description' => $sanitizer->sanitizeRichText($descriptions[$index] ?? null),
                            'image_path' => $imgPath ?: '',
                            'image_description' => $imageDescriptions[$index] ?? null,
                            'item_order' => isset($orders[$index]) ? (int)$orders[$index] : ($index + 1),
                        ]);
                    }
                }
            }

            if ($post->post_type === Post::FORMAT_SORTED_LIST && $request->has('list_titles')) {
                $uploadDir = public_path('uploads/posts/sorted_list');
                if (!file_exists($uploadDir)) @mkdir($uploadDir, 0775, true);

                $titles = $request->input('list_titles', []);
                $contents = $request->input('list_contents', []);
                $images = $request->file('list_images', []);
                $orders = $request->input('list_orders', []);
                $imageDescriptions = $request->input('list_image_descriptions', []);
                $existingImages = $request->input('list_existing_images', []);
                $imageUrls = $request->input('list_image_urls', []);

                $post->sortedListItems()->delete();
                foreach ($titles as $index => $itemTitle) {
                    $imgPath = !empty($imageUrls[$index]) ? $imageUrls[$index] : ($existingImages[$index] ?? '');
                    if (isset($images[$index]) && $images[$index]->isValid()) {
                        $ext = strtolower($images[$index]->extension() ?: $images[$index]->getClientOriginalExtension() ?: 'jpg');
                        $fname = 'list_' . Str::uuid() . '.' . $ext;
                        $images[$index]->move($uploadDir, $fname);
                        $imgPath = 'uploads/posts/sorted_list/' . $fname;
                    }
                    if ($itemTitle || $imgPath || !empty($contents[$index])) {
                        SortedListItem::create([
                            'post_id' => $post->id,
                            'title' => $itemTitle ?? '',
                            'content' => $sanitizer->sanitizeRichText($contents[$index] ?? null),
                            'image_path' => $imgPath ?: null,
                            'image_description' => $imageDescriptions[$index] ?? null,
                            'item_order' => isset($orders[$index]) ? (int)$orders[$index] : ($index + 1),
                        ]);
                    }
                }
            }

            if (($post->post_type === Post::FORMAT_TRIVIA_QUIZ || $post->post_type === Post::FORMAT_PERSONALITY_QUIZ) && ($request->has('quiz_questions') || $request->has('quiz_result_titles'))) {
                // Delete existing quiz questions, answers, and results
                $post->quizQuestions()->each(fn($q) => $q->answers()->delete());
                $post->quizQuestions()->delete();
                $post->quizResults()->delete();

                // 1. Process quiz results
                $resultMap = [];
                $oldResultIdMap = [];
                if ($request->has('quiz_result_titles')) {
                    $resUploadDir = public_path('uploads/posts/quiz/results');
                    if (!file_exists($resUploadDir)) @mkdir($resUploadDir, 0775, true);

                    $resIds = $request->input('quiz_result_ids', []);
                    $resTitles = $request->input('quiz_result_titles', []);
                    $resDescs = $request->input('quiz_result_descriptions', []);
                    $resMin = $request->input('quiz_result_min', []);
                    $resMax = $request->input('quiz_result_max', []);
                    $resImgs = $request->file('quiz_result_images', []);
                    $resUrls = $request->input('quiz_result_image_urls', []);
                    $resExistingImgs = $request->input('quiz_result_existing_images', []);
                    $resOrders = $request->input('quiz_result_orders', []);

                    foreach ($resTitles as $idx => $rTitle) {
                        $rImg = !empty($resUrls[$idx]) ? $resUrls[$idx] : (!empty($resExistingImgs[$idx]) ? $resExistingImgs[$idx] : null);
                        if (isset($resImgs[$idx]) && $resImgs[$idx]->isValid()) {
                            $ext = strtolower($resImgs[$idx]->extension() ?: $resImgs[$idx]->getClientOriginalExtension() ?: 'jpg');
                            $fn = 'qres_' . Str::uuid() . '.' . $ext;
                            $resImgs[$idx]->move($resUploadDir, $fn);
                            $rImg = 'uploads/posts/quiz/results/' . $fn;
                        }
                        if ($rTitle || !empty($resDescs[$idx]) || !empty($rImg)) {
                            $qRes = PostQuizResult::create([
                                'post_id' => $post->id,
                                'result_title' => $rTitle ?: 'Result ' . ($idx + 1),
                                'description' => $sanitizer->sanitizeRichText($resDescs[$idx] ?? null),
                                'image_path' => $rImg,
                                'min_correct_count' => (int)($resMin[$idx] ?? 0),
                                'max_correct_count' => (int)($resMax[$idx] ?? 0),
                                'result_order' => isset($resOrders[$idx]) ? (int)$resOrders[$idx] : ($idx + 1),
                            ]);
                            $resultMap[(string) $idx] = $qRes->id;
                            if (!empty($resIds[$idx])) {
                                $oldResultIdMap[(string) $resIds[$idx]] = $qRes->id;
                            }
                        }
                    }
                }

                // 2. Process quiz questions & answers
                if ($request->has('quiz_questions')) {
                    $qUploadDir = public_path('uploads/posts/quiz/questions');
                    if (!file_exists($qUploadDir)) @mkdir($qUploadDir, 0777, true);

                    $ansUploadDir = public_path('uploads/posts/quiz/answers');
                    if (!file_exists($ansUploadDir)) @mkdir($ansUploadDir, 0777, true);

                    $questions = $request->input('quiz_questions', []);
                    $qDescriptions = $request->input('quiz_question_descriptions', []);
                    $qFormats = $request->input('quiz_question_formats', []);
                    $qOrders = $request->input('quiz_question_orders', []);
                    $qImages = $request->file('quiz_question_images', []);
                    $qImageUrls = $request->input('quiz_question_image_urls', []);
                    $qExistingImages = $request->input('quiz_question_existing_images', []);

                    $answers = $request->input('quiz_answers', []);
                    $ansImages = $request->file('quiz_answer_images', []);
                    $ansImageUrls = $request->input('quiz_answer_image_urls', []);
                    $ansExistingImages = $request->input('quiz_answer_existing_images', []);
                    $correctAnswers = $request->input('quiz_correct_answers', []);
                    $ansResults = $request->input('quiz_answer_results', []);

                    foreach ($questions as $qIdx => $qText) {
                        if (empty(trim((string) $qText)) && empty($qDescriptions[$qIdx])) continue;

                        $qImg = !empty($qImageUrls[$qIdx]) ? $qImageUrls[$qIdx] : (!empty($qExistingImages[$qIdx]) ? $qExistingImages[$qIdx] : null);
                        if (isset($qImages[$qIdx]) && $qImages[$qIdx]->isValid()) {
                            $ext = strtolower($qImages[$qIdx]->extension() ?: $qImages[$qIdx]->getClientOriginalExtension() ?: 'jpg');
                            $fn = 'q_' . Str::uuid() . '.' . $ext;
                            $qImages[$qIdx]->move($qUploadDir, $fn);
                            $qImg = 'uploads/posts/quiz/questions/' . $fn;
                        }

                        $question = PostQuizQuestion::create([
                            'post_id' => $post->id,
                            'question' => $qText ?: 'Question ' . ($qIdx + 1),
                            'description' => $sanitizer->sanitizeRichText($qDescriptions[$qIdx] ?? null),
                            'image_path' => $qImg,
                            'answer_format' => $qFormats[$qIdx] ?? 'small_boxes',
                            'question_order' => isset($qOrders[$qIdx]) ? (int)$qOrders[$qIdx] : ($qIdx + 1),
                        ]);

                        if (isset($answers[$qIdx]) && is_array($answers[$qIdx])) {
                            foreach ($answers[$qIdx] as $aIdx => $aText) {
                                $aImg = !empty($ansImageUrls[$qIdx][$aIdx])
                                    ? $ansImageUrls[$qIdx][$aIdx]
                                    : (!empty($ansExistingImages[$qIdx][$aIdx]) ? $ansExistingImages[$qIdx][$aIdx] : null);
                                if (isset($ansImages[$qIdx][$aIdx]) && $ansImages[$qIdx][$aIdx]->isValid()) {
                                    $ext = strtolower($ansImages[$qIdx][$aIdx]->extension() ?: $ansImages[$qIdx][$aIdx]->getClientOriginalExtension() ?: 'jpg');
                                    $fn = 'ans_' . Str::uuid() . '.' . $ext;
                                    $ansImages[$qIdx][$aIdx]->move($ansUploadDir, $fn);
                                    $aImg = 'uploads/posts/quiz/answers/' . $fn;
                                }

                                if (empty(trim((string) $aText)) && empty($aImg)) continue;

                                $isCorrect = (isset($correctAnswers[$qIdx]) && (string)$correctAnswers[$qIdx] === (string)$aIdx) ? 1 : 0;

                                $assignedResult = null;
                                if (isset($ansResults[$qIdx][$aIdx]) && $ansResults[$qIdx][$aIdx] !== '') {
                                    $selVal = (string) $ansResults[$qIdx][$aIdx];
                                    if (isset($resultMap[$selVal])) {
                                        $assignedResult = $resultMap[$selVal];
                                    } elseif (isset($oldResultIdMap[$selVal])) {
                                        $assignedResult = $oldResultIdMap[$selVal];
                                    }
                                } elseif (count($resultMap) > 0) {
                                    $resultValues = array_values($resultMap);
                                    $assignedResult = $resultValues[$aIdx % count($resultValues)] ?? null;
                                }

                                PostQuizAnswer::create([
                                    'question_id' => $question->id,
                                    'post_id' => $post->id,
                                    'answer_text' => $aText ?: '',
                                    'image_path' => $aImg,
                                    'is_correct' => $isCorrect,
                                    'assigned_result_id' => $assignedResult,
                                ]);
                            }
                        }
                    }
                }
            }

            return redirect()->route('admin.posts.index')
                ->with('success', 'Post updated successfully!');
        });
    }

    /**
     * Store validated attachment files with safe server-generated UUID filenames.
     *
     * @param array<int, \Illuminate\Http\UploadedFile> $files
     */
    protected function storePostFiles(Post $post, array $files): void
    {
        $uploadDir = public_path('uploads/posts/files');
        if (!file_exists($uploadDir)) {
            @mkdir($uploadDir, 0775, true);
        }

        foreach ($files as $file) {
            if ($file && $file->isValid()) {
                $displayOrigName = Str::limit(strip_tags(basename($file->getClientOriginalName())), 180, '');
                $ext = strtolower($file->extension() ?: $file->getClientOriginalExtension() ?: 'bin');
                $size = round($file->getSize() / 1024, 2) . ' KB';
                $filename = 'file_' . Str::uuid() . '.' . $ext;
                $file->move($uploadDir, $filename);

                PostFile::create([
                    'post_id' => $post->id,
                    'file_path' => 'uploads/posts/files/' . $filename,
                    'file_name' => $displayOrigName ?: $filename,
                    'file_size' => $size,
                ]);
            }
        }
    }

    /**
     * Update video or audio media safely, preserving existing media if no replacement is uploaded
     * and deleting old local files only after a successful replacement.
     */
    protected function syncVideoAndAudioMedia(Post $post, Request $request, HtmlSanitizerService $sanitizer): void
    {
        if ($post->post_type === Post::FORMAT_VIDEO) {
            $oldVideoPath = $post->video_path;
            $newVideoPath = $oldVideoPath;

            if ($request->hasFile('video_file') && $request->file('video_file')->isValid()) {
                $uploadDir = public_path('uploads/posts/videos');
                if (!file_exists($uploadDir)) {
                    @mkdir($uploadDir, 0775, true);
                }
                $file = $request->file('video_file');
                $ext = strtolower($file->extension() ?: $file->getClientOriginalExtension() ?: 'mp4');
                $filename = 'video_' . Str::uuid() . '.' . $ext;
                $file->move($uploadDir, $filename);
                $newVideoPath = 'uploads/posts/videos/' . $filename;
                DB::afterRollBack(function () use ($newVideoPath) {
                    $this->deleteLocalMediaFile($newVideoPath, 'uploads/posts/videos/');
                });
            } elseif ($request->boolean('remove_video_file')) {
                $newVideoPath = null;
            }

            $videoUrl = $request->has('video_url') ? $request->input('video_url') : $post->video_url;
            $videoEmbed = $request->has('video_embed_code')
                ? $sanitizer->sanitizeVideoEmbed($request->input('video_embed_code'))
                : $post->video_embed_code;

            $post->update([
                'video_url' => $videoUrl,
                'video_embed_code' => $videoEmbed,
                'video_path' => $newVideoPath,
            ]);

            if ($newVideoPath !== $oldVideoPath && !empty($oldVideoPath)) {
                DB::afterCommit(function () use ($oldVideoPath) {
                    $this->deleteLocalMediaFile($oldVideoPath, 'uploads/posts/videos/');
                });
            }
        } elseif ($post->post_type === Post::FORMAT_AUDIO) {
            $oldAudioPath = $post->audio_path;
            $newAudioPath = $oldAudioPath;

            if ($request->hasFile('audio_file') && $request->file('audio_file')->isValid()) {
                $uploadDir = public_path('uploads/posts/audios');
                if (!file_exists($uploadDir)) {
                    @mkdir($uploadDir, 0775, true);
                }
                $file = $request->file('audio_file');
                $ext = strtolower($file->extension() ?: $file->getClientOriginalExtension() ?: 'mp3');
                $filename = 'audio_' . Str::uuid() . '.' . $ext;
                $file->move($uploadDir, $filename);
                $newAudioPath = 'uploads/posts/audios/' . $filename;
                DB::afterRollBack(function () use ($newAudioPath) {
                    $this->deleteLocalMediaFile($newAudioPath, 'uploads/posts/audios/');
                });
            } elseif ($request->boolean('remove_audio_file')) {
                $newAudioPath = null;
            }

            if ($newAudioPath !== $oldAudioPath) {
                $post->update(['audio_path' => $newAudioPath]);
                if (!empty($oldAudioPath)) {
                    DB::afterCommit(function () use ($oldAudioPath) {
                        $this->deleteLocalMediaFile($oldAudioPath, 'uploads/posts/audios/');
                    });
                }
            }
        }
    }

    /**
     * Delete an old local media file only if it resides inside the expected upload directory.
     */
    protected function deleteLocalMediaFile(string $path, string $allowedPrefix): void
    {
        $normalized = ltrim(str_replace('\\', '/', $path), '/');
        if (str_starts_with($normalized, $allowedPrefix)) {
            $fullPath = public_path($normalized);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }

    /**
     * Delete Post.
     */
    public function destroy(Post $post)
    {
        if (!checkPostOwnership($post)) {
            abort(403, 'Unauthorized action. You can only delete your own posts.');
        }

        DB::transaction(function () use ($post) {
            $post->tags()->detach();
            $post->additionalImages()->delete();
            $post->files()->delete();
            $post->galleryItems()->delete();
            $post->sortedListItems()->delete();
            $post->quizQuestions()->each(fn($q) => $q->answers()->delete());
            $post->quizQuestions()->delete();
            $post->quizResults()->delete();
            $post->comments()->delete();
            $post->delete();
        });

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post deleted successfully!');
    }

    /**
     * Quick-approve a pending post (manage_all_posts only).
     */
    public function approve(Post $post)
    {
        if (!checkUserPermission('manage_all_posts')) {
            abort(403, 'Unauthorized. Only moderators or admins can approve posts.');
        }

        if ((int) $post->status === 0) {
            return back()->with('error', 'Cannot approve a draft post. Publish it first.');
        }

        $post->update([
            'visibility' => 1,
            'is_scheduled' => 0,
            'date_published' => $post->date_published ?? now(),
        ]);

        return back()->with('success', 'Post approved and published!');
    }

    /**
     * Quick-publish an eligible draft or scheduled post.
     */
    public function publish(Post $post)
    {
        if (!checkPostOwnership($post)) {
            abort(403, 'Unauthorized action.');
        }

        if (!checkUserPermission('add_post') && !checkUserPermission('manage_all_posts')) {
            abort(403, 'Unauthorized. Missing publishing permission.');
        }

        if ((int) $post->status === 1 && !$post->is_scheduled) {
            return back()->with('error', 'Post is already published.');
        }

        $post->update([
            'status' => 1,
            'is_scheduled' => 0,
            'date_published' => now(),
        ]);

        return back()->with('success', 'Post published successfully!');
    }

    /**
     * Toggle placement flags (Featured, Slider, Recommended) — manage_all_posts only.
     */
    public function toggleFlag(Request $request, Post $post)
    {
        if (!checkUserPermission('manage_all_posts')) {
            abort(403, 'Unauthorized. Only moderators or admins can change placement flags.');
        }

        $validated = $request->validate([
            'flag' => 'required|in:is_featured,is_slider,is_recommended',
        ]);

        $flag = $validated['flag'];
        $post->update([
            $flag => !$post->{$flag},
        ]);

        return back()->with('success', 'Post placement updated!');
    }

    /**
     * Bulk approve or bulk delete selected posts inside a transaction.
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,delete',
            'post_ids' => 'required|array|min:1',
            'post_ids.*' => 'integer|exists:posts,id',
        ]);

        $action = $validated['action'];
        $postIds = array_values(array_unique(array_map('intval', $validated['post_ids'])));

        if ($action === 'approve' && !checkUserPermission('manage_all_posts')) {
            abort(403, 'Unauthorized. Only moderators or admins can bulk approve posts.');
        }

        $posts = Post::whereIn('id', $postIds)->get();
        if ($posts->count() !== count($postIds)) {
            return back()->with('error', 'One or more selected posts could not be found.');
        }

        if ($action === 'delete') {
            foreach ($posts as $post) {
                if (!checkPostOwnership($post)) {
                    abort(403, 'Unauthorized. You cannot delete another author\'s post.');
                }
            }

            DB::transaction(function () use ($posts) {
                foreach ($posts as $post) {
                    $post->tags()->detach();
                    $post->additionalImages()->delete();
                    $post->files()->delete();
                    $post->galleryItems()->delete();
                    $post->sortedListItems()->delete();
                    $post->quizQuestions()->each(fn ($q) => $q->answers()->delete());
                    $post->quizQuestions()->delete();
                    $post->quizResults()->delete();
                    $post->comments()->delete();
                    $post->delete();
                }
            });

            return back()->with('success', count($posts) . ' posts deleted successfully!');
        }

        DB::transaction(function () use ($posts) {
            foreach ($posts as $post) {
                if ((int) $post->status === 1) {
                    $post->update([
                        'visibility' => 1,
                        'is_scheduled' => 0,
                        'date_published' => $post->date_published ?? now(),
                    ]);
                }
            }
        });

        return back()->with('success', count($posts) . ' posts approved successfully!');
    }
}
