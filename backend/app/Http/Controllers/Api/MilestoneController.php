<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Milestone;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MilestoneController extends Controller
{
    public function index(Project $project): JsonResponse
    {
        $milestones = $project->milestones()->with('tasks')->orderBy('due_date')->get();
        return response()->json($milestones);
    }

    public function store(Request $request, Project $project): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'due_date' => 'nullable|date',
            'status' => 'nullable|string|in:on_track,at_risk,blocked',
        ]);
        $validated['project_id'] = $project->id;
        $validated['status'] = $validated['status'] ?? 'on_track';
        $milestone = Milestone::create($validated);

        Activity::create([
            'project_id' => $project->id,
            'user_id' => $request->user()?->id,
            'description' => sprintf('Milestone created: %s', $milestone->name),
        ]);
        return response()->json($milestone, 201);
    }

    public function show(Milestone $milestone): JsonResponse
    {
        $milestone->load('tasks');
        return response()->json($milestone);
    }

    public function update(Request $request, Milestone $milestone): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'due_date' => 'nullable|date',
            'status' => 'sometimes|string|in:on_track,at_risk,blocked',
        ]);
        $milestone->update($validated);

        Activity::create([
            'project_id' => $milestone->project_id,
            'user_id' => $request->user()?->id,
            'description' => sprintf('Milestone updated: %s', $milestone->name),
        ]);
        return response()->json($milestone);
    }

    public function destroy(Milestone $milestone): JsonResponse
    {
        Activity::create([
            'project_id' => $milestone->project_id,
            'user_id' => request()->user()?->id,
            'description' => sprintf('Milestone deleted: %s', $milestone->name),
        ]);

        $milestone->delete();
        return response()->json(null, 204);
    }
}
