<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('muscle_group', [
                'chest', 'back', 'shoulders', 'biceps', 'triceps',
                'forearms', 'core', 'quads', 'hamstrings', 'glutes',
                'calves', 'full_body', 'cardio',
            ]);
            $table->enum('equipment', [
                'barbell', 'dumbbell', 'machine', 'cable',
                'bodyweight', 'bands', 'kettlebell', 'other',
            ])->default('other');
            $table->text('instructions')->nullable();
            $table->boolean('is_custom')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
};
