<?php

use App\Models\Article;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Sample;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('website:cleanup-media {--days=30} {--dry-run}', function () {
    $days = max(0, (int) $this->option('days'));
    $dryRun = (bool) $this->option('dry-run');
    $cutoff = now()->subDays($days);
    $disk = Storage::disk('public');

    $referenced = [
        'news' => News::query()->whereNotNull('image')->pluck('image')->filter()->values()->all(),
        'gallery' => Gallery::query()->whereNotNull('image')->pluck('image')->filter()->values()->all(),
        'articles' => Article::query()->whereNotNull('pdf')->pluck('pdf')->filter()->values()->all(),
        'samples' => Sample::query()->whereNotNull('image')->pluck('image')->filter()->values()->all(),
    ];

    $deleted = 0;
    $skipped = 0;

    foreach ($referenced as $directory => $paths) {
        $knownPaths = array_flip($paths);

        foreach ($disk->files($directory) as $file) {
            if (isset($knownPaths[$file])) {
                $skipped++;
                continue;
            }

            $lastModified = $disk->lastModified($file);
            $isOldEnough = $days === 0 || \Illuminate\Support\Carbon::createFromTimestamp($lastModified)->lte($cutoff);

            if (!$isOldEnough) {
                $skipped++;
                continue;
            }

            if ($dryRun) {
                $this->line('[dry-run] removeria: ' . $file);
            } else {
                $disk->delete($file);
                $this->line('removido: ' . $file);
            }

            $deleted++;
        }
    }

    $summary = $dryRun ? 'Simulação concluída.' : 'Limpeza concluída.';
    $this->info($summary . " Removidos: {$deleted}. Mantidos: {$skipped}.");
})->purpose('Remove ficheiros órfãos do portal Website após o prazo configurado');
