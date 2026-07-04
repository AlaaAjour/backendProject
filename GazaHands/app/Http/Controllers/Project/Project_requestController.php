<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Models\Project\ProjectRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class Project_requestController extends Controller
{
    //index, show, add, destroy
    public function index(): JsonResponse
    {
        return response()->json(
            ProjectRequest::with(['user', 'category'])
                ->latest()
                ->get()
        );
    }

    public function show(ProjectRequest $projectRequest): JsonResponse
    {
        return response()->json(
            $projectRequest->load(['user', 'category'])
        );
    }

    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'details' => 'required|string',
            'location' => 'required|string|max:255',
            'image' => 'required|image|max:2048',
            'requested_amount' => 'required|numeric|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);
        $path = $request->file('image')->store('projects', 'public');
        $projectRequest = ProjectRequest::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'details' => $validated['details'],
            'location' => $validated['location'],
            'image' => $path,
            'requested_amount' => $validated['requested_amount'],
            'current_amount' => 0,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Project request submitted successfully',
            'project_request' => $projectRequest
        ], 201);
    }

    public function destroy(ProjectRequest $projectRequest): JsonResponse
    {
        if ($projectRequest->user_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($projectRequest->status !== 'pending') {
            return response()->json([
                'message' => 'Cannot delete processed request'
            ], 400);
        }

        $projectRequest->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}
