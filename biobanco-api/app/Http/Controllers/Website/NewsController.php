<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsInlineImage;
use App\Support\MediaUrl;
use App\Support\RichTextSanitizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function __construct(private readonly RichTextSanitizer $sanitizer)
    {
    }

    public function index(): JsonResponse
    {
        $news = News::query()
            ->with('inlineImages')
            ->latest('published_at')
            ->latest('created_at')
            ->get();

        return response()->json($news->map(fn (News $item) => $this->serialize($item))->values());
    }

    public function show(News $news): JsonResponse
    {
        $news->loadMissing('inlineImages');

        return response()->json($this->serialize($news));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'layout_template' => 'nullable|string|in:headline_stack,spotlight_split',
            'excerpt' => 'nullable|string|max:320',
            'content' => 'required|string',
            'title_font_size' => 'nullable|integer|min:24|max:54',
            'summary_font_size' => 'nullable|integer|min:18|max:34',
            'body_font_size' => 'nullable|integer|min:14|max:24',
            'inline_images_present' => 'nullable|boolean',
            'inline_images' => 'nullable|array|max:' . News::MAX_INLINE_IMAGES,
            'inline_images.*.id' => 'nullable|integer',
            'inline_images.*.alt' => 'nullable|string|max:180',
            'inline_images.*.caption' => 'nullable|string|max:220',
            'inline_images.*.insert_after' => 'nullable|integer|min:1|max:100',
            'inline_images.*.order' => 'nullable|integer|min:1|max:' . News::MAX_INLINE_IMAGES,
            'inline_images.*.file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240|dimensions:min_width=960,min_height=720',
            'inline_images_order' => 'nullable|string|max:120',
            'inline_images_size' => 'nullable|string|in:small,medium,large',
            'status' => 'required|in:draft,published,archived',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240|dimensions:min_width=1280,min_height=720',
            'inline_image_primary' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240|dimensions:min_width=960,min_height=720',
            'inline_image_primary_alt' => 'nullable|string|max:180',
            'inline_image_primary_caption' => 'nullable|string|max:220',
            'inline_image_primary_insert_after' => 'nullable|integer|min:1|max:100',
            'inline_image_secondary' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240|dimensions:min_width=960,min_height=720',
            'inline_image_secondary_alt' => 'nullable|string|max:180',
            'inline_image_secondary_caption' => 'nullable|string|max:220',
            'inline_image_secondary_insert_after' => 'nullable|integer|min:1|max:100',
        ]);

        $data = $this->buildPayload($validated);
        $coverImage = null;
        $createdDynamicImages = [];

        if ($request->hasFile('image')) {
            $coverImage = $request->file('image')->store('news', 'public');
            $data['image'] = $coverImage;
        }

        $createdImages = $this->storeInlineImages($request, $data);

        try {
            $news = News::create($data);
            [$createdDynamicImages] = $this->syncDynamicInlineImages($request, $news);
            if ($request->has('inline_images_present')) {
                $this->clearLegacyInlineImageColumns($news);
            }
        } catch (\Throwable $e) {
            if ($coverImage) {
                Storage::disk('public')->delete($coverImage);
            }
            foreach ($createdImages as $path) {
                Storage::disk('public')->delete($path);
            }
            foreach ($createdDynamicImages as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return response()->json([
            'message' => 'Notícia guardada com sucesso.',
            'news' => $this->serialize($news->fresh()->load('inlineImages')),
        ], 201);
    }

    public function update(Request $request, News $news): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'layout_template' => 'nullable|string|in:headline_stack,spotlight_split',
            'excerpt' => 'nullable|string|max:320',
            'content' => 'required|string',
            'title_font_size' => 'nullable|integer|min:24|max:54',
            'summary_font_size' => 'nullable|integer|min:18|max:34',
            'body_font_size' => 'nullable|integer|min:14|max:24',
            'inline_images_present' => 'nullable|boolean',
            'inline_images' => 'nullable|array|max:' . News::MAX_INLINE_IMAGES,
            'inline_images.*.id' => 'nullable|integer',
            'inline_images.*.alt' => 'nullable|string|max:180',
            'inline_images.*.caption' => 'nullable|string|max:220',
            'inline_images.*.insert_after' => 'nullable|integer|min:1|max:100',
            'inline_images.*.order' => 'nullable|integer|min:1|max:' . News::MAX_INLINE_IMAGES,
            'inline_images.*.file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240|dimensions:min_width=960,min_height=720',
            'inline_images_order' => 'nullable|string|max:120',
            'inline_images_size' => 'nullable|string|in:small,medium,large',
            'status' => 'required|in:draft,published,archived',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240|dimensions:min_width=1280,min_height=720',
            'inline_image_primary' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240|dimensions:min_width=960,min_height=720',
            'inline_image_primary_alt' => 'nullable|string|max:180',
            'inline_image_primary_caption' => 'nullable|string|max:220',
            'inline_image_primary_insert_after' => 'nullable|integer|min:1|max:100',
            'inline_image_secondary' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240|dimensions:min_width=960,min_height=720',
            'inline_image_secondary_alt' => 'nullable|string|max:180',
            'inline_image_secondary_caption' => 'nullable|string|max:220',
            'inline_image_secondary_insert_after' => 'nullable|integer|min:1|max:100',
            'remove_inline_image_primary' => 'nullable|boolean',
            'remove_inline_image_secondary' => 'nullable|boolean',
        ]);

        $oldImage = $news->image;
        $newImage = null;
        $data = $this->buildPayload($validated, $news);
        [$createdImages, $imagesToDeleteAfterSuccess] = $this->syncInlineImages($request, $news, $data);
        $createdDynamicImages = [];
        $dynamicImagesToDeleteAfterSuccess = [];

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('news', 'public');
            $data['image'] = $newImage;
        }

        try {
            $news->update($data);
            [$createdDynamicImages, $dynamicImagesToDeleteAfterSuccess] = $this->syncDynamicInlineImages($request, $news);
            if ($request->has('inline_images_present')) {
                $this->clearLegacyInlineImageColumns($news);
            }
        } catch (\Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }
            foreach ($createdImages as $path) {
                Storage::disk('public')->delete($path);
            }
            foreach ($createdDynamicImages as $path) {
                Storage::disk('public')->delete($path);
            }
            throw $e;
        }

        if ($newImage && $oldImage && $oldImage !== $newImage) {
            Storage::disk('public')->delete($oldImage);
        }

        foreach (array_unique(array_filter($imagesToDeleteAfterSuccess)) as $path) {
            Storage::disk('public')->delete($path);
        }

        foreach (array_unique(array_filter($dynamicImagesToDeleteAfterSuccess)) as $path) {
            Storage::disk('public')->delete($path);
        }

        return response()->json([
            'message' => 'Notícia atualizada com sucesso.',
            'news' => $this->serialize($news->fresh()->load('inlineImages')),
        ]);
    }

    public function destroy(News $news): JsonResponse
    {
        $images = array_filter([
            $news->image,
            News::hasColumn('inline_image_primary') ? $news->inline_image_primary : null,
            News::hasColumn('inline_image_secondary') ? $news->inline_image_secondary : null,
        ]);

        $dynamicImages = $news->inlineImages()->pluck('image')->all();

        $news->delete();

        foreach (array_unique(array_filter(array_merge($images, $dynamicImages))) as $path) {
            Storage::disk('public')->delete($path);
        }

        return response()->json(['message' => 'Notícia removida.']);
    }

    private function buildPayload(array $validated, ?News $news = null): array
    {
        $content = $this->sanitizer->sanitize($validated['content']);
        $subtitle = $validated['subtitle'] ?? null;
        $status = $validated['status'];
        $publishedAt = $status === 'published'
            ? ($news?->published_at ?? Carbon::now())
            : null;

        $payload = [
            'title' => $validated['title'],
            'subtitle' => $subtitle ?: null,
            'content' => $content,
            'excerpt' => trim((string) ($validated['excerpt'] ?? '')) !== ''
                ? trim((string) $validated['excerpt'])
                : $this->sanitizer->excerpt($subtitle ?: $content, 180),
            'status' => $status,
            'published_at' => $publishedAt,
            'is_published' => $status === 'published',
            'date' => $publishedAt?->toDateString() ?? ($news?->date?->toDateString() ?? Carbon::now()->toDateString()),
        ];

        if (News::hasLayoutTemplateColumn()) {
            $payload['layout_template'] = News::normalizeLayout($validated['layout_template'] ?? $news?->layout_template);
        }

        if (News::hasColumn('summary_font_size')) {
            $payload['summary_font_size'] = News::normalizeSummaryFontSize(
                $validated['summary_font_size'] ?? $news?->summary_font_size
            );
        }

        if (News::hasColumn('title_font_size')) {
            $payload['title_font_size'] = News::normalizeTitleFontSize(
                $validated['title_font_size'] ?? $news?->title_font_size
            );
        }

        if (News::hasColumn('body_font_size')) {
            $payload['body_font_size'] = News::normalizeBodyFontSize(
                $validated['body_font_size'] ?? $news?->body_font_size
            );
        }

        if (News::hasColumn('inline_images_order')) {
            $payload['inline_images_order'] = News::normalizeInlineImagesOrder(
                $validated['inline_images_order'] ?? $news?->inline_images_order
            );
        }

        if (News::hasColumn('inline_images_size')) {
            $payload['inline_images_size'] = News::normalizeInlineImageSize(
                $validated['inline_images_size'] ?? $news?->inline_images_size
            );
        }

        foreach (News::inlineImageFields() as $field) {
            $altColumn = $field . '_alt';
            $captionColumn = $field . '_caption';
            $insertAfterColumn = $field . '_insert_after';

            if (News::hasColumn($altColumn)) {
                $payload[$altColumn] = $this->normalizeOptionalText($validated[$altColumn] ?? $news?->{$altColumn});
            }

            if (News::hasColumn($captionColumn)) {
                $payload[$captionColumn] = $this->normalizeOptionalText($validated[$captionColumn] ?? $news?->{$captionColumn});
            }

            if (News::hasColumn($insertAfterColumn)) {
                $payload[$insertAfterColumn] = $this->normalizeInsertAfterValue($validated[$insertAfterColumn] ?? $news?->{$insertAfterColumn});
            }
        }

        return $payload;
    }

    private function serialize(News $item): array
    {
        $inlinePrimary = News::hasColumn('inline_image_primary') ? $item->inline_image_primary : null;
        $inlineSecondary = News::hasColumn('inline_image_secondary') ? $item->inline_image_secondary : null;
        $titleFontSize = News::hasColumn('title_font_size') ? $item->title_font_size : null;
        $excerpt = html_entity_decode((string) $item->excerpt, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $inlineImages = $this->serializeInlineImages($item);

        return [
            'id' => $item->id,
            'title' => $item->title,
            'subtitle' => $item->subtitle,
            'layout_template' => News::normalizeLayout($item->layout_template),
            'layout_label' => News::layoutLabel($item->layout_template),
            'excerpt' => $excerpt,
            'content' => $item->content,
            'title_font_size' => News::normalizeTitleFontSize($titleFontSize),
            'summary_font_size' => News::normalizeSummaryFontSize($item->summary_font_size),
            'body_font_size' => News::normalizeBodyFontSize($item->body_font_size),
            'status' => $item->status,
            'is_published' => (bool) $item->is_published,
            'published_at' => $item->published_at,
            'date' => optional($item->date)->toDateString() ?? $item->date,
            'created_at' => $item->created_at,
            'updated_at' => $item->updated_at,
            'image_path' => $item->image,
            'image_url' => MediaUrl::storage($item->image, $item->updated_at),
            'inline_image_primary_path' => $inlinePrimary,
            'inline_image_primary_url' => MediaUrl::storage($inlinePrimary, $item->updated_at),
            'inline_image_primary_alt' => News::hasColumn('inline_image_primary_alt') ? $item->inline_image_primary_alt : null,
            'inline_image_primary_caption' => News::hasColumn('inline_image_primary_caption') ? $item->inline_image_primary_caption : null,
            'inline_image_primary_insert_after' => News::hasColumn('inline_image_primary_insert_after') ? $item->inline_image_primary_insert_after : null,
            'inline_image_secondary_path' => $inlineSecondary,
            'inline_image_secondary_url' => MediaUrl::storage($inlineSecondary, $item->updated_at),
            'inline_image_secondary_alt' => News::hasColumn('inline_image_secondary_alt') ? $item->inline_image_secondary_alt : null,
            'inline_image_secondary_caption' => News::hasColumn('inline_image_secondary_caption') ? $item->inline_image_secondary_caption : null,
            'inline_image_secondary_insert_after' => News::hasColumn('inline_image_secondary_insert_after') ? $item->inline_image_secondary_insert_after : null,
            'inline_images_order' => News::orderedInlineImageFields($item->inline_images_order),
            'inline_images_size' => News::normalizeInlineImageSize(News::hasColumn('inline_images_size') ? $item->inline_images_size : null),
            'inline_images' => $inlineImages,
            'reading_time' => $this->sanitizer->readingTime($item->content),
        ];
    }

    private function serializeInlineImages(News $news): array
    {
        $items = $news->relationLoaded('inlineImages')
            ? $news->inlineImages
            : $news->inlineImages()->get();

        if ($items->isEmpty()) {
            return $this->legacyInlineImages($news);
        }

        return $items
            ->sortBy(fn (NewsInlineImage $image) => [$image->display_order, $image->id])
            ->values()
            ->map(function (NewsInlineImage $image, int $index): array {
                return [
                    'id' => $image->id,
                    'image_path' => $image->image,
                    'image_url' => MediaUrl::storage($image->image, $image->updated_at),
                    'alt' => $image->alt,
                    'caption' => $image->caption,
                    'insert_after' => $image->insert_after,
                    'order' => $index + 1,
                ];
            })
            ->all();
    }

    private function legacyInlineImages(News $news): array
    {
        $legacyMap = [
            'inline_image_primary' => [
                'path' => News::hasColumn('inline_image_primary') ? $news->inline_image_primary : null,
                'alt' => News::hasColumn('inline_image_primary_alt') ? $news->inline_image_primary_alt : null,
                'caption' => News::hasColumn('inline_image_primary_caption') ? $news->inline_image_primary_caption : null,
                'insert_after' => News::hasColumn('inline_image_primary_insert_after') ? $news->inline_image_primary_insert_after : null,
            ],
            'inline_image_secondary' => [
                'path' => News::hasColumn('inline_image_secondary') ? $news->inline_image_secondary : null,
                'alt' => News::hasColumn('inline_image_secondary_alt') ? $news->inline_image_secondary_alt : null,
                'caption' => News::hasColumn('inline_image_secondary_caption') ? $news->inline_image_secondary_caption : null,
                'insert_after' => News::hasColumn('inline_image_secondary_insert_after') ? $news->inline_image_secondary_insert_after : null,
            ],
        ];

        $orderedFields = News::orderedInlineImageFields($news->inline_images_order);
        $images = [];

        foreach ($orderedFields as $index => $field) {
            $path = trim((string) ($legacyMap[$field]['path'] ?? ''));

            if ($path === '') {
                continue;
            }

            $images[] = [
                'id' => null,
                'image_path' => $path,
                'image_url' => MediaUrl::storage($path, $news->updated_at),
                'alt' => $legacyMap[$field]['alt'],
                'caption' => $legacyMap[$field]['caption'],
                'insert_after' => $legacyMap[$field]['insert_after'],
                'order' => $index + 1,
            ];
        }

        return $images;
    }

    private function storeInlineImages(Request $request, array &$payload): array
    {
        $stored = [];

        foreach (News::inlineImageFields() as $field) {
            if (!News::hasColumn($field) || !$request->hasFile($field)) {
                continue;
            }

            $path = $request->file($field)->store('news', 'public');
            $payload[$field] = $path;
            $stored[] = $path;
        }

        return $stored;
    }

    private function syncInlineImages(Request $request, News $news, array &$payload): array
    {
        $created = [];
        $deleteAfterSuccess = [];

        foreach (News::inlineImageFields() as $field) {
            if (!News::hasColumn($field)) {
                continue;
            }

            $removeField = 'remove_' . $field;
            $currentPath = $news->{$field};

            if ($request->hasFile($field)) {
                $path = $request->file($field)->store('news', 'public');
                $payload[$field] = $path;
                $created[] = $path;

                if ($currentPath) {
                    $deleteAfterSuccess[] = $currentPath;
                }

                continue;
            }

            if ($request->boolean($removeField) && $currentPath) {
                $payload[$field] = null;

                foreach (['alt', 'caption'] as $suffix) {
                    $metaColumn = $field . '_' . $suffix;

                    if (News::hasColumn($metaColumn)) {
                        $payload[$metaColumn] = null;
                    }
                }

                $insertAfterColumn = $field . '_insert_after';
                if (News::hasColumn($insertAfterColumn)) {
                    $payload[$insertAfterColumn] = null;
                }

                $deleteAfterSuccess[] = $currentPath;
            }
        }

        return [$created, $deleteAfterSuccess];
    }

    private function syncDynamicInlineImages(Request $request, News $news): array
    {
        if (!$request->has('inline_images_present')) {
            return [[], []];
        }

        $submitted = $request->input('inline_images');
        $submitted = is_array($submitted) ? $submitted : [];

        $existing = $news->inlineImages()->get()->keyBy('id');
        $keepIds = [];
        $created = [];
        $deleteAfterSuccess = [];

        foreach (array_values(array_slice($submitted, 0, News::MAX_INLINE_IMAGES)) as $index => $item) {
            if (!is_array($item)) {
                continue;
            }

            $imageId = isset($item['id']) ? (int) $item['id'] : null;
            /** @var \Illuminate\Http\UploadedFile|null $file */
            $file = $request->file('inline_images.' . $index . '.file');
            $attributes = [
                'alt' => $this->normalizeOptionalText($item['alt'] ?? null),
                'caption' => $this->normalizeOptionalText($item['caption'] ?? null),
                'insert_after' => $this->normalizeInsertAfterValue($item['insert_after'] ?? null),
                'display_order' => $index + 1,
            ];

            if ($imageId && $existing->has($imageId)) {
                /** @var NewsInlineImage $record */
                $record = $existing->get($imageId);

                if ($file) {
                    $path = $file->store('news', 'public');
                    $attributes['image'] = $path;
                    $created[] = $path;

                    if ($record->image) {
                        $deleteAfterSuccess[] = $record->image;
                    }
                }

                $record->update($attributes);
                $keepIds[] = $record->id;
                continue;
            }

            if (!$file) {
                continue;
            }

            $path = $file->store('news', 'public');
            $created[] = $path;

            $record = $news->inlineImages()->create($attributes + [
                'image' => $path,
            ]);

            $keepIds[] = $record->id;
        }

        $toDelete = $news->inlineImages()
            ->when($keepIds !== [], fn ($query) => $query->whereNotIn('id', $keepIds))
            ->when($keepIds === [], fn ($query) => $query)
            ->get();

        foreach ($toDelete as $record) {
            if ($record->image) {
                $deleteAfterSuccess[] = $record->image;
            }
        }

        if ($toDelete->isNotEmpty()) {
            $news->inlineImages()->whereIn('id', $toDelete->pluck('id')->all())->delete();
        }

        return [$created, $deleteAfterSuccess];
    }

    private function clearLegacyInlineImageColumns(News $news): void
    {
        $updates = [];

        foreach (News::inlineImageFields() as $field) {
            if (News::hasColumn($field)) {
                $updates[$field] = null;
            }

            foreach (['alt', 'caption', 'insert_after'] as $suffix) {
                $column = $field . '_' . $suffix;

                if (News::hasColumn($column)) {
                    $updates[$column] = null;
                }
            }
        }

        if (News::hasColumn('inline_images_order')) {
            $updates['inline_images_order'] = null;
        }

        if ($updates !== []) {
            $news->forceFill($updates)->save();
        }
    }

    private function normalizeOptionalText(mixed $value): ?string
    {
        $text = trim((string) ($value ?? ''));

        return $text !== '' ? $text : null;
    }

    private function normalizeInsertAfterValue(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        $position = (int) $value;

        return $position >= 1 ? min(100, $position) : null;
    }
}
