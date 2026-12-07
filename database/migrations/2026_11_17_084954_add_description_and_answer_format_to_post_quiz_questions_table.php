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
        Schema::table('post_quiz_questions', function (Blueprint $table) {
            if (!Schema::hasColumn('post_quiz_questions', 'description')) {
                $table->longText('description')->nullable()->after('question');
            }
            if (!Schema::hasColumn('post_quiz_questions', 'answer_format')) {
                $table->string('answer_format', 50)->default('small_boxes')->after('image_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('post_quiz_questions', function (Blueprint $table) {
            if (Schema::hasColumn('post_quiz_questions', 'description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('post_quiz_questions', 'answer_format')) {
                $table->dropColumn('answer_format');
            }
        });
    }
};
