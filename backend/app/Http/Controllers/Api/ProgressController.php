<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostMedia;
use App\Models\ProgressCheck;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgressController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $checks = ProgressCheck::with(['post.media'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('check_date')
            ->paginate(10);

        return response()->json([
            'data' => $checks->items(),
            'meta' => [
                'current_page' => $checks->currentPage(),
                'last_page' => $checks->lastPage(),
                'per_page' => $checks->perPage(),
                'total' => $checks->total(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'check_date' => 'required|date',
            'weight_kg' => 'nullable|numeric|min:0',
            'body_fat_percentage' => 'nullable|numeric|min:0|max:100',
            'measurements' => 'nullable|array',
            'notes' => 'nullable|string|max:1000',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|max:10240',
        ]);

        $user = $request->user();
        $post = null;

        if ($request->hasFile('images')) {
            $post = Post::create([
                'user_id' => $user->id,
                'caption' => $request->notes,
                'post_type' => 'progress',
                'weight_kg' => $request->weight_kg,
            ]);

            foreach ($request->file('images') as $index => $image) {
                $path = $image->store("posts/{$user->id}", 'public');
                PostMedia::create([
                    'post_id' => $post->id,
                    'media_url' => $path,
                    'media_type' => 'image',
                    'sort_order' => $index,
                ]);
            }
        }

        $check = ProgressCheck::create([
            'user_id' => $user->id,
            'post_id' => $post?->id,
            'check_date' => $request->check_date,
            'weight_kg' => $request->weight_kg,
            'body_fat_percentage' => $request->body_fat_percentage,
            'measurements' => $request->measurements,
            'notes' => $request->notes,
        ]);

        $check->load(['post.media']);
        return response()->json($check, 201);
    }

    public function show(Request $request, ProgressCheck $progressCheck): JsonResponse
    {
        if ($progressCheck->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $progressCheck->load(['post.media']);
        return response()->json($progressCheck);
    }

    public function update(Request $request, ProgressCheck $progressCheck): JsonResponse
    {
        if ($progressCheck->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'check_date' => 'sometimes|date',
            'weight_kg' => 'nullable|numeric|min:0',
            'body_fat_percentage' => 'nullable|numeric|min:0|max:100',
            'measurements' => 'nullable|array',
            'notes' => 'nullable|string|max:1000',
        ]);

        $progressCheck->update($data);
        return response()->json($progressCheck);
    }

    public function destroy(Request $request, ProgressCheck $progressCheck): JsonResponse
    {
        if ($progressCheck->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $progressCheck->delete();
        return response()->json(['message' => 'Progress check deleted']);
    }
}
