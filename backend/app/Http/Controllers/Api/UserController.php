<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(Request $request, string $username): JsonResponse
    {
        $authUser = $request->user();
        $user = User::where('username', $username)->firstOrFail();

        $data = array_merge($user->toArray(), [
            'followers_count' => $user->getFollowersCountAttribute(),
            'following_count' => $user->getFollowingCountAttribute(),
            'posts_count' => $user->getPostsCountAttribute(),
            'is_followed_by_auth_user' => $authUser->following()->where('following_id', $user->id)->exists(),
        ]);

        return response()->json($data);
    }

    public function posts(Request $request, string $username): JsonResponse
    {
        $authUser = $request->user();
        $user = User::where('username', $username)->firstOrFail();

        $isFollowing = $authUser->following()->where('following_id', $user->id)->exists();
        if ($user->is_private && !$isFollowing && $user->id !== $authUser->id) {
            return response()->json(['message' => 'This account is private'], 403);
        }

        $posts = Post::with(['user', 'media', 'likes'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(15);

        $postsData = $posts->getCollection()->map(function ($post) use ($authUser) {
            $data = $post->toArray();
            $data['is_liked_by_auth_user'] = $post->likes->contains('user_id', $authUser->id);
            return $data;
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

    public function followers(string $username): JsonResponse
    {
        $user = User::where('username', $username)->firstOrFail();
        $followers = $user->followers()->select('users.id', 'users.name', 'users.username', 'users.avatar_url')->get();
        return response()->json($followers);
    }

    public function following(string $username): JsonResponse
    {
        $user = User::where('username', $username)->firstOrFail();
        $following = $user->following()->select('users.id', 'users.name', 'users.username', 'users.avatar_url')->get();
        return response()->json($following);
    }
}
