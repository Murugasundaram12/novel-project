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
        Schema::table('sorted_list_items', function (Blueprint $table) {
            if (!Schema::hasColumn('sorted_list_items', 'image_description')) {
                $table->string('image_description', 500)->nullable()->after('image_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sorted_list_items', function (Blueprint $table) {
            if (Schema::hasColumn('sorted_list_items', 'image_description')) {
                $table->dropColumn('image_description');
            }
        });
    }
};
