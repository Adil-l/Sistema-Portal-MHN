<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_inline_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('news_id')->constrained('news')->cascadeOnDelete();
            $table->string('image');
            $table->string('alt', 180)->nullable();
            $table->string('caption', 220)->nullable();
            $table->unsignedSmallInteger('insert_after')->nullable();
            $table->unsignedSmallInteger('display_order')->default(1);
            $table->timestamps();

            $table->index(['news_id', 'display_order']);
        });

        $legacyFields = [
            'inline_image_primary' => [
                'alt' => 'inline_image_primary_alt',
                'caption' => 'inline_image_primary_caption',
                'insert_after' => 'inline_image_primary_insert_after',
            ],
            'inline_image_secondary' => [
                'alt' => 'inline_image_secondary_alt',
                'caption' => 'inline_image_secondary_caption',
                'insert_after' => 'inline_image_secondary_insert_after',
            ],
        ];

        DB::table('news')->orderBy('id')->get()->each(function (object $news) use ($legacyFields): void {
            $orderedFields = $this->normalizeLegacyOrder($news->inline_images_order ?? null, array_keys($legacyFields));
            $displayOrder = 1;
            $createdAt = $news->created_at ?? now();
            $updatedAt = $news->updated_at ?? $createdAt;

            foreach ($orderedFields as $field) {
                $path = trim((string) ($news->{$field} ?? ''));

                if ($path === '') {
                    continue;
                }

                $meta = $legacyFields[$field];

                DB::table('news_inline_images')->insert([
                    'news_id' => $news->id,
                    'image' => $path,
                    'alt' => $this->normalizeOptionalText($news->{$meta['alt']} ?? null),
                    'caption' => $this->normalizeOptionalText($news->{$meta['caption']} ?? null),
                    'insert_after' => $this->normalizeInsertAfter($news->{$meta['insert_after']} ?? null),
                    'display_order' => $displayOrder,
                    'created_at' => $createdAt,
                    'updated_at' => $updatedAt,
                ]);

                $displayOrder += 1;
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_inline_images');
    }

    /**
     * @param array<int, string> $fallback
     * @return array<int, string>
     */
    private function normalizeLegacyOrder(mixed $value, array $fallback): array
    {
        $items = [];

        if (is_string($value) && trim($value) !== '') {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                $items = $decoded;
            } else {
                $items = preg_split('/\s*,\s*/', $value, -1, PREG_SPLIT_NO_EMPTY) ?: [];
            }
        }

        $ordered = [];

        foreach ($items as $item) {
            if (!is_string($item) || !in_array($item, $fallback, true) || in_array($item, $ordered, true)) {
                continue;
            }

            $ordered[] = $item;
        }

        foreach ($fallback as $field) {
            if (!in_array($field, $ordered, true)) {
                $ordered[] = $field;
            }
        }

        return $ordered;
    }

    private function normalizeOptionalText(mixed $value): ?string
    {
        $text = trim((string) ($value ?? ''));

        return $text !== '' ? $text : null;
    }

    private function normalizeInsertAfter(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        $position = (int) $value;

        return $position >= 1 ? min(100, $position) : null;
    }
};
