<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Notification;
use App\Models\Project\Donation;
use App\Models\Project\Project;
use App\Models\Project\ProjectRequest;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AdminController extends Controller
{
    //Dashboard

    public function dashboard(): JsonResponse
    {
        return response()->json([
            'users_count' => User::count(),
            'projects_count' => Project::count(),
            'project_requests_count' => ProjectRequest::count(),
            'donations_count' => Donation::count(),
            'total_donations' => Donation::sum('amount'),
        ]);
    }

    // Users

    public function users(): JsonResponse
    {
        return response()->json(
            User::latest()->get()
        );
    }

    public function showUser(User $user): JsonResponse
    {
        return response()->json($user);
    }

    public function deleteUser(User $user): JsonResponse
    {
        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully'
        ]);
    }

    // Projects

    public function projects(): JsonResponse
    {
        return response()->json(
            Project::with('user', 'category')
                ->latest()
                ->get()
        );
    }

    public function showProject(Project $project): JsonResponse
    {
        return response()->json(
            $project->load('user', 'category')
        );
    }

    public function deleteProject(Project $project): JsonResponse
    {
        $project->delete();

        return response()->json([
            'message' => 'Project deleted successfully'
        ]);
    }

    // Project Requests

    public function projectRequests(): JsonResponse
    {
        return response()->json(
            ProjectRequest::with('user')
                ->latest()
                ->get()
        );
    }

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

    // Donations

    public function donations(): JsonResponse
    {
        return response()->json(
            Donation::with('user', 'project')
                ->latest()
                ->get()
        );
    }

    public function showDonation(
        Donation $donation
    ): JsonResponse {

        return response()->json(
            $donation->load('user', 'project')
        );
    }
    // Contacts
    public function contacts(): JsonResponse
    {
        return response()->json(
            Contact::latest()->get()
        );
    }

    public function showContact(
        Contact $contact
    ): JsonResponse {

        return response()->json($contact);
    }

    public function deleteContact(
        Contact $contact
    ): JsonResponse {

        $contact->delete();

        return response()->json([
            'message' => 'Contact deleted successfully'
        ]);
    }

    //notifications

    public function notifications(): JsonResponse
    {
        return response()->json(
            Notification::latest()->get()
        );
    }
}
