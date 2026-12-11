<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePartnerRequest;
use App\Http\Requests\UpdatePartnerRequest;
use App\Http\Requests\UploadPartnerDocumentRequest;
use App\Http\Requests\UploadPartnerLogoRequest;
use App\Http\Resources\PartnerResource;
use App\Models\ActivityLog;
use App\Models\Attachment;
use App\Models\Notification;
use App\Models\Partner;    use Illuminate\Http\JsonResponse;
    use Illuminate\Http\Request;
    use Carbon\Carbon;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Validation\ValidationException;

class PartnerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->integer('per_page', 50);

        // Build query with AdvancedSearch scope (delegates to individual scopes)
        $partners = Partner::with('user')
            ->advancedSearch($request->only([
                'partner_name',
                'contact_person',
                'industry',
                'partnership_type',
                'start_date',
                'end_date',
                'search',
            ]))
            ->when($request->boolean('archived'), function ($query) {
                $query->archived();
            }, function ($query) {
                // Default: show non-archived (active) partners
                $query->active();
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status'));
            })
            ->when($request->filled('organization_type'), function ($query) use ($request) {
                $query->where('organization_type', $request->string('organization_type'));
            })
            ->latest()
            ->paginate($perPage);

        return $this->respondWithPagination($partners, 'Partners retrieved successfully.', PartnerResource::class);
    }

    public function store(StorePartnerRequest $request): JsonResponse
    {
        $data = $this->partnerData($request->validated());
        $data['user_id'] = Auth::id();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('partners/logos', 'public');
        }

        $partner = Partner::create($data);

        // Create notification for eligible users
        Notification::createForUsers(
            userIds: \App\Models\User::where('is_active', true)
                ->whereHas('roles', fn ($q) => $q->whereIn('name', ['Admin', 'Manager']))
                ->pluck('id')
                ->toArray(),
            type: Notification::TYPE_PARTNER_REGISTERED,
            title: 'New Partner Registered',
            message: "{$partner->partner_name} has registered as a new partner.",
            reference: $partner,
        );

        return $this->respondCreated('Partner created successfully.', new PartnerResource($partner->fresh()));
    }

    public function show(Partner $partner): JsonResponse
    {
        $partner->load(['user', 'contacts', 'agreements', 'activities', 'impacts', 'attachments']);

        return $this->respondOk(new PartnerResource($partner), 'Partner retrieved successfully.');
    }

    public function update(UpdatePartnerRequest $request, Partner $partner): JsonResponse
    {
        $data = $this->partnerData($request->validated());

        // Block status change if partner is currently expiring or expired
        if (array_key_exists('status', $data) && in_array($partner->status, ['expiring', 'expired']) && $data['status'] !== $partner->status) {
            $label = $partner->status === 'expiring' ? 'expiring' : 'expired';
            throw ValidationException::withMessages([
                'status' => ["Cannot change status of a partner that is currently {$label}. The partnership must be renewed first."],
            ]);
        }

        if ($request->hasFile('logo')) {
            if ($partner->logo) {
                Storage::disk('public')->delete($partner->logo);
            }
            $data['logo'] = $request->file('logo')->store('partners/logos', 'public');
        }

        // If end_at was updated and is now beyond 3 months (or cleared),
        // auto-reset status from 'expiring'/'expired' back to 'active'
        if (array_key_exists('end_at', $data) && in_array($partner->status, ['expiring', 'expired'])) {
            $newEndAt = $data['end_at'] ?? null;
            if ($newEndAt === null || Carbon::parse($newEndAt)->greaterThan(Carbon::now()->addMonths(3))) {
                $data['status'] = 'active';
            }
        }

        $partner->update($data);

        return $this->respondOk(new PartnerResource($partner->fresh()), 'Partner updated successfully.');
    }

    public function logo(Partner $partner)
    {
        if (! $partner->logo || ! Storage::disk('public')->exists($partner->logo)) {
            return $this->respondNotFound('Partner logo not found.');
        }

        $path = Storage::disk('public')->path($partner->logo);
        $mimeType = Storage::disk('public')->mimeType($partner->logo) ?: 'application/octet-stream';

        return response()->file($path, ['Content-Type' => $mimeType]);
    }

    private function partnerData(array $validated): array
    {
        unset($validated['logo']);

        if (array_key_exists('start_date', $validated)) {
            $validated['start_at'] = $validated['start_date'];
            unset($validated['start_date']);
        }

        if (array_key_exists('end_date', $validated)) {
            $validated['end_at'] = $validated['end_date'];
            unset($validated['end_date']);
        }

        return $validated;
    }

    public function destroy(Partner $partner): JsonResponse
    {
        $partner = Partner::withoutGlobalScope('not_deleted')->find($partner->id);

        if (! $partner || $partner->is_deleted) {
            return $this->respondNotFound('Partner not found.');
        }

        $partner->update(['is_deleted' => true]);

        return $this->respondSuccess('Partner deleted successfully.');
    }

    public function updateStatus(Request $request, Partner $partner): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:active,inactive',
        ]);

        $newStatus = $validated['status'];

        // Block status change if currently expiring
        if ($partner->status === 'expiring') {
            throw ValidationException::withMessages([
                'status' => ['Cannot change status of a partner that is currently expiring. The partnership must be renewed first.'],
            ]);
        }

        // Block if end_at has passed
        if ($partner->end_at && $partner->end_at->isPast() && $newStatus === 'active') {
            throw ValidationException::withMessages([
                'status' => ['Cannot set status to active. The partnership end date has already passed.'],
            ]);
        }

        $partner->update(['status' => $newStatus]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'module' => 'partner',
            'module_id' => $partner->id,
            'action' => 'status_changed',
            'description' => "Partner status changed to '{$newStatus}': {$partner->partner_name}",
        ]);

        return $this->respondOk(new PartnerResource($partner->fresh()), 'Status updated successfully.');
    }

    public function archive(Partner $partner): JsonResponse
    {
        if ($partner->isArchived()) {
            return $this->respondConflict('Partner is already archived.');
        }

        $partner->archive();

        return $this->respondOk(new PartnerResource($partner->fresh()), 'Partner archived successfully.');
    }

    public function restore(Partner $partner): JsonResponse
    {
        if (! $partner->isArchived()) {
            return $this->respondConflict('Partner is not archived.');
        }

        $partner->restore();

        return $this->respondOk(new PartnerResource($partner->fresh()), 'Partner restored successfully.');
    }

    public function uploadLogo(UploadPartnerLogoRequest $request, Partner $partner): JsonResponse
    {
        if ($partner->logo) {
            Storage::disk('public')->delete($partner->logo);
        }

        $path = $request->file('logo')->store('partners/logos', 'public');

        $partner->logo = $path;
        $partner->save();

        return $this->respondOk(['logo_url' => $partner->logo_url], 'Logo uploaded successfully.');
    }

    public function uploadDocuments(UploadPartnerDocumentRequest $request, Partner $partner): JsonResponse
    {
        $uploaded = [];
        $files = [];

        // Handle single file upload via 'file' field
        if ($request->hasFile('file')) {
            $files[] = $request->file('file');
        }

        // Handle documents: single file OR array of files
        if ($request->hasFile('documents')) {
            $documents = $request->file('documents');
            if (is_array($documents)) {
                foreach ($documents as $file) {
                    $files[] = $file;
                }
            } else {
                $files[] = $documents;
            }
        }

        foreach ($files as $file) {
            $path = $file->store('partners/documents', 'public');

            $attachment = Attachment::create([
                'module_type'  => 'partner',
                'module_id'    => $partner->id,
                'file_name'    => $file->getClientOriginalName(),
                'file_path'    => $path,
                'uploaded_by'  => Auth::id(),
            ]);

            $uploaded[] = [
                'id'        => $attachment->id,
                'file_name' => $attachment->file_name,
                'file_url'  => Storage::disk('public')->url($path),
            ];
        }

        return $this->respondCreated(
            count($uploaded) . ' document(s) uploaded successfully.',
            ['documents' => $uploaded]
        );
    }

    public function getDocuments(Partner $partner): JsonResponse
    {
        $documents = $partner->attachments()->with('uploader')->latest()->get();

        return $this->respondOk(
            $documents->map(fn ($doc) => [
                'id'          => $doc->id,
                'file_name'   => $doc->file_name,
                'file_url'    => Storage::disk('public')->url($doc->file_path),
                'uploaded_by' => $doc->uploader?->name,
                'created_at'  => $doc->created_at?->toISOString(),
            ]),
            'Documents retrieved successfully.'
        );
    }

    public function deleteDocument(Partner $partner, Attachment $attachment): JsonResponse
    {
        $attachment = Attachment::withoutGlobalScope('not_deleted')->find($attachment->id);

        if (! $attachment || $attachment->is_deleted) {
            return $this->respondNotFound('Document not found.');
        }

        if ($attachment->module_type !== 'partner' || $attachment->module_id !== $partner->id) {
            return $this->respondNotFound('Document not found for this partner.');
        }

        Storage::disk('public')->delete($attachment->file_path);
        $attachment->update(['is_deleted' => true]);

        return $this->respondSuccess('Document deleted successfully.');
    }
}
