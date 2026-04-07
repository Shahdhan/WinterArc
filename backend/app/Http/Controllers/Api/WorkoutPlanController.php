<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WorkoutPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkoutPlanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $plans = WorkoutPlan::with(['days.exercises'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($plans);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'days_per_week' => 'required|integer|min:1|max:7',
            'is_public' => 'boolean',
        ]);

        $plan = WorkoutPlan::create(array_merge($data, ['user_id' => $request->user()->id]));
        $plan->load(['days.exercises']);
        return response()->json($plan, 201);
    }

    public function show(Request $request, WorkoutPlan $workoutPlan): JsonResponse
    {
        if ($workoutPlan->user_id !== $request->user()->id && !$workoutPlan->is_public) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $workoutPlan->load(['days.exercises']);
        return response()->json($workoutPlan);
    }

    public function update(Request $request, WorkoutPlan $workoutPlan): JsonResponse
    {
        if ($workoutPlan->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'name' => 'sometimes|string|max:100',
            'description' => 'nullable|string|max:500',
            'days_per_week' => 'sometimes|integer|min:1|max:7',
            'is_public' => 'boolean',
        ]);

        $workoutPlan->update($data);
        $workoutPlan->load(['days.exercises']);
        return response()->json($workoutPlan);
    }

    public function destroy(Request $request, WorkoutPlan $workoutPlan): JsonResponse
    {
        if ($workoutPlan->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $workoutPlan->delete();
        return response()->json(['message' => 'Workout plan deleted']);
    }

    public function activate(Request $request, WorkoutPlan $workoutPlan): JsonResponse
    {
        if ($workoutPlan->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        WorkoutPlan::where('user_id', $request->user()->id)->update(['is_active' => false]);
        $workoutPlan->update(['is_active' => true]);

        return response()->json($workoutPlan);
    }
}
