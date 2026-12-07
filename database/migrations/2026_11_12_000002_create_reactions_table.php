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
        if (!Schema::hasTable('reactions')) {
            Schema::create('reactions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('post_id')->index();
                $table->integer('re_like')->default(0);
                $table->integer('re_dislike')->default(0);
                $table->integer('re_love')->default(0);
                $table->integer('re_funny')->default(0);
                $table->integer('re_angry')->default(0);
                $table->integer('re_sad')->default(0);
                $table->integer('re_wow')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reactions');
    }
};

