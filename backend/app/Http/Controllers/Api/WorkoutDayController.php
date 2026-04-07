<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WorkoutDay;
use App\Models\WorkoutPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkoutDayController extends Controller
{
    public function store(Request $request, WorkoutPlan $workoutPlan): JsonResponse
    {
        if ($workoutPlan->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'day_number' => [
                'required', 'integer', 'min:1', 'max:7',
                \Illuminate\Validation\Rule::unique('workout_days')->where(fn ($q) => $q->where('workout_plan_id', $workoutPlan->id)),
            ],
            'notes' => 'nullable|string|max:500',
        ]);

        $day = $workoutPlan->days()->create($data);
        $day->load('exercises');
        return response()->json($day, 201);
    }

    public function update(Request $request, WorkoutPlan $workoutPlan, WorkoutDay $workoutDay): JsonResponse
    {
        if ($workoutPlan->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'name' => 'sometimes|string|max:100',
            'day_number' => 'sometimes|integer|min:1|max:7',
            'notes' => 'nullable|string|max:500',
        ]);

        $workoutDay->update($data);
        $workoutDay->load('exercises');
        return response()->json($workoutDay);
    }

    public function destroy(Request $request, WorkoutPlan $workoutPlan, WorkoutDay $workoutDay): JsonResponse
    {
        if ($workoutPlan->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $workoutDay->delete();
        return response()->json(['message' => 'Day deleted']);
    }

    public function addExercise(Request $request, WorkoutPlan $workoutPlan, WorkoutDay $workoutDay): JsonResponse
    {
        if ($workoutPlan->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'exercise_id' => 'required|exists:exercises,id',
            'sets' => 'required|integer|min:1',
            'reps' => 'required|string|max:20',
            'weight_kg' => 'nullable|numeric|min:0',
            'rest_seconds' => 'integer|min:0',
            'notes' => 'nullable|string|max:200',
            'sort_order' => 'integer|min:0',
        ]);

        $exerciseId = $data['exercise_id'];
        unset($data['exercise_id']);

        $workoutDay->exercises()->attach($exerciseId, $data);
        $workoutDay->load('exercises');
        return response()->json($workoutDay, 201);
    }

    public function removeExercise(Request $request, WorkoutPlan $workoutPlan, WorkoutDay $workoutDay, int $exercise): JsonResponse
    {
        if ($workoutPlan->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $workoutDay->exercises()->detach($exercise);
        return response()->json(['message' => 'Exercise removed']);
    }
}
