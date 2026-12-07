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
        if (!Schema::hasTable('pages')) {
            Schema::create('pages', function (Blueprint $table) {
                $table->id();
                $table->integer('lang_id')->default(1)->index();
                $table->string('title', 500);
                $table->string('slug', 500)->nullable()->index();
                $table->text('description')->nullable();
                $table->string('keywords', 500)->nullable();
                $table->longText('content')->nullable();
                $table->string('link', 1000)->nullable();
                $table->integer('page_order')->default(1);
                $table->tinyInteger('visibility')->default(1);
                $table->integer('parent_id')->default(0)->index();
                $table->string('location', 50)->default('main');
                $table->string('page_type', 50)->default('page'); // 'page' or 'link'
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};

