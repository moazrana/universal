<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 * One-off cleanup: strip "MSDS ..." wording from product/category text stored
 * in the database (descriptions added via the admin form or bulk import).
 * Saves through Eloquent so the models' cache-busting hooks still fire.
 *   php artisan content:remove-msds --dry-run   (preview only)
 *   php artisan content:remove-msds
 */
Artisan::command('content:remove-msds {--dry-run : Show what would change without saving}', function () {
    $strip = function (?string $text): ?string {
        if ($text === null || stripos($text, 'msds') === false) {
            return $text;
        }

        // Clause form first, e.g. "..., with MSDS provided on request."
        $text = preg_replace('/,\s*(?:with\s+)?MSDS(?:\s*\/\s*SDS)?\s+(?:is\s+)?(?:provided|available)(?:\s+on\s+request)?/i', '', $text);
        // Any remaining sentence that mentions MSDS is dropped whole.
        $text = preg_replace('/[^.!?\n]*\bMSDS\b[^.!?\n]*[.!?]?[ \t]*/i', '', $text);
        // Tidy leftover blank lines / double spaces.
        $text = preg_replace("/\n{3,}/", "\n\n", $text);
        $text = preg_replace('/[ \t]{2,}/', ' ', $text);

        return trim($text);
    };

    $targets = [
        Product::class => ['short_description', 'description', 'meta_title', 'meta_description'],
        Category::class => ['description', 'meta_title', 'meta_description'],
    ];

    $changed = 0;
    foreach ($targets as $model => $columns) {
        $model::query()->where(function ($q) use ($columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'like', '%msds%');
            }
        })->each(function ($record) use ($columns, $strip, &$changed) {
            foreach ($columns as $column) {
                $record->{$column} = $strip($record->{$column});
            }
            if ($record->isDirty()) {
                $changed++;
                $this->line(class_basename($record).' #'.$record->id.' '.$record->name.': '.implode(', ', array_keys($record->getDirty())));
                if (! $this->option('dry-run')) {
                    $record->save();
                }
            }
        });
    }

    $this->info($this->option('dry-run')
        ? "{$changed} record(s) would be updated (dry run, nothing saved)."
        : "{$changed} record(s) updated.");
})->purpose('Remove MSDS wording from product and category text in the database');
