<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatGPTController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Project\CategoryController;
use App\Http\Controllers\Project\DonationController;
use App\Http\Controllers\Project\Project_imageController;
use App\Http\Controllers\Project\Project_requestController;
use App\Http\Controllers\Project\Project_updateController;
use App\Http\Controllers\Project\ProjectController;

Route::group(['middleware' => 'auth:sanctum'], function () {
    // User routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    // ChatGPT routes
    Route::get('/conversations', [ChatGPTController::class, 'index']);
    Route::get('/conversations/{conversation}', [ChatGPTController::class, 'show']);
    Route::post('/chat/send', [ChatGPTController::class, 'send']);
    Route::delete('/conversations/{conversation}', [ChatGPTController::class, 'destroy']);
    // Contact routes
    Route::get('/contacts', [ContactController::class, 'index']);
    Route::get('/contacts/{contact}', [ContactController::class, 'show']);
    // Messages
    Route::get('/messages', [MessageController::class, 'index']);
    Route::post('/messages', [MessageController::class, 'store']);
    Route::get('/messages/{userId}', [MessageController::class, 'conversation']);
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::put('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
    // Donations
    Route::post('/donations', [DonationController::class, 'store']);
    // Project Updates
    // Route::apiResource('project-updates', Project_updateController::class);
    Route::get('/project-updates', [Project_updateController::class, 'index']);
    Route::post('/project-updates', [Project_updateController::class, 'store']);
    Route::get('/project-updates/{projectUpdate}', [Project_updateController::class, 'show']);
    Route::put('/project-updates/{projectUpdate}', [Project_updateController::class, 'update']);
    Route::delete('/project-updates/{projectUpdate}', [Project_updateController::class, 'destroy']);

    // Project Requests
    // Route::apiResource('project-requests', Project_requestController::class);
    Route::get('/project-requests', [Project_requestController::class, 'index']);
    Route::post('/project-requests', [Project_requestController::class, 'add']);
    Route::get('/project-requests/{projectRequest}', [Project_requestController::class, 'show']);
    Route::put('/project-requests/{projectRequest}', [Project_requestController::class, 'update']);
    Route::delete('/project-requests/{projectRequest}', [Project_requestController::class, 'destroy']);

    // Project Images
    Route::get('/projects/{projectId}/images', [Project_imageController::class, 'index']);
    Route::post('/project-images', [Project_imageController::class, 'store']);
    Route::delete('/project-images/{projectImage}', [Project_imageController::class, 'destroy']);
    //category
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);
    Route::put('/categories/{category}', [CategoryController::class, 'update']);
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);
});
// Authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
// Contact form route
Route::post('/contact', [ContactController::class, 'store']);
Route::prefix('admin')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard']);
        Route::get('/users', [AdminController::class, 'users']);
        Route::get('/users/{user}', [AdminController::class, 'showUser']);
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser']);
        Route::get('/projects', [AdminController::class, 'projects']);
        Route::get('/projects/{project}', [AdminController::class, 'showProject']);
        Route::delete('/projects/{project}', [AdminController::class, 'deleteProject']);
        Route::get('/project-requests', [AdminController::class, 'projectRequests']);
        Route::get('/project-requests/{projectRequest}', [AdminController::class, 'showProjectRequest']);
        Route::put('/project-requests/{projectRequest}/approve', [AdminController::class, 'approveProjectRequest']);
        Route::put('/project-requests/{projectRequest}/reject', [AdminController::class, 'rejectProjectRequest']);
        Route::get('/donations', [AdminController::class, 'donations']);
        Route::get('/donations/{donation}', [AdminController::class, 'showDonation']);
        Route::get('/contacts', [AdminController::class, 'contacts']);
        Route::get('/contacts/{contact}', [AdminController::class, 'showContact']);
        Route::delete('/contacts/{contact}', [AdminController::class, 'deleteContact']);
        Route::get('/notifications', [AdminController::class, 'notifications']);
    });
Route::apiResource('projects', ProjectController::class)
    ->only([
        'index',
        'show'
    ]);
Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/projects/{project}', [ProjectController::class, 'show']);
Route::post('/admin/login', [AuthController::class, 'adminLogin']);
/*
|--------------------------------------------------------------------------
| Worker Routes
|--------------------------------------------------------------------------
*/

Route::prefix('worker')
    ->middleware(['auth:sanctum', 'worker'])
    ->group(function () {

        Route::post('/project-requests', [Project_requestController::class, 'store']);
        Route::get('/project-requests', [Project_requestController::class, 'index']);
        Route::get('/project-requests/{projectRequest}', [Project_requestController::class, 'show']);
        Route::put('/project-requests/{projectRequest}', [Project_requestController::class, 'update']);
        Route::delete('/project-requests/{projectRequest}', [Project_requestController::class, 'destroy']);

    });
    /*
|--------------------------------------------------------------------------
| Organization Routes
|--------------------------------------------------------------------------
*/

Route::prefix('organization')
    ->middleware(['auth:sanctum', 'organization'])
    ->group(function () {

        Route::post('/project-requests', [Project_requestController::class, 'store']);
        Route::get('/project-requests', [Project_requestController::class, 'index']);
        Route::get('/project-requests/{projectRequest}', [Project_requestController::class, 'show']);
        Route::put('/project-requests/{projectRequest}', [Project_requestController::class, 'update']);
        Route::delete('/project-requests/{projectRequest}', [Project_requestController::class, 'destroy']);

        Route::post('/project-updates', [Project_updateController::class, 'store']);
        Route::get('/project-updates', [Project_updateController::class, 'index']);

    });
    /*
|--------------------------------------------------------------------------
| Supplier Routes
|--------------------------------------------------------------------------
*/

Route::prefix('supplier')
    ->middleware(['auth:sanctum', 'supplier'])
    ->group(function () {

        Route::post('/project-requests', [Project_requestController::class, 'store']);
        Route::get('/project-requests', [Project_requestController::class, 'index']);
        Route::get('/project-requests/{projectRequest}', [Project_requestController::class, 'show']);
        Route::put('/project-requests/{projectRequest}', [Project_requestController::class, 'update']);
        Route::delete('/project-requests/{projectRequest}', [Project_requestController::class, 'destroy']);

    });
