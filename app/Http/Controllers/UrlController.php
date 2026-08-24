<?php

namespace App\Http\Controllers;

use App\Models\Url;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class UrlController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $urls = $request->user()
            ->urls()
            ->latest()
            ->paginate(10);

        return response()->json($urls);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'original_url' => 'required|url|max:2048',
        ]);

        $shortCode = Str::random(6);

        $url = $request->user()->urls()->create([
            'original_url' => $validated['original_url'],
            'short_code' => $shortCode,
        ]);

        return response()->json([
            'id' => $url->id,
            'original_url' => $url->original_url,
            'short_code' => $url->short_code,
            'short_url' => url("/{$url->short_code}"),
        ], 201);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $url = $request->user()->urls()->findOrFail($id);

        return response()->json($url);
    }

    public function stats(Request $request, string $shortCode): JsonResponse
    {
        $url = Cache::remember("url:{$shortCode}", 60, function () use ($shortCode) {
            return Url::where('short_code', $shortCode)->firstOrFail();
        });

        return response()->json([
            'original_url' => $url->original_url,
            'short_code' => $url->short_code,
            'clicks' => $url->clicks,
            'created_at' => $url->created_at,
        ]);
    }

    public function redirect(string $shortCode)
    {
        $url = Cache::remember("url:{$shortCode}", 60, function () use ($shortCode) {
            return Url::where('short_code', $shortCode)->firstOrFail();
        });

        $url->increment('clicks');

        Cache::forget("url:{$shortCode}");

        return redirect()->away($url->original_url);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $url = $request->user()->urls()->findOrFail($id);
        $url->delete();

        return response()->json(['message' => 'URL deleted']);
    }
}
