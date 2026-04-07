<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostMedia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $posts = Post::with(['user', 'media', 'likes'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(15);

        $postsData = $posts->getCollection()->map(fn($post) => $this->formatPost($post, $user->id));

        return response()->json([
            'data' => $postsData,
            'meta' => [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'per_page' => $posts->perPage(),
                'total' => $posts->total(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'caption' => 'nullable|string|max:2200',
            'post_type' => 'required|in:progress,workout,general',
            'weight_kg' => 'nullable|numeric|min:0',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|max:10240',
        ]);

        $user = $request->user();
        $post = Post::create([
            'user_id' => $user->id,
            'caption' => $request->caption,
            'post_type' => $request->post_type,
            'weight_kg' => $request->weight_kg,
        ]);

        if ($request->hasFile('images')) {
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

        $post->load(['user', 'media', 'likes']);
        return response()->json($this->formatPost($post, $user->id), 201);
    }

    public function show(Request $request, Post $post): JsonResponse
    {
        $post->load(['user', 'media', 'likes']);
        return response()->json($this->formatPost($post, $request->user()->id));
    }

    public function destroy(Request $request, Post $post): JsonResponse
    {
        if ($post->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        foreach ($post->media as $media) {
            Storage::disk('public')->delete($media->media_url);
        }

        $post->delete();
        return response()->json(['message' => 'Post deleted']);
    }

    private function formatPost(Post $post, int $authUserId): array
    {
        $data = $post->toArray();
        $data['is_liked_by_auth_user'] = $post->likes->contains('user_id', $authUserId);
        return $data;
    }
}
