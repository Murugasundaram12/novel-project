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
        if (Schema::hasTable('general_settings')) {
            Schema::table('general_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('general_settings', 'show_home_link')) {
                    $table->tinyInteger('show_home_link')->default(1)->after('id');
                }
                if (!Schema::hasColumn('general_settings', 'menu_limit')) {
                    $table->integer('menu_limit')->default(8)->after('show_home_link');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('general_settings')) {
            Schema::table('general_settings', function (Blueprint $table) {
                if (Schema::hasColumn('general_settings', 'show_home_link')) {
                    $table->dropColumn('show_home_link');
                }
                if (Schema::hasColumn('general_settings', 'menu_limit')) {
                    $table->dropColumn('menu_limit');
                }
            });
        }
    }
};

