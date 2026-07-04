<?php

namespace App\Http\Controllers;

use App\Models\Project\Project;
use App\Models\workerRequest;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkerController extends Controller
{
     public function projects()
    {
        return response()->json(
            Project::where('status', 'approved')
                ->with('user', 'category')
                ->latest()
                ->get()
        );
    }

    // إرسال طلب عمل
    public function sendWorkRequest(Request $request, Project $project)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $workRequest = workerRequest::create([
            'worker_id' => Auth::id(),
            'project_id' => $project->id,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        // إشعار لصاحب المشروع
        NotificationService::send(
            $project->user_id,
            'طلب عمل جديد',
            'قام أحد العمال بإرسال طلب للعمل في مشروعك.'
        );

        return response()->json([
            'message' => 'Work request sent successfully.',
            'data' => $workRequest
        ], 201);
    }

    // طلباتي
    public function myRequests()
    {
        return response()->json(
            workerRequest::where('worker_id', Auth::id())
                ->with('project')
                ->latest()
                ->get()
        );
    }
}
