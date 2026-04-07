<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Exercise::query();

        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        if ($request->muscle_group) {
            $query->where('muscle_group', $request->muscle_group);
        }

        $exercises = $query->where(function ($q) use ($request) {
            $q->where('is_custom', false)
              ->orWhere('created_by', $request->user()->id);
        })->orderBy('name')->get();

        return response()->json($exercises);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'muscle_group' => 'required|in:chest,back,shoulders,biceps,triceps,forearms,core,quads,hamstrings,glutes,calves,full_body,cardio',
            'equipment' => 'required|in:barbell,dumbbell,machine,cable,bodyweight,bands,kettlebell,other',
            'instructions' => 'nullable|string|max:1000',
        ]);

        $exercise = Exercise::create(array_merge($data, [
            'is_custom' => true,
            'created_by' => $request->user()->id,
        ]));

        return response()->json($exercise, 201);
    }
}
