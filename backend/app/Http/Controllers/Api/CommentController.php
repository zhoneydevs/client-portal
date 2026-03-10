<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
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
        $v = $request->validate(['body' => 'required|string']);
        $c = Comment::create([
            'body' => $v['body'],
            'project_id' => $project->id,
            'user_id' => $request->user()->id,
        ]);
        $c->load('user');

        Activity::create([
            'project_id' => $project->id,
            'user_id' => $request->user()?->id,
            'description' => 'Comment added on project.',
        ]);

        return response()->json($c, 201);
    }

    public function indexTask(Task $task): JsonResponse
    {
        return response()->json($task->comments()->with('user')->orderBy('created_at')->get());
    }

    public function storeTask(Request $request, Task $task): JsonResponse
    {
        $v = $request->validate(['body' => 'required|string']);
        $c = Comment::create([
            'body' => $v['body'],
            'task_id' => $task->id,
            'user_id' => $request->user()->id,
        ]);
        $c->load('user');

        $task->loadMissing('milestone');
        $projectId = $task->milestone->project_id ?? null;
        if ($projectId) {
            Activity::create([
                'project_id' => $projectId,
                'user_id' => $request->user()?->id,
                'description' => 'Comment added on task.',
            ]);
        }

        return response()->json($c, 201);
    }

    public function update(Request $request, Comment $comment): JsonResponse
    {
        $user = $request->user();
        if ($comment->user_id !== $user->id && $user->role !== 'manager') {
            abort(403, 'Only the comment author or a manager can edit this comment.');
        }
        $v = $request->validate(['body' => 'required|string']);
        $comment->update(['body' => $v['body']]);
        $comment->load('user');
        return response()->json($comment);
    }

    public function destroy(Request $request, Comment $comment): JsonResponse
    {
        $user = $request->user();
        if ($comment->user_id !== $user->id && $user->role !== 'manager') {
            abort(403, 'Only the comment author or a manager can delete this comment.');
        }
        $comment->delete();
        return response()->json(null, 204);
    }
}
