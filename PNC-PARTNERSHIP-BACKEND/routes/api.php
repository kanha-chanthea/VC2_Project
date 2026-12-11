<?php

use App\Http\Controllers\FileUploadController;
use App\Http\Controllers\PartnerContactController;

use App\Http\Controllers\AgreementController;
use App\Http\Controllers\Api\AgreementCategoryController;
use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\EventStreamController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\NotificationPreferenceController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\PartnerController;
use Illuminate\Support\Facades\Route;



// Named 'login' route — safety net for auth middleware redirects
Route::get('/login', function () {
    return response()->json([
        'success' => false,
        'message' => 'You are not authenticated. Please login first to access this resource.',
    ], 401);
})->name('login');

// Alias to keep /api/login consistent with the rest of the API response format

Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::get('partners/{partner}/logo', [PartnerController::class, 'logo']);

// SSE Event Stream — authenticates via ?token= query parameter (EventSource cannot send headers)
Route::get('/events', [EventStreamController::class, 'stream']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/password/change', [AuthController::class, 'changePassword']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/avatar', [ProfileController::class, 'uploadAvatar']);

    // User management
    Route::get('/users/search', [UserController::class, 'search'])->middleware('permission:view-users');
    Route::get('/users/filter', [UserController::class, 'filter'])->middleware('permission:view-users');
    Route::get('/users/{id}', [UserController::class, 'show'])->middleware('permission:view-users');
    Route::post('/users', [UserController::class, 'store'])->middleware('permission:create-users');
    Route::put('/users/{id}', [UserController::class, 'update'])->middleware('permission:edit-users');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->middleware('permission:delete-users');
    Route::patch('/users/{id}/activate', [UserController::class, 'activate'])->middleware('permission:edit-users');
    Route::patch('/users/{id}/deactivate', [UserController::class, 'deactivate'])->middleware('permission:deactivate-users');
    Route::patch('/users/{id}/assign-role', [UserController::class, 'assignRole'])->middleware('permission:assign-roles');
    Route::get('/users', [UserController::class, 'index'])->middleware('permission:view-users');

    // Partner
    Route::get('partners', [PartnerController::class, 'index'])->middleware('permission:view-partners');
    Route::post('partners', [PartnerController::class, 'store'])->middleware('permission:register-partner');
    Route::get('partners/{partner}', [PartnerController::class, 'show'])->middleware('permission:view-partners');
    Route::put('partners/{partner}', [PartnerController::class, 'update'])->middleware('permission:edit-partner');
    Route::delete('partners/{partner}', [PartnerController::class, 'destroy'])->middleware('permission:delete-partner');
    Route::patch('partners/{partner}/status', [PartnerController::class, 'updateStatus'])->middleware('permission:edit-partner');
    Route::post('partners/{partner}/archive', [PartnerController::class, 'archive'])->middleware('permission:archive-partner');
    Route::post('partners/{partner}/restore', [PartnerController::class, 'restore'])->middleware('permission:archive-partner');
    Route::post('partners/{partner}/logo', [PartnerController::class, 'uploadLogo'])->middleware('permission:register-partner|edit-partner');
    Route::get('partners/{partner}/documents', [PartnerController::class, 'getDocuments'])->middleware('permission:view-partners');
    Route::post('partners/{partner}/documents', [PartnerController::class, 'uploadDocuments'])->middleware('permission:upload-files');
    Route::delete('partners/{partner}/documents/{attachment}', [PartnerController::class, 'deleteDocument'])->middleware('permission:delete-files');

    //partner contact
    Route::get('/contacts', [PartnerContactController::class, 'index'])->middleware('permission:view-contacts');
    Route::post('/contacts', [PartnerContactController::class, 'create'])->middleware('permission:add-contact');
    Route::get('/contacts/{id}', [PartnerContactController::class, 'show'])->middleware('permission:view-contacts');
    Route::put('/contacts/{id}', [PartnerContactController::class, 'update'])->middleware('permission:edit-contact');
    Route::delete('/contacts/{id}', [PartnerContactController::class, 'destroy'])->middleware('permission:delete-contact');
    Route::patch('/contacts/{id}/set-primary', [PartnerContactController::class, 'setPrimary'])->middleware('permission:edit-contact');

    //agreement categories
    Route::get('agreement-categories', [AgreementCategoryController::class, 'index'])->middleware('permission:view-agreement-categories');
    Route::post('agreement-categories', [AgreementCategoryController::class, 'store'])->middleware('permission:create-agreement-categories');
    Route::get('agreement-categories/{agreementCategory}', [AgreementCategoryController::class, 'show'])->middleware('permission:view-agreement-categories');
    Route::put('agreement-categories/{agreementCategory}', [AgreementCategoryController::class, 'update'])->middleware('permission:edit-agreement-categories');
    Route::delete('agreement-categories/{agreementCategory}', [AgreementCategoryController::class, 'destroy'])->middleware('permission:delete-agreement-categories');

    //agreements
    Route::get('agreements', [AgreementController::class, 'index'])->middleware('permission:view-agreements');
    Route::post('agreements', [AgreementController::class, 'store'])->middleware('permission:create-agreement');
    Route::get('agreements/{agreement}', [AgreementController::class, 'show'])->middleware('permission:view-agreements');
    Route::put('agreements/{agreement}', [AgreementController::class, 'update'])->middleware('permission:edit-agreement');
    Route::delete('agreements/{agreement}', [AgreementController::class, 'destroy'])->middleware('permission:delete-agreement');

    Route::prefix('agreements/{agreement}')->group(function () {
        Route::post('upload-document', [AgreementController::class, 'uploadDocument'])->middleware('permission:upload-agreement');
        Route::get('download-document', [AgreementController::class, 'downloadDocument'])->middleware('permission:view-agreements');
        Route::post('renew', [AgreementController::class, 'renew'])->middleware('permission:renew-agreement');
        Route::post('terminate', [AgreementController::class, 'terminate'])->middleware('permission:edit-agreement');
        Route::patch('status', [AgreementController::class, 'updateStatus'])->middleware('permission:track-agreement-status');
        Route::post('submit-for-approval', [AgreementController::class, 'submitForApproval'])->middleware('permission:edit-agreement');
        Route::post('process-approval', [AgreementController::class, 'processApproval'])->middleware('permission:edit-agreement');
        Route::get('history', [AgreementController::class, 'history'])->middleware('permission:view-agreements');
        Route::get('reports', [AgreementController::class, 'reports'])->middleware('permission:view-reports');
    });

    // Dashboard
    Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->middleware('permission:admin-dashboard');
    Route::get('/dashboard/partner-officer-stats', [DashboardController::class, 'partnerOfficerStats'])->middleware('permission:partnership-dashboard');
    Route::get('/dashboard/recent-activity', [DashboardController::class, 'recentActivity'])->middleware('permission:admin-dashboard');
    Route::get('/manager/dashboard/stats',[DashboardController::class, 'managerStats'])->middleware('permission:manager-dashboard');

    // Activities
    Route::get('/activities', [ActivityController::class, 'index'])->middleware('permission:view-activities');
    Route::post('/activities', [ActivityController::class, 'store'])->middleware('permission:create-activities');
    Route::get('/activities/{activity}', [ActivityController::class, 'show'])->middleware('permission:view-activities');
    Route::put('/activities/{activity}', [ActivityController::class, 'update'])->middleware('permission:edit-activities');
    Route::delete('/activities/{activity}', [ActivityController::class, 'destroy'])->middleware('permission:delete-activities');
    Route::post('/activities/{activity}/attachments', [ActivityController::class, 'uploadAttachments'])->middleware('permission:create-activities');
    Route::delete('/activities/{activity}/attachments/{attachment}', [ActivityController::class, 'deleteAttachment'])->middleware('permission:edit-activities');

    // Activity Notes
    Route::get('/activities/{activity}/notes', [\App\Http\Controllers\Api\ActivityNoteController::class, 'index'])->middleware('permission:view-activities');
    Route::post('/activities/{activity}/notes', [\App\Http\Controllers\Api\ActivityNoteController::class, 'store'])->middleware('permission:create-activities');
    Route::put('/activity-notes/{note}', [\App\Http\Controllers\Api\ActivityNoteController::class, 'update'])->middleware('permission:edit-activities');
    Route::delete('/activity-notes/{note}', [\App\Http\Controllers\Api\ActivityNoteController::class, 'destroy'])->middleware('permission:delete-activities');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->middleware('permission:view-notifications');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::get('/notifications/type-counts', [NotificationController::class, 'typeCounts']);
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy']);

    // Notification Preferences
    Route::get('/notification-preferences', [NotificationPreferenceController::class, 'index']);
    Route::post('/notification-preferences/{type}/toggle', [NotificationPreferenceController::class, 'toggle']);
    Route::put('/notification-preferences', [NotificationPreferenceController::class, 'updateAll']);

    // Analytics
    Route::get('/analytics/overview', [AnalyticsController::class, 'overview'])->middleware('permission:view-reports');
    Route::get('/analytics/dashboard', [AnalyticsController::class, 'dashboard'])->middleware('permission:view-reports');
    Route::get('/analytics/partnership-growth', [AnalyticsController::class, 'partnershipGrowth'])->middleware('permission:view-reports');

    //route for the file upload
    Route::get('/files', [FileUploadController::class, 'index'])->middleware('permission:download-files');
    Route::post('/files', [FileUploadController::class, 'store'])->middleware('permission:upload-files');
    Route::get('/files/{id}', [FileUploadController::class, 'show'])->middleware('permission:download-files');
    Route::delete('/files/{id}', [FileUploadController::class, 'destroy'])->middleware('permission:delete-files');

    // Lookup / Reference data
    Route::get('/lookups', [\App\Http\Controllers\Api\LookupController::class, 'all']);
    Route::get('/lookups/{type}', [\App\Http\Controllers\Api\LookupController::class, 'byType']);

    // Role & Permission management
    Route::get('/roles', [RoleController::class, 'index'])->middleware('permission:view-roles');
    Route::post('/roles', [RoleController::class, 'store'])->middleware('permission:create-roles');
    Route::get('/roles/{id}', [RoleController::class, 'show'])->middleware('permission:view-roles');
    Route::put('/roles/{id}', [RoleController::class, 'update'])->middleware('permission:edit-roles');
    Route::delete('/roles/{id}', [RoleController::class, 'destroy'])->middleware('permission:delete-roles');
    Route::post('/roles/{id}/sync-permissions', [RoleController::class, 'syncPermissions'])->middleware('permission:assign-permissions');

    Route::get('/permissions', [PermissionController::class, 'index'])->middleware('permission:view-roles');
    Route::get('/permissions/all', [PermissionController::class, 'listAll'])->middleware('permission:view-roles');
});
