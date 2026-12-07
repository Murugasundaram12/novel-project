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
        Schema::create('categories', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('lang_id')->default(1);
            $table->string('name', 255)->nullable();
            $table->string('name_slug', 255)->nullable()->index();
            $table->integer('parent_id')->default(0)->index();
            $table->string('description', 500)->nullable();
            $table->string('keywords', 500)->nullable();
            $table->string('color', 255)->nullable();
            $table->string('block_type', 255)->nullable();
            $table->integer('category_order')->default(0);
            $table->tinyInteger('show_at_homepage')->default(1);
            $table->tinyInteger('show_on_menu')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

