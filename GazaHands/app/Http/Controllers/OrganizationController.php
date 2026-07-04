<?php

namespace App\Http\Controllers;

use App\Models\Project\Donation;
use App\Models\Project\Project;
use App\Models\Project\ProjectRequest;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrganizationController extends Controller
{
 public function showProjectRequest(
        ProjectRequest $projectRequest
    ): JsonResponse {
        return response()->json(
            $projectRequest->load('user')
        );
    }

    public function approveProjectRequest(
        ProjectRequest $projectRequest
    ): JsonResponse {

        $project = Project::create([
            'user_id' => $projectRequest->user_id,
            'category_id' => $projectRequest->category_id,
            'title' => $projectRequest->title,
            'description' => $projectRequest->details,
            'location' => $projectRequest->location,
            'image' => $projectRequest->image,
            'target_amount' => $projectRequest->requested_amount,
            'current_amount' => $projectRequest->requested_amount,
            'status' => 'approved',
            'start_date' => $projectRequest->start_date,
            'end_date' => $projectRequest->end_date,

        ]);

        $projectRequest->update([
            'status' => 'accepted'
        ]);

        NotificationService::send(
            $projectRequest->user_id,
            'تم قبول المشروع',
            'تم قبول مشروعك بنجاح'
        );

        return response()->json([
            'message' => 'Project approved successfully',
            'project' => $project
        ]);
    }
//reject project request
    public function rejectProjectRequest(
        Request $request,
        ProjectRequest $projectRequest
    ): JsonResponse {

        $projectRequest->update([
            'status' => 'rejected',
            'admin_note' => $request->admin_note
        ]);

        NotificationService::send(
            $projectRequest->user_id,
            'تم رفض المشروع',
            'تم رفض مشروعك، يرجى مراجعة الملاحظات'
        );

        return response()->json([
            'message' => 'Project rejected successfully'
        ]);
    }
    //add donation
     public function store(Request $request)
    {
        $donation = Donation::create([
            'user_id' => Auth::id(),
            'project_id' => $request->project_id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'payment_status' => $request->payment_status,
        ]);

        $project = Project::find($request->project_id);

        $project->increment('current_amount', $request->amount);

        NotificationService::send(
            $project->user_id,
            'تبرع جديد',
            'تم استلام تبرع جديد'
        );

        return $donation;
    }

}
