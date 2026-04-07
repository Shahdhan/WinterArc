<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeedController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $followingIds = $user->following()->pluck('users.id')->push($user->id);

        $posts = Post::with(['user', 'media', 'likes'])
            ->whereIn('user_id', $followingIds)
            ->latest()
            ->paginate(15);

        $postsData = $posts->getCollection()->map(function ($post) use ($user) {
            return $this->formatPost($post, $user->id);
        });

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

    private function formatPost(Post $post, int $authUserId): array
    {
        $data = $post->toArray();
        $data['is_liked_by_auth_user'] = $post->likes->contains('user_id', $authUserId);
        return $data;
    }
}
