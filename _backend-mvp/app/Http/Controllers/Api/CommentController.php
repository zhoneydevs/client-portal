<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function indexProject(Project $project): JsonResponse
    {
        return response()->json($project->comments()->with('user')->orderBy('created_at')->get());
    }

    public function storeProject(Request $request, Project $project): JsonResponse
    {
        $v = $request->validate(['body' => 'required|string', 'user_id' => 'required|exists:users,id']);
        $v['project_id'] = $project->id;
        $c = Comment::create($v);
        $c->load('user');
        return response()->json($c, 201);
    }

    public function indexTask(Task $task): JsonResponse
    {
        return response()->json($task->comments()->with('user')->orderBy('created_at')->get());
    }

    public function storeTask(Request $request, Task $task): JsonResponse
    {
        $v = $request->validate(['body' => 'required|string', 'user_id' => 'required|exists:users,id']);
        $v['task_id'] = $task->id;
        $c = Comment::create($v);
        $c->load('user');
        return response()->json($c, 201);
    }
}
