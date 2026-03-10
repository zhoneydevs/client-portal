<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\MilestoneController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('user', [AuthController::class, 'user']);
    Route::get('search', [SearchController::class, 'index']);
    Route::get('users', [UserController::class, 'index']);
    Route::post('logout', [AuthController::class, 'logout']);

    Route::get('my/tasks', [TaskController::class, 'myTasks']);

    // Nested routes first so they take precedence over resource {project}
    Route::get('projects/{project}/milestones', [MilestoneController::class, 'index']);
    Route::post('projects/{project}/milestones', [MilestoneController::class, 'store'])->middleware('manager');
    Route::get('projects/{project}/comments', [CommentController::class, 'indexProject']);
    Route::post('projects/{project}/comments', [CommentController::class, 'storeProject']);
    Route::apiResource('projects', ProjectController::class)->middleware('manager', ['except' => ['index', 'show']]);

    Route::get('milestones/{milestone}/tasks', [TaskController::class, 'index']);
    Route::post('milestones/{milestone}/tasks', [TaskController::class, 'store'])->middleware('manager');
    Route::apiResource('milestones', MilestoneController::class)->only(['show', 'update', 'destroy'])->middleware('manager', ['except' => ['show']]);

    Route::get('tasks/{task}/comments', [CommentController::class, 'indexTask']);
    Route::post('tasks/{task}/comments', [CommentController::class, 'storeTask']);
    Route::put('comments/{comment}', [CommentController::class, 'update']);
    Route::delete('comments/{comment}', [CommentController::class, 'destroy']);
    Route::apiResource('tasks', TaskController::class)->only(['show', 'update', 'destroy'])->middleware('manager', ['except' => ['show']]);
});
