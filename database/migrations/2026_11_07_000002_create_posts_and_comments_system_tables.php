<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. General Settings (if not exists)
        if (!Schema::hasTable('general_settings')) {
            Schema::create('general_settings', function (Blueprint $table) {
                $table->id();
                $table->tinyInteger('comment_system')->default(1);
                $table->tinyInteger('comment_approval_system')->default(1);
                $table->tinyInteger('post_format_article')->default(1);
                $table->tinyInteger('post_format_gallery')->default(1);
                $table->tinyInteger('post_format_sorted_list')->default(1);
                $table->tinyInteger('post_format_video')->default(1);
                $table->tinyInteger('post_format_audio')->default(1);
                $table->tinyInteger('post_format_trivia_quiz')->default(1);
                $table->tinyInteger('post_format_personality_quiz')->default(1);
                $table->timestamps();
            });
        }

        // 2. Posts Table
        if (!Schema::hasTable('posts')) {
            Schema::create('posts', function (Blueprint $table) {
                $table->id();
                $table->integer('lang_id')->default(1);
                $table->string('title', 500);
                $table->string('title_slug', 500)->index();
                $table->text('summary')->nullable();
                $table->string('keywords', 500)->nullable();
                $table->unsignedBigInteger('category_id')->nullable()->index();
                $table->unsignedBigInteger('subcategory_id')->nullable()->index();
                $table->unsignedBigInteger('user_id')->default(1)->index();
                $table->string('post_type', 50)->default('article')->index(); // article, gallery, sorted_list, video, audio, trivia_quiz, personality_quiz
                $table->longText('content')->nullable();
                $table->string('image_big', 500)->nullable();
                $table->string('image_default', 500)->nullable();
                $table->string('image_slider', 500)->nullable();
                $table->string('image_mid', 500)->nullable();
                $table->string('image_small', 500)->nullable();
                $table->string('image_url', 1000)->nullable();
                $table->string('image_description', 500)->nullable();
                $table->string('optional_url', 1000)->nullable();
                $table->bigInteger('pageviews')->default(0);
                $table->tinyInteger('need_auth')->default(0);
                $table->tinyInteger('is_slider')->default(0);
                $table->tinyInteger('is_featured')->default(0);
                $table->tinyInteger('is_recommended')->default(0);
                $table->tinyInteger('is_breaking')->default(0);
                $table->tinyInteger('is_scheduled')->default(0);
                $table->tinyInteger('visibility')->default(1);
                $table->tinyInteger('show_right_column')->default(1);
                $table->tinyInteger('status')->default(1); // 1 = Published, 0 = Draft
                $table->string('video_url', 1000)->nullable();
                $table->text('video_embed_code')->nullable();
                $table->string('video_path', 500)->nullable();
                $table->string('audio_path', 500)->nullable();
                $table->timestamp('date_published')->nullable();
                $table->timestamps();
            });
        }

        // 3. Post Additional Images
        if (!Schema::hasTable('post_images')) {
            Schema::create('post_images', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('post_id')->index();
                $table->string('image_path', 500);
                $table->string('image_default', 500)->nullable();
                $table->string('image_big', 500)->nullable();
                $table->timestamps();
            });
        }

        // 4. Post Downloadable Files
        if (!Schema::hasTable('post_files')) {
            Schema::create('post_files', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('post_id')->index();
                $table->string('file_path', 500);
                $table->string('file_name', 255);
                $table->string('file_size', 100)->nullable();
                $table->timestamps();
            });
        }

        // 5. Tags & Post Tags
        if (!Schema::hasTable('tags')) {
            Schema::create('tags', function (Blueprint $table) {
                $table->id();
                $table->string('tag', 255);
                $table->string('tag_slug', 255)->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('post_tags')) {
            Schema::create('post_tags', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('post_id')->index();
                $table->unsignedBigInteger('tag_id')->index();
            });
        }

        // 6. Comments Table
        if (!Schema::hasTable('comments')) {
            Schema::create('comments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('parent_id')->default(0)->index();
                $table->unsignedBigInteger('post_id')->nullable()->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('name', 255);
                $table->string('email', 255);
                $table->text('comment');
                $table->string('ip_address', 45)->nullable();
                $table->integer('like_count')->default(0);
                $table->tinyInteger('status')->default(1); // 0 = Pending, 1 = Approved
                $table->timestamps();
            });
        }

        // 7. Gallery Items Table
        if (!Schema::hasTable('gallery_items')) {
            Schema::create('gallery_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('post_id')->index();
                $table->string('title', 500)->nullable();
                $table->text('description')->nullable();
                $table->string('image_path', 500);
                $table->integer('item_order')->default(1);
                $table->timestamps();
            });
        }

        // 8. Sorted List Items Table
        if (!Schema::hasTable('sorted_list_items')) {
            Schema::create('sorted_list_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('post_id')->index();
                $table->string('title', 500);
                $table->longText('content')->nullable();
                $table->string('image_path', 500)->nullable();
                $table->integer('item_order')->default(1);
                $table->timestamps();
            });
        }

        // 9. Post Quiz Questions
        if (!Schema::hasTable('post_quiz_questions')) {
            Schema::create('post_quiz_questions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('post_id')->index();
                $table->text('question');
                $table->string('image_path', 500)->nullable();
                $table->integer('question_order')->default(1);
                $table->timestamps();
            });
        }

        // 10. Post Quiz Answers
        if (!Schema::hasTable('post_quiz_answers')) {
            Schema::create('post_quiz_answers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('question_id')->index();
                $table->unsignedBigInteger('post_id')->index();
                $table->text('answer_text');
                $table->string('image_path', 500)->nullable();
                $table->tinyInteger('is_correct')->default(0); // Trivia quiz
                $table->unsignedBigInteger('assigned_result_id')->nullable(); // Personality quiz
                $table->timestamps();
            });
        }

        // 11. Post Quiz Results
        if (!Schema::hasTable('post_quiz_results')) {
            Schema::create('post_quiz_results', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('post_id')->index();
                $table->string('result_title', 500);
                $table->text('description')->nullable();
                $table->string('image_path', 500)->nullable();
                $table->integer('min_correct_count')->default(0);
                $table->integer('max_correct_count')->default(0);
                $table->integer('result_order')->default(1);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_quiz_results');
        Schema::dropIfExists('post_quiz_answers');
        Schema::dropIfExists('post_quiz_questions');
        Schema::dropIfExists('sorted_list_items');
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('post_tags');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('post_files');
        Schema::dropIfExists('post_images');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('general_settings');
    }
};

