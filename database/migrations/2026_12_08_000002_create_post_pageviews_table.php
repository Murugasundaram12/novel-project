<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('post_pageviews')) {
            Schema::create('post_pageviews', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('post_id')->index();
                $table->unsignedBigInteger('post_user_id')->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent_hash', 64)->nullable();
                $table->string('viewer_key', 80);
                $table->date('view_date')->index();
                $table->timestamps();

                $table->unique(['post_id', 'viewer_key', 'view_date'], 'post_pageviews_unique_daily_viewer');
                $table->index(['view_date', 'post_id'], 'post_pageviews_date_post_idx');
                $table->index(['view_date', 'post_user_id'], 'post_pageviews_date_author_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('post_pageviews');
    }
};
