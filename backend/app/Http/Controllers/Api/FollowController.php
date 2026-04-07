<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function follow(Request $request, string $username): JsonResponse
    {
        $target = User::where('username', $username)->firstOrFail();
        $user = $request->user();

        if ($user->id === $target->id) {
            return response()->json(['message' => 'Cannot follow yourself'], 422);
        }

        if ($user->following()->where('following_id', $target->id)->exists()) {
            return response()->json(['message' => 'Already following'], 422);
        }

        $user->following()->attach($target->id, ['status' => 'accepted']);

        return response()->json(['message' => 'Following', 'is_following' => true]);
    }

    public function unfollow(Request $request, string $username): JsonResponse
    {
        $target = User::where('username', $username)->firstOrFail();
        $request->user()->following()->detach($target->id);

        return response()->json(['message' => 'Unfollowed', 'is_following' => false]);
    }
}
