<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('competitions')) {
            Schema::create('competitions', function (Blueprint $table) {
                $table->id();
                $table->string('title', 255);
                $table->string('slug', 191)->unique();
                $table->string('badge_text', 100)->nullable();
                $table->unsignedBigInteger('category_id')->nullable()->index();
                $table->text('description')->nullable();
                $table->longText('rules')->nullable();
                $table->string('prize_pool', 100)->nullable();
                $table->string('cover_image', 500)->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->string('status', 30)->default('live')->index();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('competition_entries')) {
            Schema::create('competition_entries', function (Blueprint $table) {
                $table->id();
                $table->foreignId('competition_id')->constrained('competitions')->cascadeOnDelete();
                $table->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('status', 30)->default('pending')->index();
                $table->boolean('is_winner')->default(false)->index();
                $table->unsignedTinyInteger('winner_rank')->nullable();
                $table->string('winner_title', 100)->nullable();
                $table->text('admin_note')->nullable();
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();

                $table->unique(['competition_id', 'post_id'], 'comp_entry_unique_post');
            });
        }

        if (!Schema::hasTable('competition_reviews')) {
            Schema::create('competition_reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('competition_id')->constrained('competitions')->cascadeOnDelete();
                $table->unsignedBigInteger('post_id')->nullable()->index();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->unsignedTinyInteger('rating')->default(5);
                $table->text('review_text');
                $table->string('status', 20)->default('approved')->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('discussions')) {
            Schema::create('discussions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('competition_id')->nullable()->index();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('title', 255);
                $table->string('slug', 191)->unique();
                $table->longText('body');
                $table->unsignedInteger('views_count')->default(0);
                $table->boolean('is_pinned')->default(false)->index();
                $table->string('status', 20)->default('open')->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('discussion_replies')) {
            Schema::create('discussion_replies', function (Blueprint $table) {
                $table->id();
                $table->foreignId('discussion_id')->constrained('discussions')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->text('body');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('discussion_replies');
        Schema::dropIfExists('discussions');
        Schema::dropIfExists('competition_reviews');
        Schema::dropIfExists('competition_entries');
        Schema::dropIfExists('competitions');
    }
};
