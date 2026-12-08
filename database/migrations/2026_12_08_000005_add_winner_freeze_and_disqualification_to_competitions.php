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
        Schema::table('competitions', function (Blueprint $table) {
            if (!Schema::hasColumn('competitions', 'frozen_at')) {
                $table->timestamp('frozen_at')->nullable()->after('status')->index();
            }
            if (!Schema::hasColumn('competitions', 'frozen_by')) {
                $table->foreignId('frozen_by')->nullable()->after('frozen_at')->constrained('users')->nullOnDelete();
            }
        });

        Schema::table('competition_entries', function (Blueprint $table) {
            if (!Schema::hasColumn('competition_entries', 'is_disqualified')) {
                $table->boolean('is_disqualified')->default(false)->after('winner_title')->index();
            }
            if (!Schema::hasColumn('competition_entries', 'disqualification_reason')) {
                $table->text('disqualification_reason')->nullable()->after('is_disqualified');
            }
            if (!Schema::hasColumn('competition_entries', 'disqualified_by')) {
                $table->foreignId('disqualified_by')->nullable()->after('disqualification_reason')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('competition_entries', 'disqualified_at')) {
                $table->timestamp('disqualified_at')->nullable()->after('disqualified_by');
            }
            if (!Schema::hasColumn('competition_entries', 'frozen_rank')) {
                $table->unsignedInteger('frozen_rank')->nullable()->after('disqualified_at')->index();
            }
            if (!Schema::hasColumn('competition_entries', 'frozen_score')) {
                $table->decimal('frozen_score', 6, 1)->nullable()->after('frozen_rank');
            }
            if (!Schema::hasColumn('competition_entries', 'frozen_views')) {
                $table->unsignedBigInteger('frozen_views')->nullable()->after('frozen_score');
            }
            if (!Schema::hasColumn('competition_entries', 'frozen_comments')) {
                $table->unsignedBigInteger('frozen_comments')->nullable()->after('frozen_views');
            }
            if (!Schema::hasColumn('competition_entries', 'frozen_reactions')) {
                $table->unsignedBigInteger('frozen_reactions')->nullable()->after('frozen_comments');
            }
        });

        if (!Schema::hasTable('competition_audit_logs')) {
            Schema::create('competition_audit_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('competition_id')->constrained('competitions')->cascadeOnDelete();
                $table->foreignId('competition_entry_id')->nullable()->constrained('competition_entries')->nullOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('action', 60)->index();
                $table->json('previous_values')->nullable();
                $table->json('new_values')->nullable();
                $table->text('reason')->nullable();
                $table->timestamp('created_at')->nullable()->index();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competition_audit_logs');

        Schema::table('competition_entries', function (Blueprint $table) {
            if (Schema::hasColumn('competition_entries', 'disqualified_by')) {
                $table->dropConstrainedForeignId('disqualified_by');
            }
            $columns = [
                'is_disqualified',
                'disqualification_reason',
                'disqualified_at',
                'frozen_rank',
                'frozen_score',
                'frozen_views',
                'frozen_comments',
                'frozen_reactions',
            ];
            $existing = array_values(array_filter($columns, fn ($c) => Schema::hasColumn('competition_entries', $c)));
            if (!empty($existing)) {
                $table->dropColumn($existing);
            }
        });

        Schema::table('competitions', function (Blueprint $table) {
            if (Schema::hasColumn('competitions', 'frozen_by')) {
                $table->dropConstrainedForeignId('frozen_by');
            }
            if (Schema::hasColumn('competitions', 'frozen_at')) {
                $table->dropColumn('frozen_at');
            }
        });
    }
};
