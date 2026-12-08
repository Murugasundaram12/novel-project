<?php

namespace App\Console\Commands;

use App\Models\GalleryItem;
use App\Models\Post;
use App\Models\PostQuizQuestion;
use App\Models\PostQuizResult;
use App\Models\SortedListItem;
use App\Services\HtmlSanitizerService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SanitizeLegacyPostContentCommand extends Command
{
    protected $signature = 'posts:sanitize-content
                            {--dry-run : Scan and report records that would be updated without modifying the database}
                            {--force : Skip confirmation prompt when applying updates}';

    protected $description = 'Safely sanitize legacy post content and format-specific rich-text descriptions using HtmlSanitizerService.';

    public function handle(HtmlSanitizerService $sanitizer): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');

        $targets = [
            'posts' => [Post::class, ['content' => 'rich', 'video_embed_code' => 'embed']],
            'gallery_items' => [GalleryItem::class, ['description' => 'rich']],
            'sorted_list_items' => [SortedListItem::class, ['content' => 'rich']],
            'post_quiz_questions' => [PostQuizQuestion::class, ['description' => 'rich']],
            'post_quiz_results' => [PostQuizResult::class, ['description' => 'rich']],
        ];

        $pendingCounts = [];
        $totalPending = 0;

        foreach ($targets as $label => [$modelClass, $fields]) {
            $count = 0;
            $modelClass::query()->orderBy('id')->chunkById(100, function ($rows) use (&$count, $fields, $sanitizer) {
                foreach ($rows as $row) {
                    if ($this->computeSanitizedUpdates($row, $fields, $sanitizer) !== []) {
                        $count++;
                    }
                }
            });
            $pendingCounts[$label] = $count;
            $totalPending += $count;
            $this->line(sprintf(' - %s: %d record(s) need sanitization', $label, $count));
        }

        $this->info(sprintf('Total records requiring sanitization: %d', $totalPending));

        if ($dryRun || $totalPending === 0) {
            if ($dryRun) {
                $this->comment('Dry-run mode enabled. No database changes were made.');
            }
            return self::SUCCESS;
        }

        if (!$force && !$this->confirm("Update {$totalPending} record(s) in the database?")) {
            $this->warn('Aborted. No database changes were made.');
            return self::SUCCESS;
        }

        $updatedTotal = 0;

        foreach ($targets as $label => [$modelClass, $fields]) {
            if ($pendingCounts[$label] === 0) {
                continue;
            }

            $modelClass::query()->orderBy('id')->chunkById(100, function ($rows) use (&$updatedTotal, $fields, $sanitizer) {
                DB::transaction(function () use ($rows, &$updatedTotal, $fields, $sanitizer) {
                    foreach ($rows as $row) {
                        $updates = $this->computeSanitizedUpdates($row, $fields, $sanitizer);
                        if ($updates !== []) {
                            $row->update($updates);
                            $updatedTotal++;
                        }
                    }
                });
            });
        }

        $this->info("Sanitization complete. Updated {$updatedTotal} record(s).");

        return self::SUCCESS;
    }

    /**
     * @param array<string, string> $fields
     * @return array<string, ?string>
     */
    protected function computeSanitizedUpdates(object $row, array $fields, HtmlSanitizerService $sanitizer): array
    {
        $updates = [];

        foreach ($fields as $column => $mode) {
            $original = $row->{$column};
            if ($original === null || trim((string) $original) === '') {
                continue;
            }

            $sanitized = $mode === 'embed'
                ? $sanitizer->sanitizeVideoEmbed((string) $original)
                : $sanitizer->sanitizeRichText((string) $original);

            if ($sanitized !== $original) {
                $updates[$column] = $sanitized;
            }
        }

        return $updates;
    }
}
