<?php

use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\MilestoneController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

// Nested routes first so they take precedence over resource {project}
Route::get('projects/{project}/milestones', [MilestoneController::class, 'index']);
Route::post('projects/{project}/milestones', [MilestoneController::class, 'store']);
Route::get('projects/{project}/comments', [CommentController::class, 'indexProject']);
Route::post('projects/{project}/comments', [CommentController::class, 'storeProject']);
Route::apiResource('projects', ProjectController::class);

Route::get('milestones/{milestone}/tasks', [TaskController::class, 'index']);
Route::post('milestones/{milestone}/tasks', [TaskController::class, 'store']);
Route::apiResource('milestones', MilestoneController::class)->only(['show', 'update', 'destroy']);

Route::get('tasks/{task}/comments', [CommentController::class, 'indexTask']);
Route::post('tasks/{task}/comments', [CommentController::class, 'storeTask']);
Route::apiResource('tasks', TaskController::class)->only(['show', 'update', 'destroy']);
