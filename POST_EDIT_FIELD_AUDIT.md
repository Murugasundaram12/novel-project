# Complete Post Edit & Update Functionality Audit

**Project:** `D:\xampp-8.2\htdocs\novel-project`  
**Framework:** Laravel 12  
**Audit Mode:** Read-Only Code Audit  
**Date:** 2026-12-09

---

## Executive Summary

The Post Edit → Update workflow (`GET /admin/edit-post/{post}` → `PUT /admin/edit-post/{post}`) uses a single shared controller pair (`PostController::edit()` and `PostController::update()`) and a single Blade template (`resources/views/admin/post/edit.blade.php`) across all seven post formats.

While basic scalar fields (`title`, `title_slug`, `summary`, `keywords`, `content`, `tags`, `optional_url`, `category_id`, `subcategory_id`, `lang_id`, `status`) save properly for standard `article` posts, **12 verified defects** affect media removal, `show_item_numbers`, Gallery item additions/removals, Quiz existing images, Personality Quiz result mapping, Trivia/Personality Quiz item deletions, `old()` validation-failure recovery, and `UpdatePostRequest` parity.

---

## 1. Relevant Files & Methods

| Component | File | Key Methods / Sections |
|---|---|---|
| Routes | `routes/web.php` | `GET /admin/edit-post/{post}` (`admin.posts.edit`, L115), `PUT /admin/edit-post/{post}` (`admin.posts.update`, L116) |
| Controller | `app/Http/Controllers/Admin/PostController.php` | `store(StorePostRequest)` (L226), `edit(Post)` (L566), `update(Request, Post)` (L609), `storePostFiles()` (L950), `syncVideoAndAudioMedia()` (L979), `handleMainImageUpload()` |
| Create Request | `app/Http/Requests/StorePostRequest.php` | `rules()` (L17), `withValidator()` (L65) — **note: `update()` does not use a FormRequest** |
| Model | `app/Models/Post.php` | `$fillable` (L22–56), `$casts` (L58–69), relationships (`category`, `subcategory`, `user`, `tags`, `additionalImages`, `files`, `galleryItems`, `sortedListItems`, `quizQuestions`, `quizResults`) |
| Edit View | `resources/views/admin/post/edit.blade.php` | Form `#post-edit-form` (L45–1464), TinyMCE init & `submit` hook (L1468–1530), JS handlers (L1531–2560) |
| Owner Partial | `resources/views/admin/post/_post_owner_box.blade.php` | `user_id` select (for `manage_all_posts`) or hidden input (L1–30) |
| Frontend View | `resources/views/frontend/post/show.blade.php` | Renders post content, video/audio, gallery, sorted list, quiz, additional images |

---

## 2. Database Tables & Columns Involved

- **`posts`**: `id`, `lang_id`, `title`, `title_slug`, `summary`, `keywords`, `category_id`, `subcategory_id`, `user_id`, `post_type`, `content`, `image_big`, `image_default`, `image_slider`, `image_mid`, `image_small`, `image_url`, `image_description`, `optional_url`, `need_auth`, `is_slider`, `is_featured`, `is_recommended`, `is_breaking`, `is_scheduled`, `visibility`, `show_right_column`, `show_item_numbers`, `status`, `video_url`, `video_embed_code`, `video_path`, `audio_path`, `date_published`.
- **`tags` & `post_tags`**: Synced via `Tag::syncPostTags($post, $request->input('tags'))`.
- **`post_images`**: `post_id`, `image_path`, `image_default` (Additional Images).
- **`post_files`**: `post_id`, `file_path`, `file_name`, `file_size` (Downloadable Files).
- **`gallery_items`**: `post_id`, `title`, `description`, `image_path`, `image_description`, `item_order`.
- **`sorted_list_items`**: `post_id`, `title`, `content`, `image_path`, `image_description`, `item_order`.
- **`post_quiz_questions`**: `post_id`, `question`, `description`, `image_path`, `answer_format`, `question_order`.
- **`post_quiz_answers`**: `question_id`, `post_id`, `answer_text`, `image_path`, `is_correct`, `assigned_result_id`.
- **`post_quiz_results`**: `post_id`, `result_title`, `description`, `image_path`, `min_correct_count`, `max_correct_count`, `result_order`.

---

## 3. Field-by-Field Audit

### A. Working Fields

| Field Label | HTML `name` | DB Table / Column | Loads | Reaches Request | Validation | Persists | Reloads | Notes |
|---|---|---|---|---|---|---|---|---|
| Post Format | `post_type` (hidden) | `posts.post_type` | Yes | Yes | Not changed on update | Preserved | Yes | Intentionally immutable after creation |
| Title | `title` | `posts.title` | Yes | Yes | `required\|string\|max:500` | Yes | Yes | `old()` preserved |
| Slug | `title_slug` | `posts.title_slug` | Yes | Yes | `nullable\|string\|max:500` | Yes | Yes | Uniqueness handled via `Post::generateSlug(..., $post->id)` |
| Summary | `summary` | `posts.summary` | Yes | Yes | `nullable\|string\|max:1000` | Yes | Yes | `old()` preserved |
| Keywords | `keywords` | `posts.keywords` | Yes | Yes | `nullable\|string\|max:500` | Yes | Yes | `old()` preserved |
| Visibility | `visibility` (radio 1/0) | `posts.visibility` | Yes | Yes | `nullable\|boolean` | Yes (if `manage_all_posts`) | Yes | Non-managers retain existing value |
| Show Right Column | `show_right_column` (radio 1/0) | `posts.show_right_column` | Yes | Yes | `nullable\|boolean` | Yes | Yes | Defaults to `true` if omitted |
| Featured / Breaking / Slider / Recommended | `is_featured`, `is_breaking`, `is_slider`, `is_recommended` | `posts.*` | Yes | Yes (when checked) | `nullable\|boolean` | Yes (if `manage_all_posts`) | Yes | `$request->boolean(...)` handles unchecked = `false`; non-managers retain existing values |
| Registered Users Only | `need_auth` | `posts.need_auth` | Yes | Yes | `nullable\|boolean` | Yes | Yes | `$request->boolean('need_auth')` handles unchecked = `false` |
| Tags | `tags` | `tags` / `post_tags` | Yes | Yes | `nullable\|string\|max:1000` | Yes | Yes | Synced via `Tag::syncPostTags()` |
| Optional URL | `optional_url` | `posts.optional_url` | Yes | Yes | `nullable\|url\|max:1000` | Yes | Yes | `old()` preserved |
| Content (Article/Video/Audio) | `content` (`#post-editor`) | `posts.content` | Yes | Yes | `nullable\|string` | Yes | Yes | `tinymce.triggerSave()` runs on `#post-edit-form` submit; sanitized by `sanitizeRichText()` |
| Image Description (Main) | `image_description` | `posts.image_description` | Yes | Yes | `nullable\|string\|max:500` | Yes | Yes | `old()` preserved |
| Post Owner | `user_id` | `posts.user_id` | Yes | Yes | Checked (`User::where('id', ...)->where('status', 1)`) | Yes (if `manage_all_posts`) | Yes | Protected against unauthorized reassignment |
| Submit / Draft Status | `status` (submit button 1/0) | `posts.status` | N/A | Yes | `nullable\|integer\|in:0,1` | Yes | Yes | Works across all formats |
| Video URL | `video_url` | `posts.video_url` | Yes | Yes | `nullable\|url\|max:1000` | Yes | Yes | Can update or clear |
| Video Embed Code | `video_embed_code` | `posts.video_embed_code` | Yes | Yes | Approved HTTPS iframe | Yes | Yes | Sanitized via `sanitizeVideoEmbed()` |

---

### B. Failing Fields

| # | Field Label | HTML `name` | DB Table / Column | Where It Breaks | Root Cause |
|---|---|---|---|---|---|
| 1 | **Show Item Numbers** (Gallery / Sorted List) | Missing in `edit.blade.php` (exists in `create.blade.php` L178 as `show_item_numbers`) | `posts.show_item_numbers` | Blade + Validation + Controller | Input is completely absent in `edit.blade.php`; `show_item_numbers` is missing from `update()` validation and `$updateData`. Existing toggle cannot be changed on edit. |
| 2 | **Quiz Question Existing Image** | `quiz_question_existing_images[]` | `post_quiz_questions.image_path` | `PostController::update()` L885 | Controller sets `$qImg = $qImageUrls[$qIdx] ?? null;` and ignores `quiz_question_existing_images[$qIdx]`. Saving a quiz without re-uploading wipes existing question images to `NULL`. |
| 3 | **Quiz Answer Existing Image** | `quiz_answer_existing_images[q][]` | `post_quiz_answers.image_path` | `PostController::update()` L903 | Controller sets `$aImg = $ansImageUrls[$qIdx][$aIdx] ?? null;` and ignores `quiz_answer_existing_images[$qIdx][$aIdx]`. Saving wipes existing answer images to `NULL`. |
| 4 | **Quiz Result Existing Image** | `quiz_result_existing_images[]` | `post_quiz_results.image_path` | `PostController::update()` L839 | Controller sets `$rImg = $resUrls[$idx] ?? null;` and ignores `quiz_result_existing_images[$idx]`. Saving wipes existing result images to `NULL`. |
| 5 | **Newly Added Gallery Item Content** | `gallery_contents[]` (JS L1648) vs `gallery_descriptions[]` (Blade L334) | `gallery_items.description` | `edit.blade.php` `addGalleryItem()` L1648 | Newly added gallery items create `<textarea name="gallery_contents[]">`, whereas `PostController::update()` L756 reads `$request->input('gallery_descriptions', [])`. Newly added gallery item descriptions are dropped. |
| 6 | **Personality Quiz Result Assignment** | `quiz_answer_results[q][]` | `post_quiz_answers.assigned_result_id` | `edit.blade.php` L851, L1928 + `PostController::update()` L822, L856, L915–921 | `edit.blade.php` emits the **old DB `post_quiz_results.id`** as `<option value>`. `update()` deletes all `quizResults()` and recreates new rows keyed in `$resultMap[$idx]`. `$resultMap[$oldId]` misses and L920 saves the **deleted old `id`** into `assigned_result_id`. |
| 7 | **Main Image Removal (`x` button)** | No removal flag submitted | `posts.image_big`, `image_default`, `image_slider`, `image_mid`, `image_small` | `edit.blade.php` L2495–2500 + `PostController::update()` L712–719 | `clearImage()` only clears the JS preview and `#main_image_input` value; no `remove_main_image` flag is sent and `update()` never clears `image_*` columns unless a new file is uploaded. |
| 8 | **Additional Images Removal & Files Removal** | No delete inputs | `post_images`, `post_files` | `edit.blade.php` L1325–1358 + `PostController::update()` L727–745 | Existing `additionalImages` and `files` render without delete buttons or removal IDs; users can only append new files, never remove existing ones. |
| 9 | **Video / Audio Uploaded File Removal** | No removal flag | `posts.video_path`, `posts.audio_path` | `edit.blade.php` L508–534 + `syncVideoAndAudioMedia()` | Existing `video_path` / `audio_path` can be replaced by uploading a new file, but cannot be removed/cleared (e.g., when switching a Video post from uploaded file to `video_url`). |

---

### C. Partially Working Fields

| # | Field Label | HTML `name` | DB Table / Column | Partial Behavior & Root Cause |
|---|---|---|---|---|
| 1 | **Main Image URL (`image_url`)** | `image_url` | `posts.image_url` | Saves `image_url` to DB, **but** if the post previously had an uploaded local image (`image_default` / `image_big`), `edit.blade.php` L1248 checks `$post->image_default` before `$post->image_url` and keeps displaying the old local file instead of the new `image_url`. |
| 2 | **Language / Category / Subcategory** | `lang_id`, `category_id`, `subcategory_id` | `posts.lang_id`, `category_id`, `subcategory_id` | Persists normally on valid submit, **but** `edit.blade.php` L1379–1404 does not wrap `selected` in `old(...)`, so validation failures revert all three dropdowns to old DB values. Also `loadSubcategories()` does not re-select `old('subcategory_id')` on error reload. |
| 3 | **Date Published & Scheduled Post** | `date_published`, `scheduled_post` | `posts.date_published`, `posts.is_scheduled` | Persists on valid submit, **but**: (a) `edit.blade.php` L1421 & L1428 ignore `old(...)` on validation failure; (b) L1421 pre-fills `now()` even when `$post->date_published` is `null` (unintentionally setting `date_published` on drafts); (c) `is_scheduled = 1` is not validated against `date_published` or `status`. |
| 4 | **Gallery & Sorted List Items (Clear Image / Delete All)** | `gallery_*`, `list_*` | `gallery_items`, `sorted_list_items` | Existing items update and save, **but**: (a) `clearGalleryImage()` / `clearSortedListImage()` fallback to `'images/cards/card-01.jpg'` in `PostController::update()` L776 & L810 instead of allowing an empty/null image; (b) `gallery_images.*` and `quiz_question_images.*` / `quiz_answer_images.*` lack MIME/size validation in `update()`. |
| 5 | **Trivia Quiz Answers (after deleting an answer or question)** | `quiz_correct_answers[q]`, `quiz_answers[q][]` | `post_quiz_answers.is_correct` | `removeQuizAnswer()` (L2062) and `removeQuizQuestion()` remove DOM nodes **without reindexing** `quiz_answers[q][]`, `quiz_answer_existing_images[q][]`, `quiz_answer_image_urls[q][]`, `quiz_answer_images[q][]`, `quiz_correct_answers[q]` radio values, or `quiz_answer_results[q][]`. Deleting a middle question/answer misaligns indices so `is_correct` and answers save against wrong/missing indices. |
| 6 | **Uploaded Video File (`video_file`)** | `video_file` | `posts.video_path` | Admin upload saves `video_path` to DB and replaces old file cleanly, **but** `resources/views/frontend/post/show.blade.php` L484–510 only checks `video_embed_code` and `video_url` and does not render `<video>` for `video_path`. |

---

## 4. Seven-Format Compatibility Matrix

| Format | Scalar & Common Fields | Format-Specific Update Status | Blocking Issues |
|---|---|---|---|
| **1. Article** (`article`) | Works | **Works** (TinyMCE syncs `#post-editor` via `tinymce.triggerSave()`) | Main image removal (`clearImage`), additional images/files removal, `old()` on category/date |
| **2. Gallery** (`gallery`) | Works | **Partial / Broken on Add Item** | `show_item_numbers` missing; `addGalleryItem()` uses `gallery_contents[]` instead of `gallery_descriptions[]`; cleared image falls back to `card-01.jpg`; `gallery_images.*` unvalidated |
| **3. Sorted List** (`sorted_list`) | Works | **Partial** | `show_item_numbers` missing; cleared image falls back to `card-01.jpg` |
| **4. Video** (`video`) | Works | **Partial** | `video_url` & `video_embed_code` & `video_file` save, but `video_path` cannot be cleared without replacing and is not rendered in frontend `show.blade.php` |
| **5. Audio** (`audio`) | Works | **Partial** | `audio_file` replacement works, but existing `audio_path` cannot be removed without uploading another file |
| **6. Trivia Quiz** (`trivia_quiz`) | Works | **Broken on Existing Images & Item Deletion** | Existing question/answer/result images wiped to `NULL` on save; deleting an answer/question does not reindex `quiz_correct_answers[q]` or `quiz_answers[q]` |
| **7. Personality Quiz** (`personality_quiz`) | Works | **Broken on Result Mapping & Existing Images** | Existing images wiped to `NULL` on save; `assigned_result_id` saves deleted old `post_quiz_results.id`; deleting question/answer misaligns `quiz_answer_results[q]` |

---

## 5. Minimal Implementation Plan (For Approval)

1. **Create `UpdatePostRequest`** (or extract shared rules from `StorePostRequest`):
   - Add `show_item_numbers` (`nullable|boolean`), `remove_main_image` (`nullable|boolean`), `remove_video_file` (`nullable|boolean`), `remove_audio_file` (`nullable|boolean`), `remove_additional_images.*` (`integer`), `remove_post_files.*` (`integer`), and MIME/size validation for `gallery_images.*`, `list_images.*`, `quiz_question_images.*`, `quiz_answer_images.*.*`, `quiz_result_images.*`.
2. **Fix `PostController::update()`**:
   - Preserve `quiz_question_existing_images[$qIdx]`, `quiz_answer_existing_images[$qIdx][$aIdx]`, and `quiz_result_existing_images[$idx]` when no new upload/URL is supplied.
   - Persist `show_item_numbers` (`$request->boolean('show_item_numbers')`).
   - Handle `remove_main_image` (clear `image_big`, `image_default`, `image_slider`, `image_mid`, `image_small`, and delete old local files after commit), and clear local `image_*` when a new `image_url` replaces a local upload.
   - Handle `remove_additional_images[]`, `remove_post_files[]`, `remove_video_file`, and `remove_audio_file`.
   - Fix Personality Quiz `assigned_result_id` mapping so index-based values (`idx`) map to `$resultMap[$idx]` cleanly, and old IDs (if sent) are mapped `$oldIdToNewId` before deleting/recreating or matched by index.
   - Stop silently injecting `'images/cards/card-01.jpg'` when a gallery/sorted-list image was explicitly removed.
3. **Fix `resources/views/admin/post/edit.blade.php`**:
   - Change `addGalleryItem()` textarea name from `gallery_contents[]` to `gallery_descriptions[]`.
   - Change Personality Quiz result `<option value>` to use the **0-based result index** (`$rIdx` / `idx`) consistently in both Blade and `getPersonalityResultOptionsHtml()`.
   - Add `reindexQuizQuestions()` and `reindexQuizAnswers()` after `removeQuizQuestion()` / `removeQuizAnswer()` so `quiz_answers[q][]`, `quiz_correct_answers[q]`, `quiz_answer_results[q][]`, and image arrays stay aligned.
   - Add `show_item_numbers` checkbox for `gallery` and `sorted_list`.
   - Add `remove_main_image` hidden input toggled by `clearImage()` / reset on `onFileChange()` / `onUrlInput()`.
   - Add delete buttons (`remove_additional_images[]`, `remove_post_files[]`, `remove_video_file`, `remove_audio_file`).
   - Add `old(...)` support on `lang_id`, `category_id`, `subcategory_id`, `date_published`, `scheduled_post`, and keep `date_published` empty/null when `$post->date_published` is null unless scheduled/published.
4. **Frontend `show.blade.php`** (optional/if in scope):
   - Render `<video controls>` when `$post->video_path` is set and `video_embed_code` / `video_url` are empty.

---

## 6. Phase 4 – Field-by-Field Test Matrix

When approved, add `tests/Feature/PostEditUpdateMatrixTest.php` covering:
1. **Article full-field update**: change `title`, `title_slug`, `summary`, `keywords`, `tags`, `optional_url`, `content`, `category_id`, `subcategory_id`, `lang_id`, `visibility`, `show_right_column`, `is_featured`, `is_breaking`, `is_slider`, `is_recommended`, `need_auth`, `date_published`, `is_scheduled`, `user_id`, `status`; reload Edit page and verify persisted values + frontend output.
2. **Checkbox enable/disable toggle**: uncheck all boolean flags (`is_featured`, `is_breaking`, `is_slider`, `is_recommended`, `need_auth`, `scheduled_post`, `show_item_numbers`) and verify DB flips from `1` to `0`.
3. **Main image replacement & removal**: upload new `main_image`, verify old replaced; trigger `remove_main_image=1`, verify `image_*` cleared; switch to `image_url`, verify Edit preview uses `image_url`.
4. **Additional images & files add/remove**: add and delete `PostImage` and `PostFile` records on Edit.
5. **Gallery update**: update existing items, add new item (`gallery_descriptions[]` persisted), update `show_item_numbers`, delete item, verify reload & frontend.
6. **Sorted List update**: update existing items, add new item, toggle `show_item_numbers`, verify reload & frontend.
7. **Video & Audio update**: update `video_url`, `video_embed_code`, replace/remove `video_file` and `audio_file`.
8. **Trivia Quiz update**: update questions/answers/results **preserving existing images**, delete middle answer/question and verify `is_correct` stays aligned.
9. **Personality Quiz update**: update results & answers **preserving existing images** and verify `assigned_result_id` points to a valid existing `post_quiz_results.id` for the post.
10. **Validation failure preservation**: submit invalid `subcategory_id` or `video_embed_code` and verify `old()` preserves edited `lang_id`, `category_id`, `subcategory_id`, `date_published`, `scheduled_post`, and DB records remain untouched.
