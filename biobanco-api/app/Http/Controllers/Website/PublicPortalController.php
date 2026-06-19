<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContactRequest;
use App\Models\Freezer;
use App\Models\Gallery;
use App\Models\News;
use App\Models\NewsInlineImage;
use App\Models\Sample;
use App\Models\Equipment;
use App\Models\WebsiteSetting;
use App\Support\MediaUrl;
use App\Support\RichTextSanitizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class PublicPortalController extends Controller
{
    public function __construct(private readonly RichTextSanitizer $sanitizer)
    {
    }

    public function home(): JsonResponse
    {
        $latestNews = News::query()
            ->with('inlineImages')
            ->where(function ($query) {
                $query->where('status', 'published')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('status')->where('is_published', true);
                    });
            })
            ->latest('published_at')
            ->latest('date')
            ->limit(3)
            ->get();

        $latestSamples = Sample::query()
            ->where('is_published', true)
            ->latest()
            ->limit(3)
            ->get();

        return response()->json([
            'stats' => [
                'published_news' => News::query()
                    ->where(function ($query) {
                        $query->where('status', 'published')
                            ->orWhere(function ($legacy) {
                                $legacy->whereNull('status')->where('is_published', true);
                            });
                    })
                    ->count(),
                'published_articles' => Article::query()
                    ->where(function ($query) {
                        $query->where('status', 'public')
                            ->orWhere(function ($legacy) {
                                $legacy->whereNull('status')->where('is_public', true);
                            });
                    })
                    ->count(),
                'published_samples' => Sample::query()->where('is_published', true)->count(),
                'species_cataloged' => Sample::query()
                    ->where('is_published', true)
                    ->select('species')
                    ->distinct()
                    ->count('species'),
                'public_gallery_items' => Gallery::query()->where('visibility', 'public')->count(),
                'active_freezers' => Freezer::query()->where('is_active', true)->count(),
                'active_equipment' => Equipment::query()->where('is_active', true)->count(),
            ],
            'latest_news' => $latestNews->map(fn (News $news) => $this->serializeNews($news, true))->values(),
            'latest_samples' => $latestSamples->map(fn (Sample $sample) => $this->serializeSample($sample))->values(),
        ]);
    }

    public function news(): JsonResponse
    {
        $items = News::query()
            ->with('inlineImages')
            ->where(function ($query) {
                $query->where('status', 'published')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('status')->where('is_published', true);
                    });
            })
            ->latest('published_at')
            ->latest('date')
            ->get();

        return response()->json($items->map(fn (News $news) => $this->serializeNews($news))->values());
    }

    public function newsShow(News $news): JsonResponse
    {
        abort_unless($news->status === 'published' || ($news->status === null && $news->is_published), 404);
        $news->loadMissing('inlineImages');

        return response()->json($this->serializeNews($news));
    }

    public function articles(): JsonResponse
    {
        $items = Article::query()
            ->where(function ($query) {
                $query->where('status', 'public')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('status')->where('is_public', true);
                    });
            })
            ->latest('published_at')
            ->latest('year')
            ->get();

        return response()->json($items->map(fn (Article $article) => $this->serializeArticle($article))->values());
    }

    public function articleShow(Article $article): JsonResponse
    {
        abort_unless($article->status === 'public' || ($article->status === null && $article->is_public), 404);

        return response()->json($this->serializeArticle($article));
    }

    public function gallery(): JsonResponse
    {
        $items = Gallery::query()
            ->where('visibility', 'public')
            ->orderBy('order')
            ->latest()
            ->get();

        return response()->json($items->map(fn (Gallery $item) => [
            'id' => $item->id,
            'title' => $item->title,
            'album_title' => $item->album_title,
            'image' => $item->image,
            'updated_at' => $item->updated_at,
            'image_url' => MediaUrl::storage($item->image, $item->updated_at),
            'visibility' => $item->visibility,
            'order' => $item->order,
            'created_at' => $item->created_at,
        ])->values());
    }

    public function samples(Request $request): JsonResponse
    {
        $limit = max(1, min(100, (int) $request->integer('limit', 6)));
        $offset = max(0, (int) $request->integer('offset', 0));
        $search = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('type', ''));

        // Garantir que buscamos amostras publicadas
        $query = Sample::query()->where('is_published', true);

        if ($search !== '') {
            $query->where(function ($inner) use ($search) {
                $like = '%' . $search . '%';
                $inner->where('species', 'like', $like)
                    ->orWhere('field_code', 'like', $like)
                    ->orWhere('lab_code', 'like', $like)
                    ->orWhere('origin', 'like', $like)
                    ->orWhere('provider', 'like', $like);
            });
        }

        if ($type !== '') {
            $query->where('sample_type', $type);
        }

        $query->latest();

        $total = $query->count();
        $items = (clone $query)->offset($offset)->limit($limit)->get();

        $geo = Sample::query()
            ->where('is_published', true)
            ->selectRaw('origin, COUNT(*) as total')
            ->groupBy('origin')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'origin' => $row->origin,
                'total' => (int) $row->total,
            ]);

        return response()->json([
            'total' => $total,
            'items' => $items->map(fn (Sample $sample) => $this->serializeSample($sample))->values(),
            'geography' => $geo,
        ]);
    }

    public function contact(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'type' => 'required|in:Agendamento,Pedido de Informação,Pedido de Amostra',
            'subject' => 'nullable|string|max:255',
            'preferred_date' => 'nullable|date',
            'message' => 'required|string|max:5000',
            'website' => 'nullable|string|max:0',
        ]);

        abort_if((string) $request->input('website', '') !== '', 422, 'Submissão inválida.');

        $key = sprintf('public-contact:%s:%s', $request->ip(), sha1((string) $request->input('email')));

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json([
                'success' => false,
                'error' => 'Recebemos muitas tentativas num curto intervalo. Tente novamente em alguns minutos.',
            ], 429);
        }

        RateLimiter::hit($key, 300);

        $type = (string) $request->string('type');
        $subject = trim((string) $request->string('subject'));

        if ($subject === '') {
            $subject = match ($type) {
                'Agendamento' => 'Agendamento de Visita',
                'Pedido de Amostra' => 'Pedido de Amostra',
                default => 'Pedido de Informação',
            };
        }

        // Valor canónico guardado na BD (alinhado com as abas da caixa de entrada).
        $canonicalType = match ($type) {
            'Agendamento' => 'agendamento',
            'Pedido de Amostra' => 'amostra',
            default => 'pedido',
        };

        ContactRequest::create([
            'type' => $canonicalType,
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'phone' => $request->filled('phone') ? $request->string('phone')->toString() : null,
            'preferred_date' => $request->input('preferred_date') ?: null,
            'subject' => $subject,
            'message' => $request->string('message')->toString(),
            'is_read' => false,
            'status' => ContactRequest::STATUS_NEW,
            'source' => 'website_public',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Mensagem recebida com sucesso.',
        ], 201);
    }

    private function serializeNews(News $news, bool $compact = false): array
    {
        $content = $news->content ?? '';
        $inlinePrimary = News::hasColumn('inline_image_primary') ? $news->inline_image_primary : null;
        $inlineSecondary = News::hasColumn('inline_image_secondary') ? $news->inline_image_secondary : null;
        $titleFontSize = News::hasColumn('title_font_size') ? $news->title_font_size : null;
        $excerpt = $news->excerpt ?: $this->sanitizer->excerpt($content, $compact ? 140 : 200);
        $excerpt = html_entity_decode((string) $excerpt, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $inlineImages = $this->serializeNewsInlineImages($news);

        return [
            'id' => $news->id,
            'title' => $news->title,
            'subtitle' => $news->subtitle,
            'layout_template' => News::normalizeLayout($news->layout_template),
            'layout_label' => News::layoutLabel($news->layout_template),
            'excerpt' => $excerpt,
            'content' => $content,
            'title_font_size' => News::normalizeTitleFontSize($titleFontSize),
            'summary_font_size' => News::normalizeSummaryFontSize($news->summary_font_size),
            'body_font_size' => News::normalizeBodyFontSize($news->body_font_size),
            'status' => $news->status,
            'published_at' => $news->published_at,
            'date' => $news->date,
            'image_path' => $news->image,
            'updated_at' => $news->updated_at,
            'image_url' => MediaUrl::storage($news->image, $news->updated_at),
            'inline_image_primary_path' => $inlinePrimary,
            'inline_image_primary_url' => MediaUrl::storage($inlinePrimary, $news->updated_at),
            'inline_image_primary_alt' => News::hasColumn('inline_image_primary_alt') ? $news->inline_image_primary_alt : null,
            'inline_image_primary_caption' => News::hasColumn('inline_image_primary_caption') ? $news->inline_image_primary_caption : null,
            'inline_image_primary_insert_after' => News::hasColumn('inline_image_primary_insert_after') ? $news->inline_image_primary_insert_after : null,
            'inline_image_secondary_path' => $inlineSecondary,
            'inline_image_secondary_url' => MediaUrl::storage($inlineSecondary, $news->updated_at),
            'inline_image_secondary_alt' => News::hasColumn('inline_image_secondary_alt') ? $news->inline_image_secondary_alt : null,
            'inline_image_secondary_caption' => News::hasColumn('inline_image_secondary_caption') ? $news->inline_image_secondary_caption : null,
            'inline_image_secondary_insert_after' => News::hasColumn('inline_image_secondary_insert_after') ? $news->inline_image_secondary_insert_after : null,
            'inline_images_order' => News::orderedInlineImageFields($news->inline_images_order),
            'inline_images_size' => News::normalizeInlineImageSize(News::hasColumn('inline_images_size') ? $news->inline_images_size : null),
            'inline_images' => $inlineImages,
            'reading_time' => $this->sanitizer->readingTime($content),
        ];
    }

    private function serializeNewsInlineImages(News $news): array
    {
        $items = $news->relationLoaded('inlineImages')
            ? $news->inlineImages
            : $news->inlineImages()->get();

        if ($items->isEmpty()) {
            return $this->legacyNewsInlineImages($news);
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

    private function legacyNewsInlineImages(News $news): array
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

        $images = [];

        foreach (News::orderedInlineImageFields($news->inline_images_order) as $index => $field) {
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

    private function serializeArticle(Article $article): array
    {
        $description = $article->description ?? '';

        return [
            'id' => $article->id,
            'title' => $article->title,
            'authors' => $article->authors,
            'year' => $article->year,
            'excerpt' => $article->excerpt ?: $this->sanitizer->excerpt($description, 220),
            'description' => $description,
            'status' => $article->status,
            'published_at' => $article->published_at,
            'pdf' => $article->pdf,
            'image' => $article->image,
            'updated_at' => $article->updated_at,
            'pdf_url' => MediaUrl::storage($article->pdf, $article->updated_at),
            'image_url' => MediaUrl::storage($article->image, $article->updated_at),
            'reading_time' => $this->sanitizer->readingTime($description),
        ];
    }

    private function serializeSample(Sample $sample): array
    {
        // 1. Decodificar configurações (garantindo que strings JSON sejam arrays)
        $granular = $sample->public_visibility_settings;
        if (is_string($granular)) {
            $granular = json_decode($granular, true);
        }

        // 2. Definir campos base globais
        $globalSettings = WebsiteSetting::where('key', 'sample_visibility')->first();
        $defaultFields = $globalSettings ? $globalSettings->value : [
            'field_code', 'lab_code', 'sample_type', 'species', 'sex', 'age', 'origin', 'provider', 'collected_at'
        ];

        // 3. Mapeamento de Flags
        $map = [
            'show_lab_code'    => ['lab_code'],
            'show_field_code'  => ['field_code'],
            'show_species'     => ['species'],
            'show_sample_type' => ['sample_type'],
            'show_status'      => ['status'],
            'show_date'        => ['collected_at'],
            'show_origin'      => ['origin'],
            'show_sex'         => ['sex'],
            'show_age'         => ['age'],
            'show_provider'    => ['provider'],
        ];

        // 4. Calcular campos visíveis
        $visibleFields = [];
        if ($granular && is_array($granular)) {
            foreach ($map as $flag => $columns) {
                if (!empty($granular[$flag])) {
                    $visibleFields = array_merge($visibleFields, $columns);
                }
            }
        } else {
            $visibleFields = $defaultFields;
        }

        $visibleFields = array_unique($visibleFields);

        $data = [
            'id' => $sample->id,
            'image_url' => (!isset($granular['show_image']) || !empty($granular['show_image'])) 
                ? MediaUrl::storage($sample->image, $sample->updated_at) 
                : null,
            'updated_at' => $sample->updated_at,
        ];

        foreach ($visibleFields as $field) {
            $data[$field] = $sample->{$field} ?? null;
        }

        return $data;
    }
}
