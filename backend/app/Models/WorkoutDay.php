<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class WorkoutDay extends Model
{
    protected $fillable = ['workout_plan_id', 'name', 'day_number', 'notes'];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(WorkoutPlan::class, 'workout_plan_id');
    }

    public function exercises(): BelongsToMany
    {
        return $this->belongsToMany(Exercise::class, 'workout_day_exercises')
            ->withPivot('sets', 'reps', 'weight_kg', 'rest_seconds', 'notes', 'sort_order')
            ->orderByPivot('sort_order')
            ->withTimestamps();
    }
}
