<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Sample;
use App\Support\MediaUrl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SampleController extends Controller
{
    public function index(): JsonResponse
    {
        $samples = Sample::with('container')->latest()->get();

        return response()->json($samples->map(function (Sample $sample) {
            return [
                'id' => $sample->id,
                'lab_code' => $sample->lab_code,
                'field_code' => $sample->field_code,
                'species' => $sample->species,
                'sample_type' => $sample->sample_type,
                'origin' => $sample->origin,
                'collected_at' => $sample->collected_at,
                'is_published' => (bool) $sample->is_published,
                'public_visibility_settings' => $sample->public_visibility_settings,
                'image' => $sample->image,
                'updated_at' => $sample->updated_at,
                'image_url' => MediaUrl::storage($sample->image, $sample->updated_at),
                'container' => $sample->container
                    ? ['id' => $sample->container->id, 'name' => $sample->container->name]
                    : null,
            ];
        })->values());
    }

    public function publish(Sample $sample): JsonResponse
    {
        $sample->update(['is_published' => true]);

        return response()->json(['message' => 'Amostra publicada.', 'is_published' => true]);
    }

    public function makePrivate(Sample $sample): JsonResponse
    {
        $sample->update(['is_published' => false]);

        return response()->json(['message' => 'Amostra privada.', 'is_published' => false]);
    }

    public function updateVisibility(Request $request, Sample $sample): JsonResponse
    {
        $validated = $request->validate([
            'settings' => 'required|array',
        ]);

        $sample->update(['public_visibility_settings' => $validated['settings']]);

        return response()->json(['message' => 'Visibilidade atualizada.', 'settings' => $sample->public_visibility_settings]);
    }

    public function uploadImage(Request $request, Sample $sample): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $oldImage = $sample->image;
        $newImage = $request->file('image')->store('samples', 'public');

        try {
            $sample->update(['image' => $newImage]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($newImage);
            throw $e;
        }

        if ($oldImage && $oldImage !== $newImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return response()->json([
            'message' => 'Imagem guardada.',
            'image' => $newImage,
            'image_url' => MediaUrl::storage($newImage, $sample->fresh()->updated_at),
        ]);
    }
}
