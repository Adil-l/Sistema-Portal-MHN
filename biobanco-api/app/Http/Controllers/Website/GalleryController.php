<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Support\MediaUrl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Gallery::query()->orderBy('order')->latest()->get()->map(function (Gallery $item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'album_title' => $item->album_title,
                    'image' => $item->image,
                    'updated_at' => $item->updated_at,
                    'image_url' => MediaUrl::storage($item->image, $item->updated_at),
                    'visibility' => $item->visibility,
                    'order' => $item->order,
                    'created_at' => $item->created_at,
                ];
            })->values()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'album_title' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'visibility' => 'required|in:public,private',
            'order' => 'nullable|integer',
        ]);

        $title = trim((string) ($data['title'] ?? ''));
        $albumTitle = trim((string) ($data['album_title'] ?? ''));

        if ($albumTitle === '') {
            $albumTitle = $title;
        }

        if ($title === '') {
            $title = $albumTitle !== '' ? $albumTitle : pathinfo((string) $request->file('image')->getClientOriginalName(), PATHINFO_FILENAME);
        }

        $data['title'] = $title;
        $data['album_title'] = $albumTitle !== '' ? $albumTitle : $title;
        $data['image'] = $request->file('image')->store('gallery', 'public');
        $gallery = Gallery::create($data);

        return response()->json($this->serialize($gallery), 201);
    }

    public function update(Request $request, Gallery $gallery): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'album_title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'visibility' => 'required|in:public,private',
            'order' => 'nullable|integer',
        ]);

        if ($request->has('album_title')) {
            $albumTitle = trim((string) $request->input('album_title'));
            if ($albumTitle !== '') {
                $data['album_title'] = $albumTitle;
            }
        }

        $oldImage = $gallery->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('gallery', 'public');
            $data['image'] = $newImage;
        }

        try {
            $gallery->update($data);
        } catch (\Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }
            throw $e;
        }

        if ($newImage && $oldImage && $oldImage !== $newImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return response()->json($this->serialize($gallery->fresh()));
    }

    public function destroy(Gallery $gallery): JsonResponse
    {
        $image = $gallery->image;
        $gallery->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return response()->json(['message' => 'Imagem removida.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $request->validate(['items' => 'required|array']);

        foreach ($request->items as $item) {
            Gallery::where('id', $item['id'])->update(['order' => $item['order']]);
        }

        return response()->json(['message' => 'Ordem atualizada.']);
    }

    private function serialize(Gallery $gallery): array
    {
        return [
            'id' => $gallery->id,
            'title' => $gallery->title,
            'album_title' => $gallery->album_title,
            'image' => $gallery->image,
            'updated_at' => $gallery->updated_at,
            'image_url' => MediaUrl::storage($gallery->image, $gallery->updated_at),
            'visibility' => $gallery->visibility,
            'order' => $gallery->order,
            'created_at' => $gallery->created_at,
        ];
    }
}
