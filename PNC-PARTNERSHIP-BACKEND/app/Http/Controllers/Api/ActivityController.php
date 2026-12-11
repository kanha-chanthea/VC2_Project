<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreActivityRequest;
use App\Http\Requests\UpdateActivityRequest;
use App\Http\Resources\ActivityResource;
use App\Models\Activity;
use App\Models\Attachment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    /**
     * Display a paginated list of activities.
     */
    public function index(Request $request): JsonResponse
    {
        $activities = Activity::with(['partner', 'creator', 'attachments'])
            ->latest()
            ->paginate($request->get('per_page', 20));

        return $this->respondWithPagination(
            $activities,
            'Activities retrieved successfully.',
            ActivityResource::class
        );
    }

    /**
     * Store a newly created activity.
     */
    public function store(StoreActivityRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();
        $data['activity_date'] ??= now()->toDateString();
        $data['title'] ??= 'Untitled Activity';

        $uploadedFiles = $request->hasFile('attachments') ? $request->file('attachments') : [];
        unset($data['attachments']);

        $activity = Activity::create($data);

        // Handle multiple file uploads
        foreach ($uploadedFiles as $file) {
            $path = $file->store('activities', 'public');

            Attachment::create([
                'module_type' => 'activity',
                'module_id'   => $activity->id,
                'file_name'   => $file->getClientOriginalName(),
                'file_path'   => $path,
                'uploaded_by' => Auth::id(),
            ]);
        }

        $activity->load(['partner', 'creator', 'attachments']);

        return $this->respondCreated(
            'Activity created successfully.',
            new ActivityResource($activity)
        );
    }

    /**
     * Display the specified activity.
     */
    public function show(Activity $activity): JsonResponse
    {
        $activity->load(['partner', 'creator', 'attachments.uploader']);

        return $this->respondOk(
            new ActivityResource($activity),
            'Activity retrieved successfully.'
        );
    }

    /**
     * Update the specified activity.
     */
    public function update(UpdateActivityRequest $request, Activity $activity): JsonResponse
    {
        $data = $request->validated();

        // Handle optional file attachments on update
        $uploadedFiles = $request->hasFile('attachments') ? $request->file('attachments') : [];
        unset($data['attachments']);

        $activity->update($data);

        foreach ($uploadedFiles as $file) {
            $path = $file->store('activities', 'public');

            Attachment::create([
                'module_type' => 'activity',
                'module_id'   => $activity->id,
                'file_name'   => $file->getClientOriginalName(),
                'file_path'   => $path,
                'uploaded_by' => Auth::id(),
            ]);
        }

        $activity->load(['partner', 'creator', 'attachments']);

        return $this->respondOk(
            new ActivityResource($activity),
            'Activity updated successfully.'
        );
    }

    /**
     * Upload attachments to an existing activity.
     */
    public function uploadAttachments(Request $request, Activity $activity): JsonResponse
    {
        $request->validate([
            'attachments'   => 'required|array',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,webp,pdf,docx,doc|max:20480',
        ]);

        $uploaded = [];
        $files = $request->file('attachments');

        foreach ($files as $file) {
            $path = $file->store('activities', 'public');

            $attachment = Attachment::create([
                'module_type' => 'activity',
                'module_id'   => $activity->id,
                'file_name'   => $file->getClientOriginalName(),
                'file_path'   => $path,
                'uploaded_by' => Auth::id(),
            ]);

            $uploaded[] = [
                'id'        => $attachment->id,
                'file_name' => $attachment->file_name,
                'file_url'  => Storage::disk('public')->url($path),
            ];
        }

        return $this->respondCreated(
            count($uploaded) . ' attachment(s) uploaded successfully.',
            ['attachments' => $uploaded]
        );
    }

    /**
     * Delete a specific attachment from an activity.
     */
    public function deleteAttachment(Activity $activity, Attachment $attachment): JsonResponse
    {
        if ($attachment->module_type !== 'activity' || $attachment->module_id !== $activity->id) {
            return $this->respondNotFound('Attachment not found for this activity.');
        }

        Storage::disk('public')->delete($attachment->file_path);
        $attachment->update(['is_deleted' => true]);

        return $this->respondSuccess('Attachment deleted successfully.');
    }

    /**
     * Soft delete the specified activity and its associated attachments.
     */
    public function destroy(Activity $activity): JsonResponse
    {
        // Soft delete associated attachment records
        $activity->attachments()->update(['is_deleted' => true]);

        // Soft delete the activity
        $activity->update(['is_deleted' => true]);

        return $this->respondSuccess('Activity deleted successfully.');
    }
}
