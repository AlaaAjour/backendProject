<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Models\Project\Donation;
use App\Models\Project\Project;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
{
    //store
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
