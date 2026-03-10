<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = Project::with('milestones')->orderByDesc('updated_at');
        if ($request->filled('status')) $q->where('status', $request->string('status'));
        return response()->json($q->get());
    }

    public function store(Request $request): JsonResponse
    {
        $v = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string|in:on_track,at_risk,blocked',
            'due_date' => 'nullable|date',
        ]);
        if (empty($v['status'])) $v['status'] = 'on_track';
        $project = Project::create($v);

        Activity::create([
            'project_id' => $project->id,
            'user_id' => $request->user()?->id,
            'description' => sprintf('Project created: %s', $project->name),
        ]);

        return response()->json($project, 201);
    }

    public function show(Project $project): JsonResponse
    {
        $project->load([
            'milestones.tasks.assignee',
            'milestones.tasks.comments.user',
            'comments.user',
            'activities.user',
        ]);
        return response()->json($project);
    }

    public function update(Request $request, Project $project): JsonResponse
    {
        $v = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|string|in:on_track,at_risk,blocked',
            'due_date' => 'nullable|date',
        ]);
        $project->update($v);

        Activity::create([
            'project_id' => $project->id,
            'user_id' => $request->user()?->id,
            'description' => sprintf('Project updated: %s', $project->name),
        ]);

        return response()->json($project);
    }

    public function destroy(Project $project): JsonResponse
    {
        $project->delete();
        return response()->json(null, 204);
    }
}
