<?php

namespace Database\Seeders;

use App\Models\Exercise;
use Illuminate\Database\Seeder;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $exercises = [
            // Chest
            ['name' => 'Bench Press', 'muscle_group' => 'chest', 'equipment' => 'barbell'],
            ['name' => 'Incline Bench Press', 'muscle_group' => 'chest', 'equipment' => 'barbell'],
            ['name' => 'Decline Bench Press', 'muscle_group' => 'chest', 'equipment' => 'barbell'],
            ['name' => 'Dumbbell Fly', 'muscle_group' => 'chest', 'equipment' => 'dumbbell'],
            ['name' => 'Cable Crossover', 'muscle_group' => 'chest', 'equipment' => 'cable'],
            ['name' => 'Push-Up', 'muscle_group' => 'chest', 'equipment' => 'bodyweight'],
            ['name' => 'Chest Dip', 'muscle_group' => 'chest', 'equipment' => 'bodyweight'],

            // Back
            ['name' => 'Deadlift', 'muscle_group' => 'back', 'equipment' => 'barbell'],
            ['name' => 'Pull-Up', 'muscle_group' => 'back', 'equipment' => 'bodyweight'],
            ['name' => 'Barbell Row', 'muscle_group' => 'back', 'equipment' => 'barbell'],
            ['name' => 'Lat Pulldown', 'muscle_group' => 'back', 'equipment' => 'cable'],
            ['name' => 'Seated Cable Row', 'muscle_group' => 'back', 'equipment' => 'cable'],
            ['name' => 'T-Bar Row', 'muscle_group' => 'back', 'equipment' => 'barbell'],
            ['name' => 'Dumbbell Row', 'muscle_group' => 'back', 'equipment' => 'dumbbell'],

            // Shoulders
            ['name' => 'Overhead Press', 'muscle_group' => 'shoulders', 'equipment' => 'barbell'],
            ['name' => 'Dumbbell Shoulder Press', 'muscle_group' => 'shoulders', 'equipment' => 'dumbbell'],
            ['name' => 'Lateral Raise', 'muscle_group' => 'shoulders', 'equipment' => 'dumbbell'],
            ['name' => 'Front Raise', 'muscle_group' => 'shoulders', 'equipment' => 'dumbbell'],
            ['name' => 'Arnold Press', 'muscle_group' => 'shoulders', 'equipment' => 'dumbbell'],
            ['name' => 'Face Pull', 'muscle_group' => 'shoulders', 'equipment' => 'cable'],

            // Biceps
            ['name' => 'Barbell Curl', 'muscle_group' => 'biceps', 'equipment' => 'barbell'],
            ['name' => 'Dumbbell Curl', 'muscle_group' => 'biceps', 'equipment' => 'dumbbell'],
            ['name' => 'Hammer Curl', 'muscle_group' => 'biceps', 'equipment' => 'dumbbell'],
            ['name' => 'Preacher Curl', 'muscle_group' => 'biceps', 'equipment' => 'machine'],
            ['name' => 'Cable Curl', 'muscle_group' => 'biceps', 'equipment' => 'cable'],

            // Triceps
            ['name' => 'Tricep Dip', 'muscle_group' => 'triceps', 'equipment' => 'bodyweight'],
            ['name' => 'Close Grip Bench Press', 'muscle_group' => 'triceps', 'equipment' => 'barbell'],
            ['name' => 'Skull Crusher', 'muscle_group' => 'triceps', 'equipment' => 'barbell'],
            ['name' => 'Tricep Pushdown', 'muscle_group' => 'triceps', 'equipment' => 'cable'],
            ['name' => 'Overhead Tricep Extension', 'muscle_group' => 'triceps', 'equipment' => 'dumbbell'],

            // Quads
            ['name' => 'Squat', 'muscle_group' => 'quads', 'equipment' => 'barbell'],
            ['name' => 'Front Squat', 'muscle_group' => 'quads', 'equipment' => 'barbell'],
            ['name' => 'Leg Press', 'muscle_group' => 'quads', 'equipment' => 'machine'],
            ['name' => 'Leg Extension', 'muscle_group' => 'quads', 'equipment' => 'machine'],
            ['name' => 'Lunge', 'muscle_group' => 'quads', 'equipment' => 'bodyweight'],
            ['name' => 'Bulgarian Split Squat', 'muscle_group' => 'quads', 'equipment' => 'dumbbell'],

            // Hamstrings
            ['name' => 'Romanian Deadlift', 'muscle_group' => 'hamstrings', 'equipment' => 'barbell'],
            ['name' => 'Leg Curl', 'muscle_group' => 'hamstrings', 'equipment' => 'machine'],
            ['name' => 'Good Morning', 'muscle_group' => 'hamstrings', 'equipment' => 'barbell'],

            // Glutes
            ['name' => 'Hip Thrust', 'muscle_group' => 'glutes', 'equipment' => 'barbell'],
            ['name' => 'Glute Bridge', 'muscle_group' => 'glutes', 'equipment' => 'bodyweight'],
            ['name' => 'Cable Kickback', 'muscle_group' => 'glutes', 'equipment' => 'cable'],

            // Calves
            ['name' => 'Standing Calf Raise', 'muscle_group' => 'calves', 'equipment' => 'machine'],
            ['name' => 'Seated Calf Raise', 'muscle_group' => 'calves', 'equipment' => 'machine'],

            // Core
            ['name' => 'Plank', 'muscle_group' => 'core', 'equipment' => 'bodyweight'],
            ['name' => 'Crunch', 'muscle_group' => 'core', 'equipment' => 'bodyweight'],
            ['name' => 'Hanging Leg Raise', 'muscle_group' => 'core', 'equipment' => 'bodyweight'],
            ['name' => 'Cable Crunch', 'muscle_group' => 'core', 'equipment' => 'cable'],
            ['name' => 'Ab Wheel Rollout', 'muscle_group' => 'core', 'equipment' => 'other'],

            // Cardio
            ['name' => 'Treadmill Run', 'muscle_group' => 'cardio', 'equipment' => 'machine'],
            ['name' => 'Cycling', 'muscle_group' => 'cardio', 'equipment' => 'machine'],
            ['name' => 'Jump Rope', 'muscle_group' => 'cardio', 'equipment' => 'other'],
            ['name' => 'Rowing Machine', 'muscle_group' => 'cardio', 'equipment' => 'machine'],
        ];

        foreach ($exercises as $exercise) {
            Exercise::create($exercise);
        }
    }
}
