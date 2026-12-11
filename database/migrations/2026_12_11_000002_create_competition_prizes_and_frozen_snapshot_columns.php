<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('competition_prizes')) {
            Schema::create('competition_prizes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('competition_id')->constrained('competitions')->cascadeOnDelete();
                $table->unsignedInteger('position');
                $table->string('title', 120);
                $table->decimal('amount', 12, 2)->default(0);
                $table->string('currency', 10)->default('INR');
                $table->timestamps();

                $table->unique(['competition_id', 'position'], 'comp_prizes_unique_position');
            });
        }

        Schema::table('competition_entries', function (Blueprint $table) {
            if (Schema::hasColumn('competition_entries', 'winner_rank')) {
                $table->unsignedInteger('winner_rank')->nullable()->change();
            }
            if (! Schema::hasColumn('competition_entries', 'frozen_prize_position')) {
                $table->unsignedInteger('frozen_prize_position')->nullable()->after('frozen_reactions');
            }
            if (! Schema::hasColumn('competition_entries', 'frozen_prize_title')) {
                $table->string('frozen_prize_title', 120)->nullable()->after('frozen_prize_position');
            }
            if (! Schema::hasColumn('competition_entries', 'frozen_prize_amount')) {
                $table->decimal('frozen_prize_amount', 12, 2)->nullable()->after('frozen_prize_title');
            }
            if (! Schema::hasColumn('competition_entries', 'frozen_prize_currency')) {
                $table->string('frozen_prize_currency', 10)->nullable()->after('frozen_prize_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('competition_entries', function (Blueprint $table) {
            $cols = ['frozen_prize_position', 'frozen_prize_title', 'frozen_prize_amount', 'frozen_prize_currency'];
            $existing = array_values(array_filter($cols, fn ($c) => Schema::hasColumn('competition_entries', $c)));
            if (! empty($existing)) {
                $table->dropColumn($existing);
            }
        });

        Schema::dropIfExists('competition_prizes');
    }
};
