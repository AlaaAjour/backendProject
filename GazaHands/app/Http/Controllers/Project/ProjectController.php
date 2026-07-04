<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Models\Project\Project;
use Illuminate\Http\JsonResponse;

class ProjectController extends Controller
{
    //index,show
    public function index(): JsonResponse
    {
        $projects = Project::with([
            'user',
            'category',
            'images',
            'updates'
        ])
            ->where('status', 'approved')
            ->latest()
            ->get();

        return response()->json($projects);
    }

    public function show(Project $project): JsonResponse
    {
        return response()->json(
            $project->load([
                'user',
                'category',
                'donations',
                'images',
                'updates'
            ])
        );
    }
}
