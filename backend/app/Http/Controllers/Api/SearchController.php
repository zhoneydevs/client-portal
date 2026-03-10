<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = $request->string('q')->trim();
        $term = $q->toString();
        $limit = min((int) $request->get('limit', 8), 20);

        $projects = [];
        $tasks = [];

        if ($term !== '') {
            $like = '%' . addcslashes($term, '%_\\') . '%';
            $projects = Project::query()
                ->where('name', 'like', $like)
                ->orWhere('description', 'like', $like)
                ->orderBy('name')
                ->limit($limit)
                ->get(['id', 'name']);

            $tasks = Task::query()
                ->with('milestone.project')
                ->where('title', 'like', $like)
                ->orWhere('description', 'like', $like)
                ->orderBy('title')
                ->limit($limit)
                ->get()
                ->map(function (Task $task) {
                    $project = $task->milestone?->project;
                    return [
                        'id' => $task->id,
                        'title' => $task->title,
                        'project_id' => $project?->id,
                        'project_name' => $project?->name,
                    ];
                })
                ->filter(fn ($t) => $t['project_id'] !== null)
                ->values()
                ->all();
        }

        return response()->json([
            'projects' => $projects,
            'tasks' => $tasks,
        ]);
    }
}
