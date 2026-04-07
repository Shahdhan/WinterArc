<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\ExerciseController;
use App\Http\Controllers\Api\FeedController;
use App\Http\Controllers\Api\FollowController;
use App\Http\Controllers\Api\LikeController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ProgressController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\WorkoutDayController;
use App\Http\Controllers\Api\WorkoutPlanController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::prefix('auth')->middleware('throttle:10,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    // Feed
    Route::get('/feed', [FeedController::class, 'index']);

    // Search
    Route::get('/search/users', [SearchController::class, 'users']);

    // Posts
    Route::get('/posts', [PostController::class, 'index']);
    Route::post('/posts', [PostController::class, 'store']);
    Route::get('/posts/{post}', [PostController::class, 'show']);
    Route::delete('/posts/{post}', [PostController::class, 'destroy']);
    Route::post('/posts/{post}/like', [LikeController::class, 'toggle']);
    Route::get('/posts/{post}/comments', [CommentController::class, 'index']);
    Route::post('/posts/{post}/comments', [CommentController::class, 'store']);
    Route::delete('/posts/{post}/comments/{comment}', [CommentController::class, 'destroy']);

    // Progress
    Route::get('/progress', [ProgressController::class, 'index']);
    Route::post('/progress', [ProgressController::class, 'store']);
    Route::get('/progress/{progressCheck}', [ProgressController::class, 'show']);
    Route::put('/progress/{progressCheck}', [ProgressController::class, 'update']);
    Route::delete('/progress/{progressCheck}', [ProgressController::class, 'destroy']);

    // Workout Plans
    Route::get('/workout-plans', [WorkoutPlanController::class, 'index']);
    Route::post('/workout-plans', [WorkoutPlanController::class, 'store']);
    Route::get('/workout-plans/{workoutPlan}', [WorkoutPlanController::class, 'show']);
    Route::put('/workout-plans/{workoutPlan}', [WorkoutPlanController::class, 'update']);
    Route::delete('/workout-plans/{workoutPlan}', [WorkoutPlanController::class, 'destroy']);
    Route::post('/workout-plans/{workoutPlan}/activate', [WorkoutPlanController::class, 'activate']);
    Route::post('/workout-plans/{workoutPlan}/days', [WorkoutDayController::class, 'store']);
    Route::put('/workout-plans/{workoutPlan}/days/{workoutDay}', [WorkoutDayController::class, 'update']);
    Route::delete('/workout-plans/{workoutPlan}/days/{workoutDay}', [WorkoutDayController::class, 'destroy']);
    Route::post('/workout-plans/{workoutPlan}/days/{workoutDay}/exercises', [WorkoutDayController::class, 'addExercise']);
    Route::delete('/workout-plans/{workoutPlan}/days/{workoutDay}/exercises/{exercise}', [WorkoutDayController::class, 'removeExercise']);

    // Exercises
    Route::get('/exercises', [ExerciseController::class, 'index']);
    Route::post('/exercises', [ExerciseController::class, 'store']);

    // Profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar']);

    // Users
    Route::get('/users/{username}', [UserController::class, 'show']);
    Route::get('/users/{username}/posts', [UserController::class, 'posts']);
    Route::get('/users/{username}/followers', [UserController::class, 'followers']);
    Route::get('/users/{username}/following', [UserController::class, 'following']);
    Route::post('/users/{username}/follow', [FollowController::class, 'follow']);
    Route::delete('/users/{username}/follow', [FollowController::class, 'unfollow']);
});
