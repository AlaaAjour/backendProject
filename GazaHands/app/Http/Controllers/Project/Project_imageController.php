<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Models\Project\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Project_imageController extends Controller
{
    //index, store, destroy
    public function index($projectId)
    {
        return ProjectImage::where('project_id', $projectId)->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'image' => 'required|image|max:2048',
        ]);

        $path = $request->file('image')->store('projects', 'public');

        $image = ProjectImage::create([
            'project_id' => $request->project_id,
            'image' => $path,
        ]);

        return response()->json([
            'message' => 'Image uploaded successfully',
            'data' => $image
        ]);
    }
    public function destroy(ProjectImage $projectImage)
    {
        Storage::disk('public')->delete($projectImage->image);

        $projectImage->delete();

        return response()->json([
            'message' => 'Image deleted successfully'
        ]);
    }
}
