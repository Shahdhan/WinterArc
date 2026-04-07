<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        return response()->json($this->userWithCounts($user));
    }

    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'sometimes|string|min:2|max:100',
            'bio' => 'nullable|string|max:500',
            'weight' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'is_private' => 'boolean',
        ]);

        $user = $request->user();
        $user->update($data);

        return response()->json($this->userWithCounts($user->fresh()));
    }

    public function updateAvatar(Request $request): JsonResponse
    {
        $request->validate(['avatar' => 'required|image|max:5120']);

        $user = $request->user();

        if ($user->avatar_url) {
            Storage::disk('public')->delete($user->avatar_url);
        }

        $path = $request->file('avatar')->store("avatars/{$user->id}", 'public');
        $user->update(['avatar_url' => $path]);

        return response()->json($this->userWithCounts($user->fresh()));
    }

    private function userWithCounts($user): array
    {
        return array_merge($user->toArray(), [
            'followers_count' => $user->getFollowersCountAttribute(),
            'following_count' => $user->getFollowingCountAttribute(),
            'posts_count' => $user->getPostsCountAttribute(),
        ]);
    }
}
