<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Milestone;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Milestone $milestone): JsonResponse
    {
        return response()->json($milestone->tasks()->with('assignee')->orderBy('id')->get());
    }

    public function store(Request $request, Milestone $milestone): JsonResponse
    {
        $v = $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'nullable|string|in:todo,in_progress,done',
            'assignee_id' => 'nullable|exists:users,id',
        ]);
        $v['milestone_id'] = $milestone->id;
        $v['status'] = $v['status'] ?? 'todo';
        return response()->json(Task::create($v), 201);
    }

    public function show(Task $task): JsonResponse
    {
        $task->load(['milestone.project', 'comments.user']);
        return response()->json($task);
    }

    public function update(Request $request, Task $task): JsonResponse
    {
        $v = $request->validate([
            'title' => 'sometimes|string|max:255',
            'status' => 'sometimes|string|in:todo,in_progress,done',
            'assignee_id' => 'nullable|exists:users,id',
        ]);
        $task->update($v);
        return response()->json($task);
    }

    public function destroy(Task $task): JsonResponse
    {
        $task->delete();
        return response()->json(null, 204);
    }
}
