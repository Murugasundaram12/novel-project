# Post Edit & Update – Complete 15-Issue Fix & Regression Report

**Project:** `D:\xampp-8.2\htdocs\novel-project`  
**Framework:** Laravel 12  
**Date:** 2026-12-09  
**Pre-Implementation Git HEAD:** `78aaae44a1e0dfc61922d132f3711f0964b8dba6`  
**Verified DB Backup:** `novelproject_pre_post_edit_fix.sql` (`426,974` bytes)

---

## 1. All 15 Issues & Implemented Fixes

### Phase 1 – 9 Failing Issues

1. **`show_item_numbers` (Gallery / Sorted List)**
   - Added `show_item_numbers` checkbox in `resources/views/admin/post/edit.blade.php` for `gallery` and `sorted_list` with `old('show_item_numbers', $post->show_item_numbers)`.
   - Added `'show_item_numbers' => 'nullable|boolean'` in `UpdatePostRequest` and persisted `$request->boolean('show_item_numbers')` for `gallery`/`sorted_list` in `PostController::update()`.
2. **Existing Quiz Images (`quiz_question_existing_images[]`, `quiz_answer_existing_images[][]`, `quiz_result_existing_images[]`)**
   - Updated `PostController::update()` to fall back to `quiz_result_existing_images[$idx]`, `quiz_question_existing_images[$qIdx]`, and `quiz_answer_existing_images[$qIdx][$aIdx]` whenever no new upload or URL is submitted.
3. **Newly Added Gallery Item Description (`gallery_contents[]` vs `gallery_descriptions[]`)**
   - Fixed `addGalleryItem()` in `edit.blade.php` to emit `name="gallery_descriptions[]"` matching the existing items and `PostController::update()`.
4. **Personality Quiz Result Assignment (`quiz_answer_results`)**
   - Changed `edit.blade.php` (Blade loop + `getPersonalityResultOptionsHtml()`) to use the 0-based result index (`$rIdx` / `idx`) as `<option value>`.
   - Updated `PostController::update()` to map both index-based values (`$resultMap[$selVal]`) and any legacy `quiz_result_ids` (`$oldResultIdMap[$selVal]`) to the newly created `PostQuizResult->id`, never storing deleted IDs.
5. **Main Image Removal (`remove_main_image`)**
   - Added `<input type="hidden" name="remove_main_image" x-model="removeMainImage">` in `edit.blade.php` (`clearImage()` sets `'1'`, `onFileChange()` / `onUrlInput()` reset `'0'`).
   - Updated `PostController::update()` to clear `image_big`, `image_default`, `image_slider`, `image_mid`, `image_small`, and `image_url`, and delete old local files via `DB::afterCommit()` + `deleteLocalMediaFile(..., 'uploads/posts/')`.
6. **Additional Images Removal (`remove_additional_images[]`)**
   - Added per-thumbnail removal checkboxes (`name="remove_additional_images[]"`) in `edit.blade.php`.
   - Updated `PostController::update()` to delete only matching `PostImage` rows scoped by `post_id = $post->id` and unlink local files after commit (`uploads/posts/additional/`).
7. **Downloadable Files Removal (`remove_post_files[]`)**
   - Added per-file removal checkboxes (`name="remove_post_files[]"`) in `edit.blade.php`.
   - Updated `PostController::update()` to delete only matching `PostFile` rows scoped by `post_id = $post->id` and unlink local files after commit (`uploads/posts/files/`).
8. **Video / Audio Uploaded File Removal (`remove_video_file`, `remove_audio_file`)**
   - Added removal checkboxes in `edit.blade.php` when `$post->video_path` or `$post->audio_path` exists.
   - Updated `PostController::syncVideoAndAudioMedia()` to clear `video_path` / `audio_path` when requested and unlink old files after commit (`uploads/posts/videos/`, `uploads/posts/audios/`).
9. **Quiz Question & Answer Removal Reindexing**
   - Implemented `removeQuizQuestion(btn)`, `reindexQuizQuestions()`, and `reindexQuizAnswers(grid, qIdx)` in `edit.blade.php` so `quiz_answers[q][]`, `quiz_correct_answers[q]` (radio values), `quiz_answer_results[q][]`, and image inputs remain contiguous and aligned after deletions.

### Phase 2 – 6 Partially Working Issues

10. **Image URL Priority (`image_url` vs `image_default`)**
    - When a new `image_url` replaces an existing local upload in `PostController::update()`, `image_big`..`image_small` are cleared to `null` and old local files are deleted after commit, ensuring `edit.blade.php` and frontend views display `image_url`.
11. **Language / Category / Subcategory `old()` Preservation**
    - Added `old('lang_id', ...)`, `old('category_id', ...)`, and `old('subcategory_id', ...)` in `edit.blade.php`.
12. **Published Date / Scheduled Post Preservation**
    - Added `old('date_published', ...)` and `old('scheduled_post', ...)` in `edit.blade.php`, removed the silent `now()` fallback on null-date drafts, and parsed submitted `date_published` via `Carbon::parse()`.
13. **Gallery / Sorted List / Quiz Image Validation & Empty Image Handling**
    - Removed `'images/cards/card-01.jpg'` fallback on cleared Gallery/Sorted List items (`''` for `gallery_items.image_path`, `null` for `sorted_list_items.image_path`).
    - Added MIME/size validation (`image|mimes:jpeg,png,jpg,webp,gif|max:5120`) in `UpdatePostRequest` for `gallery_images.*`, `list_images.*`, `quiz_question_images.*`, `quiz_answer_images.*.*`, and `quiz_result_images.*`.
14. **Quiz Question / Answer Deletion Alignment**
    - Verified via `reindexQuizQuestions()` and `reindexQuizAnswers()` across both Trivia Quiz and Personality Quiz.
15. **Uploaded Video Rendering (`video_path`)**
    - Updated `resources/views/frontend/post/show.blade.php` to render `<video controls preload="metadata"><source src="{{ asset($post->video_path) }}"></video>` when `$post->video_path` is set and `video_embed_code` / `video_url` are empty.

---

## 2. Exact Files Created / Modified

- **Created:** `app/Http/Requests/UpdatePostRequest.php`
- **Modified:** `app/Http/Controllers/Admin/PostController.php`
- **Modified:** `resources/views/admin/post/edit.blade.php`
- **Modified:** `resources/views/frontend/post/show.blade.php`
- **Created:** `tests/Feature/PostEditUpdateRegressionTest.php`

---

## 3. Database Migrations

- **None.** Existing schema preserved without migrations.

---

## 4. Field-by-Field Test Results (`PostEditUpdateRegressionTest`)

Ran `php artisan test tests/Feature/PostEditUpdateRegressionTest.php`: **7 passed (103 assertions)**.

- `article_common_fields_booleans_and_publishing_persist_and_reload` — PASS
- `main_image_replacement_url_priority_and_removal_plus_additional_images_and_files` — PASS
- `gallery_and_sorted_list_update_show_item_numbers_and_new_items` — PASS
- `video_and_audio_upload_removal_and_frontend_video_rendering` — PASS
- `trivia_quiz_preserves_existing_images_and_correct_answer_after_edit` — PASS
- `personality_quiz_assigns_answers_to_recreated_result_ids_and_preserves_images` — PASS
- `validation_failure_preserves_old_inputs_and_existing_media_and_enforces_security` — PASS

---

## 5. Create Functionality Regression Results (`PostAndCommentSystemTest`)

Ran `php artisan test tests/Feature/PostAndCommentSystemTest.php`: **17 passed (128 assertions)**, including `store_article_post_with_tags_and_slug`, `store_gallery_post_with_items`, `store_video_post`, `store_trivia_quiz_post_with_questions`, and `add_post_page_loads_for_all_seven_formats`.

---

## 6. Security & Media Cleanup Results

- **PHP Syntax Checks:** `php -l app/Http/Requests/UpdatePostRequest.php` and `php -l app/Http/Controllers/Admin/PostController.php` — 0 syntax errors.
- **Ownership & Privilege Enforcement:** `UpdatePostRequest::authorize()` and `PostController::update()` enforce `checkPostOwnership($post)` (HTTP 403 for unauthorized authors) and gate `user_id`, `is_featured`, `is_breaking`, `is_slider`, `is_recommended`, and `visibility` behind `manage_all_posts`.
- **Safe Media Cleanup:** All physical deletions are scoped to `post_id`, restricted to expected upload prefixes via `deleteLocalMediaFile()`, and executed only inside `DB::afterCommit()`. Failed validations and DB rollbacks preserve existing media.

---

## 7. Full PHPUnit Result

Ran `php artisan test`: **175 passed (1,790 assertions)**, 0 failures, 0 skipped.

---

## 8. Live Browser Verification (`http://127.0.0.1:8000`)

- Verified in read-only mode on `/admin/posts` and Edit Post pages `/admin/edit-post/22` and `/admin/edit-post/13` (session `author02`):
  - TinyMCE initialized (`hasTinymce: true`, `tinymceEditorCount: 1`), `remove_main_image` hidden input (`value="0"`), `date_published`, and `category_id` populated.
  - Desktop (`1280×800`): `document.documentElement.scrollWidth = 1265 <= 1280`.
  - Mobile (`375×812`): `document.documentElement.scrollWidth = 375`, `document.body.scrollWidth = 375`.
  - Console errors: `0`; failed network requests (`>= 400`): `0` out of `141` requests.

---

## 9. Remaining Limitations

- In the active live browser session (`author02`), only `Article` posts (`#22`, `#13`) existed in `/admin/posts`, so live DOM verification in Chrome covered `Article` edit pages while `Gallery`, `Sorted List`, `Video`, `Audio`, `Trivia Quiz`, and `Personality Quiz` edit/update flows were verified via automated feature tests (`PostEditUpdateRegressionTest` + `PostAndCommentSystemTest`).
- If validation fails after a user switches `category_id` to a different parent category, `loadSubcategories()` only runs on `onchange`, so the server-rendered `$subcategories` list in `edit()` reflects the saved `$post->category_id` until changed.
