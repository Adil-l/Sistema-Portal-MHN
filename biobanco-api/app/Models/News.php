<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class News extends Model
{
    public const LAYOUT_HEADLINE_STACK = 'headline_stack';
    public const LAYOUT_SPOTLIGHT_SPLIT = 'spotlight_split';
    public const DEFAULT_INLINE_IMAGE_SIZE = 'medium';
    public const DEFAULT_TITLE_FONT_SIZE = 34;
    public const DEFAULT_SUMMARY_FONT_SIZE = 24;
    public const DEFAULT_BODY_FONT_SIZE = 17;
    public const MAX_INLINE_IMAGES = 8;
    public const INLINE_IMAGE_FIELDS = [
        'inline_image_primary',
        'inline_image_secondary',
    ];

    private static array $columnExistsCache = [];

    protected $table = 'news';

    protected $fillable = [
        'title',
        'subtitle',
        'layout_template',
        'date',
        'image',
        'inline_image_primary',
        'inline_image_primary_alt',
        'inline_image_primary_caption',
        'inline_image_primary_insert_after',
        'inline_image_secondary',
        'inline_image_secondary_alt',
        'inline_image_secondary_caption',
        'inline_image_secondary_insert_after',
        'inline_images_order',
        'inline_images_size',
        'content',
        'excerpt',
        'title_font_size',
        'summary_font_size',
        'body_font_size',
        'status',
        'published_at',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'date' => 'date',
        'title_font_size' => 'integer',
        'summary_font_size' => 'integer',
        'body_font_size' => 'integer',
        'inline_image_primary_insert_after' => 'integer',
        'inline_image_secondary_insert_after' => 'integer',
    ];

    public function scopePortalPublished(Builder $query): Builder
    {
        return $query->where(function (Builder $inner) {
            $inner->where('status', 'published')
                ->orWhere(function (Builder $legacy) {
                    $legacy->whereNull('status')->where('is_published', true);
                });
        });
    }

    public function inlineImages(): HasMany
    {
        return $this->hasMany(NewsInlineImage::class)->orderBy('display_order')->orderBy('id');
    }

    public static function availableLayouts(): array
    {
        return [
            self::LAYOUT_HEADLINE_STACK,
            self::LAYOUT_SPOTLIGHT_SPLIT,
        ];
    }

    public static function inlineImageFields(): array
    {
        return self::INLINE_IMAGE_FIELDS;
    }

    public static function availableInlineImageSizes(): array
    {
        return ['small', 'medium', 'large'];
    }

    public static function normalizeLayout(?string $layout): string
    {
        return in_array($layout, self::availableLayouts(), true)
            ? $layout
            : self::LAYOUT_HEADLINE_STACK;
    }

    public static function layoutLabel(?string $layout): string
    {
        return match (self::normalizeLayout($layout)) {
            self::LAYOUT_SPOTLIGHT_SPLIT => 'Template 2',
            default => 'Template 1',
        };
    }

    public static function hasLayoutTemplateColumn(): bool
    {
        return self::hasColumn('layout_template');
    }

    public static function hasColumn(string $column): bool
    {
        if (!array_key_exists($column, self::$columnExistsCache)) {
            self::$columnExistsCache[$column] = Schema::hasColumn((new self())->getTable(), $column);
        }

        return self::$columnExistsCache[$column];
    }

    public static function normalizeSummaryFontSize(int|string|null $size): int
    {
        $value = (int) ($size ?: self::DEFAULT_SUMMARY_FONT_SIZE);

        return max(18, min(34, $value));
    }

    public static function normalizeTitleFontSize(int|string|null $size): int
    {
        $value = (int) ($size ?: self::DEFAULT_TITLE_FONT_SIZE);

        return max(24, min(54, $value));
    }

    public static function normalizeBodyFontSize(int|string|null $size): int
    {
        $value = (int) ($size ?: self::DEFAULT_BODY_FONT_SIZE);

        return max(14, min(24, $value));
    }

    public static function orderedInlineImageFields(array|string|null $value = null): array
    {
        $fields = self::inlineImageFields();
        $items = [];

        if (is_array($value)) {
            $items = $value;
        } elseif (is_string($value) && trim($value) !== '') {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                $items = $decoded;
            } else {
                $items = preg_split('/\s*,\s*/', $value, -1, PREG_SPLIT_NO_EMPTY) ?: [];
            }
        }

        $ordered = [];

        foreach ($items as $item) {
            if (!is_string($item) || !in_array($item, $fields, true) || in_array($item, $ordered, true)) {
                continue;
            }

            $ordered[] = $item;
        }

        foreach ($fields as $field) {
            if (!in_array($field, $ordered, true)) {
                $ordered[] = $field;
            }
        }

        return $ordered;
    }

    public static function normalizeInlineImagesOrder(array|string|null $value = null): string
    {
        return implode(',', self::orderedInlineImageFields($value));
    }

    public static function normalizeInlineImageSize(?string $size): string
    {
        return in_array($size, self::availableInlineImageSizes(), true)
            ? $size
            : self::DEFAULT_INLINE_IMAGE_SIZE;
    }
}
