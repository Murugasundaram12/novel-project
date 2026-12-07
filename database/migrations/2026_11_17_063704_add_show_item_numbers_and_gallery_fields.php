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
        if (Schema::hasTable('posts') && !Schema::hasColumn('posts', 'show_item_numbers')) {
            Schema::table('posts', function (Blueprint $table) {
                $table->tinyInteger('show_item_numbers')->default(1)->after('show_right_column');
            });
        }

        if (Schema::hasTable('gallery_items') && !Schema::hasColumn('gallery_items', 'image_description')) {
            Schema::table('gallery_items', function (Blueprint $table) {
                $table->string('image_description', 500)->nullable()->after('image_path');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('posts') && Schema::hasColumn('posts', 'show_item_numbers')) {
            Schema::table('posts', function (Blueprint $table) {
                $table->dropColumn('show_item_numbers');
            });
        }

        if (Schema::hasTable('gallery_items') && Schema::hasColumn('gallery_items', 'image_description')) {
            Schema::table('gallery_items', function (Blueprint $table) {
                $table->dropColumn('image_description');
            });
        }
    }
};
