<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Support\MediaUrl;
use App\Support\RichTextSanitizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function __construct(private readonly RichTextSanitizer $sanitizer)
    {
    }

    public function index(): JsonResponse
    {
        $articles = Article::query()->latest('published_at')->latest('year')->get();

        return response()->json($articles->map(fn (Article $article) => $this->serialize($article))->values());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'authors' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'excerpt' => 'nullable|string|max:320',
            'description' => 'required|string',
            'status' => 'required|in:draft,public,private',
            'pdf' => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $data = $this->buildPayload($validated);

        if ($request->hasFile('pdf')) {
            $data['pdf'] = $request->file('pdf')->store('articles', 'public');
        }

        $article = Article::create($data);

        return response()->json([
            'message' => 'Artigo guardado com sucesso.',
            'article' => $this->serialize($article->fresh()),
        ], 201);
    }

    public function show(Article $article): JsonResponse
    {
        return response()->json($this->serialize($article));
    }

    public function update(Request $request, Article $article): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'authors' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'excerpt' => 'nullable|string|max:320',
            'description' => 'required|string',
            'status' => 'required|in:draft,public,private',
            'pdf' => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $oldPdf = $article->pdf;
        $newPdf = null;
        $data = $this->buildPayload($validated, $article);

        if ($request->hasFile('pdf')) {
            $newPdf = $request->file('pdf')->store('articles', 'public');
            $data['pdf'] = $newPdf;
        }

        try {
            $article->update($data);
        } catch (\Throwable $e) {
            if ($newPdf) {
                Storage::disk('public')->delete($newPdf);
            }
            throw $e;
        }

        if ($newPdf && $oldPdf && $oldPdf !== $newPdf) {
            Storage::disk('public')->delete($oldPdf);
        }

        return response()->json([
            'message' => 'Artigo atualizado.',
            'article' => $this->serialize($article->fresh()),
        ]);
    }

    public function destroy(Article $article): JsonResponse
    {
        $pdf = $article->pdf;
        $article->delete();

        if ($pdf) {
            Storage::disk('public')->delete($pdf);
        }

        return response()->json(['message' => 'Artigo removido.']);
    }

    public function toggleVisibility(Article $article): JsonResponse
    {
        $article->update($this->buildPayload([
            'title' => $article->title,
            'authors' => $article->authors,
            'year' => $article->year,
            'excerpt' => $article->excerpt,
            'description' => $article->description,
            'status' => $article->status === 'public' ? 'private' : 'public',
        ], $article));

        return response()->json([
            'message' => 'Visibilidade alterada.',
            'article' => $this->serialize($article->fresh()),
        ]);
    }

    private function buildPayload(array $validated, ?Article $article = null): array
    {
        $description = $this->sanitizer->sanitize($validated['description']);
        $status = $validated['status'];
        $publishedAt = $status === 'public'
            ? ($article?->published_at ?? Carbon::now())
            : null;

        return [
            'title' => $validated['title'],
            'authors' => $validated['authors'],
            'year' => $validated['year'],
            'description' => $description,
            'excerpt' => trim((string) ($validated['excerpt'] ?? '')) !== ''
                ? trim((string) $validated['excerpt'])
                : $this->sanitizer->excerpt($description, 220),
            'status' => $status,
            'published_at' => $publishedAt,
            'is_public' => $status === 'public',
        ];
    }

    private function serialize(Article $article): array
    {
        return [
            'id' => $article->id,
            'title' => $article->title,
            'authors' => $article->authors,
            'year' => $article->year,
            'description' => $article->description,
            'excerpt' => $article->excerpt,
            'status' => $article->status,
            'published_at' => $article->published_at,
            'is_public' => (bool) $article->is_public,
            'pdf' => $article->pdf,
            'pdf_url' => MediaUrl::storage($article->pdf, $article->updated_at),
            'updated_at' => $article->updated_at,
            'reading_time' => $this->sanitizer->readingTime($article->description),
        ];
    }
}
