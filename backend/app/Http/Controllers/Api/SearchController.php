<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function users(Request $request): JsonResponse
    {
        $request->validate(['q' => 'required|string|min:1|max:50']);

        $users = User::where('name', 'like', "%{$request->q}%")
            ->orWhere('username', 'like', "%{$request->q}%")
            ->select('id', 'name', 'username', 'avatar_url')
            ->limit(20)
            ->get();

        return response()->json($users);
    }
}
