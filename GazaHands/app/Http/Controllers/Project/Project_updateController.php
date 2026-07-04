<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Models\Project\Project;
use App\Models\Project\ProjectUpdate;
use Illuminate\Http\Request;

class Project_updateController extends Controller
{
    //index, store, show, update, destroy
    public function index()
    {
        return response()->json(
            ProjectUpdate::latest()->get()
        );
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'progress_percentage' => 'required|integer|min:0|max:100',
        ]);

        $update = ProjectUpdate::create($validated);

        return response()->json([
            'message' => 'Project update created successfully',
            'data' => $update
        ], 201);
    }

    public function show(ProjectUpdate $projectUpdate)
    {
        return response()->json($projectUpdate);
    }

    public function update(Request $request, ProjectUpdate $projectUpdate)
    {
        $validated = $request->validate([
            'project_id' => 'sometimes|required|exists:projects,id',
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'progress_percentage' => 'sometimes|required|integer|min:0|max:100',
        ]);
        $projectUpdate->update($validated);

        return response()->json([
            'message' => 'Project update updated successfully',
            'data' => $projectUpdate
        ]);
    }
    public function destroy(ProjectUpdate $projectUpdate)
    {
        $projectUpdate->delete();

        return response()->json([
            'message' => 'Project update deleted successfully'
        ]);
    }
}
