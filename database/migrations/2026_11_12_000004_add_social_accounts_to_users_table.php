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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'facebook_url')) {
                $table->string('facebook_url', 500)->nullable()->after('about_me');
            }
            if (!Schema::hasColumn('users', 'twitter_url')) {
                $table->string('twitter_url', 500)->nullable()->after('facebook_url');
            }
            if (!Schema::hasColumn('users', 'instagram_url')) {
                $table->string('instagram_url', 500)->nullable()->after('twitter_url');
            }
            if (!Schema::hasColumn('users', 'pinterest_url')) {
                $table->string('pinterest_url', 500)->nullable()->after('instagram_url');
            }
            if (!Schema::hasColumn('users', 'linkedin_url')) {
                $table->string('linkedin_url', 500)->nullable()->after('pinterest_url');
            }
            if (!Schema::hasColumn('users', 'vk_url')) {
                $table->string('vk_url', 500)->nullable()->after('linkedin_url');
            }
            if (!Schema::hasColumn('users', 'youtube_url')) {
                $table->string('youtube_url', 500)->nullable()->after('vk_url');
            }
            if (!Schema::hasColumn('users', 'balance')) {
                $table->decimal('balance', 10, 2)->default(0)->after('youtube_url');
            }
            if (!Schema::hasColumn('users', 'total_pageviews')) {
                $table->unsignedBigInteger('total_pageviews')->default(0)->after('balance');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $cols = [
                'facebook_url', 'twitter_url', 'instagram_url',
                'pinterest_url', 'linkedin_url', 'vk_url',
                'youtube_url', 'balance', 'total_pageviews'
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

