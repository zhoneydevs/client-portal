<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Milestone;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function myTasks(Request $request): JsonResponse
    {
        $user = $request->user();

        $tasks = Task::with(['milestone.project', 'assignee'])
            ->where('assignee_id', $user->id)
            ->orderBy('id')
            ->get();

        return response()->json($tasks);
    }

    public function index(Milestone $milestone): JsonResponse
    {
        return response()->json($milestone->tasks()->with('assignee')->orderBy('id')->get());
    }

    public function store(Request $request, Milestone $milestone): JsonResponse
    {
        $v = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:65535',
            'status' => 'nullable|string|in:todo,in_progress,review,done',
            'due_date' => 'nullable|date',
            'estimate_hours' => 'nullable|integer|min:0',
            'priority' => 'nullable|string|in:normal,high',
            'assignee_id' => 'nullable|exists:users,id',
        ]);
        $v['milestone_id'] = $milestone->id;
        $v['status'] = $v['status'] ?? 'todo';
        $task = Task::create($v);

        Activity::create([
            'project_id' => $milestone->project_id,
            'user_id' => $request->user()?->id,
            'description' => sprintf('Task created: %s', $task->title),
        ]);

        return response()->json($task, 201);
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
            'description' => 'nullable|string|max:65535',
            'status' => 'sometimes|string|in:todo,in_progress,review,done',
            'due_date' => 'nullable|date',
            'estimate_hours' => 'nullable|integer|min:0',
            'priority' => 'nullable|string|in:normal,high',
            'assignee_id' => 'nullable|exists:users,id',
        ]);
        $originalStatus = $task->status;
        $originalAssignee = $task->assignee_id;

        $task->update($v);

        $task->loadMissing('milestone');
        $projectId = $task->milestone->project_id ?? null;

        $changes = [];
        if (array_key_exists('status', $v) && $originalStatus !== $task->status) {
            $changes[] = sprintf('status: %s → %s', $originalStatus, $task->status);
        }
        if (array_key_exists('assignee_id', $v) && $originalAssignee !== $task->assignee_id) {
            $changes[] = sprintf(
                'assignee: %s → %s',
                $originalAssignee ?? 'none',
                $task->assignee_id ?? 'none'
            );
        }

        if ($projectId && $changes) {
            Activity::create([
                'project_id' => $projectId,
                'user_id' => $request->user()?->id,
                'description' => sprintf(
                    'Task updated: %s (%s)',
                    $task->title,
                    implode('; ', $changes)
                ),
            ]);
        }

        return response()->json($task);
    }

    public function destroy(Task $task): JsonResponse
    {
        $task->delete();
        return response()->json(null, 204);
    }
}
