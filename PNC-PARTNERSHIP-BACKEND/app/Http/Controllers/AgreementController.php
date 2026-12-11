<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApprovalRequest;
use App\Http\Requests\RenewAgreementRequest;
use App\Http\Requests\StoreAgreementRequest;
use App\Http\Requests\TerminateAgreementRequest;
use App\Http\Requests\UpdateAgreementRequest;
use App\Http\Resources\AgreementResource;
use App\Models\ActivityLog;
use App\Models\Agreement;
use App\Models\AgreementApproval;
use App\Models\AgreementRenewal;
use App\Models\Attachment;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AgreementController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Agreement::with([
            'partner', 'category', 'responsibleUser', 'createdBy',
            'renewals', 'approvals', 'attachments',
        ]);

        // Use the AdvancedSearch scope for all filter parameters
        $query->advancedSearch($request->only([
            'search',
            'status',
            'agreement_type',
            'category_id',
            'responsible_user_id',
            'partner_id',
            'start_date',
            'end_date',
        ]));

        // Handle expiring_soon (separate from AdvancedSearch for clarity)
        if ($expiringSoon = $request->get('expiring_soon')) {
            $query->expiringSoon((int) $expiringSoon);
        }

        $perPage = $request->integer('per_page', 15);
        $agreements = $query->latest()->paginate($perPage);

        return $this->respondWithPagination($agreements, 'Agreements retrieved successfully.', AgreementResource::class);
    }

    public function store(StoreAgreementRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['agreement_code'] = $this->generateAgreementCode();
        $data['created_by'] = auth()->id();

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('agreements', 'public');
            $data['file_path'] = $filePath;
        }

        $agreement = Agreement::create($data);

        if ($request->hasFile('file') && $filePath) {
            Attachment::create([
                'module_type' => 'agreement',
                'module_id' => $agreement->id,
                'file_name' => $request->file('file')->getClientOriginalName(),
                'file_path' => $filePath,
                'uploaded_by' => auth()->id(),
            ]);
        }

        $this->logActivity($agreement->id, 'created', 'Agreement created: ' . $agreement->title);

        return $this->respondCreated(
            'Agreement created successfully.',
            new AgreementResource($agreement->load(['partner', 'category', 'responsibleUser', 'createdBy', 'attachments']))
        );
    }

    public function show(Agreement $agreement): JsonResponse
    {
        $agreement->load([
            'partner', 'category', 'responsibleUser', 'createdBy',
            'terminatedBy', 'parentAgreement', 'renewals.renewedBy',
            'approvals.reviewer', 'approvals.approver',
            'attachments.uploader',
        ]);

        return $this->respondOk(new AgreementResource($agreement), 'Agreement retrieved successfully.');
    }

    public function update(UpdateAgreementRequest $request, Agreement $agreement): JsonResponse
    {
        $data = $request->validated();

        $partnerFields = array_intersect_key($data, array_flip([
            'partner_name', 'industry', 'website', 'email', 'phone', 'address',
            'partnership_type', 'organization_type',
        ]));
        $agreementData = array_diff_key($data, $partnerFields);

        if ($request->hasFile('file')) {
            if ($agreement->file_path) {
                Storage::disk('public')->delete($agreement->file_path);
            }

            $path = $request->file('file')->store('agreements', 'public');
            $agreementData['file_path'] = $path;

            Attachment::create([
                'module_type' => 'agreement',
                'module_id' => $agreement->id,
                'file_name' => $request->file('file')->getClientOriginalName(),
                'file_path' => $path,
                'uploaded_by' => auth()->id(),
            ]);
        }

        $agreement->update($agreementData);

        if (!empty($partnerFields)) {
            $agreement->partner->update($partnerFields);
        }

        $this->logActivity($agreement->id, 'updated', 'Agreement updated: ' . $agreement->title);

        return $this->respondOk(
            new AgreementResource($agreement->load(['partner', 'category', 'responsibleUser', 'createdBy', 'attachments'])),
            'Agreement updated successfully.'
        );
    }

    public function destroy(Agreement $agreement): JsonResponse
    {
        $agreement = Agreement::withoutGlobalScope('not_deleted')->find($agreement->id);

        if (! $agreement || $agreement->is_deleted) {
            return $this->respondNotFound('Agreement not found.');
        }

        if ($agreement->file_path) {
            Storage::disk('public')->delete($agreement->file_path);
        }

        Attachment::withoutGlobalScope('not_deleted')
            ->where('module_type', 'agreement')
            ->where('module_id', $agreement->id)
            ->update(['is_deleted' => true]);

        $agreement->renewals()->update(['is_deleted' => true]);
        $agreement->approvals()->update(['is_deleted' => true]);
        $agreement->update(['is_deleted' => true]);

        $this->logActivity($agreement->id, 'deleted', 'Agreement deleted: ' . $agreement->title);

        return $this->respondSuccess('Agreement deleted successfully.');
    }

    public function uploadDocument(Request $request, Agreement $agreement): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,docx,doc,jpg,jpeg,png|max:20480',
        ]);

        if ($agreement->file_path) {
            Storage::disk('public')->delete($agreement->file_path);
        }

        $path = $request->file('file')->store('agreements', 'public');
        $agreement->update(['file_path' => $path]);

        Attachment::create([
            'module_type' => 'agreement',
            'module_id' => $agreement->id,
            'file_name' => $request->file('file')->getClientOriginalName(),
            'file_path' => $path,
            'uploaded_by' => auth()->id(),
        ]);

        $this->logActivity($agreement->id, 'document_uploaded', 'Document uploaded for agreement: ' . $agreement->title);

        return $this->respondOk(
            ['file_url' => url('storage/' . $path)],
            'Document uploaded successfully.'
        );
    }

    public function downloadDocument(Agreement $agreement): \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\JsonResponse
    {
        if (!$agreement->file_path || !Storage::disk('public')->exists($agreement->file_path)) {
            return $this->respondNotFound('No document found.');
        }

        $this->logActivity($agreement->id, 'document_downloaded', 'Document downloaded for agreement: ' . $agreement->title);

        return response()->download(Storage::disk('public')->path($agreement->file_path));
    }

    public function renew(RenewAgreementRequest $request, Agreement $agreement): JsonResponse
    {
        if (!in_array($agreement->status, [Agreement::STATUS_ACTIVE, Agreement::STATUS_EXPIRED])) {
            return $this->respondBadRequest('Only active or expired agreements can be renewed.');
        }

        $data = $request->validated();

        AgreementRenewal::create([
            'agreement_id' => $agreement->id,
            'previous_start_date' => $agreement->start_date,
            'previous_end_date' => $agreement->end_date,
            'new_start_date' => $data['new_start_date'],
            'new_end_date' => $data['new_end_date'],
            'notes' => $data['notes'] ?? null,
            'renewed_by' => auth()->id(),
        ]);

        $agreement->update([
            'start_date' => $data['new_start_date'],
            'end_date' => $data['new_end_date'],
            'status' => Agreement::STATUS_RENEWED,
        ]);

        $this->logActivity($agreement->id, 'renewed', 'Agreement renewed: ' . $agreement->title);

        return $this->respondOk(new AgreementResource($agreement->load(['renewals', 'partner', 'category', 'responsibleUser', 'createdBy'])), 'Agreement renewed successfully.');
    }

    public function terminate(TerminateAgreementRequest $request, Agreement $agreement): JsonResponse
    {
        if ($agreement->status === Agreement::STATUS_TERMINATED) {
            return $this->respondBadRequest('Agreement is already terminated.');
        }

        $agreement->update([
            'status' => Agreement::STATUS_TERMINATED,
            'termination_date' => $request->input('termination_date'),
            'termination_reason' => $request->input('termination_reason'),
            'terminated_by' => auth()->id(),
        ]);

        $this->logActivity($agreement->id, 'terminated', 'Agreement terminated: ' . $agreement->title);

        return $this->respondOk(new AgreementResource($agreement->load(['partner', 'category', 'responsibleUser', 'createdBy'])), 'Agreement terminated successfully.');
    }

    public function updateStatus(Request $request, Agreement $agreement): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:' . implode(',', Agreement::$statuses),
        ]);

        // Block manual changes to auto-managed statuses
        $autoStatuses = [Agreement::STATUS_EXPIRING, Agreement::STATUS_EXPIRED, Agreement::STATUS_RENEWED];
        if (in_array($validated['status'], $autoStatuses)) {
            return $this->respondBadRequest('The status ' . $validated['status'] . ' is auto-managed based on the end_date and cannot be set manually.');
        }

        $agreement->update(['status' => $validated['status']]);

        $agreement->load(['partner', 'category', 'responsibleUser', 'createdBy']);

        $this->logActivity($agreement->id, 'status_changed', 'Agreement status changed to ' . $validated['status'] . ': ' . $agreement->title);

        return $this->respondOk(new AgreementResource($agreement), 'Status updated successfully.');
    }

    public function submitForApproval(Request $request, Agreement $agreement): JsonResponse
    {
        if ($agreement->status !== Agreement::STATUS_DRAFT) {
            return $this->respondBadRequest('Only draft agreements can be submitted for approval.');
        }

        $request->validate([
            'reviewer_id' => 'required|exists:users,id',
        ]);

        $agreement->update(['status' => Agreement::STATUS_ACTIVE]);

        AgreementApproval::create([
            'agreement_id' => $agreement->id,
            'reviewer_id' => $request->input('reviewer_id'),
            'status' => 'pending_review',
        ]);

        Notification::create([
            'user_id' => $request->reviewer_id,
            'title' => 'Agreement Pending Review',
            'message' => "Agreement '{$agreement->title}' has been submitted for review.",
        ]);

        $this->logActivity($agreement->id, 'submitted_for_approval', 'Agreement submitted for approval: ' . $agreement->title);

        return $this->respondOk(new AgreementResource($agreement->load(['approvals', 'partner', 'category', 'responsibleUser', 'createdBy'])), 'Agreement submitted for approval.');
    }

    public function processApproval(ApprovalRequest $request, Agreement $agreement): JsonResponse
    {
        $approval = $agreement->approvals()->whereIn('status', ['pending_review', 'pending_approval'])->latest()->first();

        if (!$approval) {
            return $this->respondNotFound('No pending approval found for this agreement.');
        }

        $action = $request->input('action');
        $notes = $request->input('notes');

        if ($action === 'review') {
            $approval->update([
                'status' => 'pending_approval',
                'review_notes' => $notes,
                'reviewed_at' => now(),
            ]);

            if ($approval->approver_id) {
                Notification::create([
                    'user_id' => $approval->approver_id,
                    'title' => 'Agreement Pending Approval',
                    'message' => "Agreement '{$agreement->title}' has been reviewed and is pending your approval.",
                ]);
            }
        } elseif ($action === 'approve') {
            $approval->update([
                'status' => 'approved',
                'approval_notes' => $notes,
                'approved_at' => now(),
                'approver_id' => auth()->id(),
            ]);

            $agreement->update(['status' => Agreement::STATUS_ACTIVE]);

            Notification::create([
                'user_id' => $agreement->created_by ?? $agreement->responsible_user_id,
                'title' => 'Agreement Approved',
                'message' => "Agreement '{$agreement->title}' has been approved.",
            ]);
        } elseif ($action === 'reject') {
            $approval->update([
                'status' => 'rejected',
                'approval_notes' => $notes,
                'approved_at' => now(),
                'approver_id' => auth()->id(),
            ]);

            $agreement->update(['status' => Agreement::STATUS_DRAFT]);

            Notification::create([
                'user_id' => $agreement->created_by ?? $agreement->responsible_user_id,
                'title' => 'Agreement Rejected',
                'message' => "Agreement '{$agreement->title}' has been rejected. Reason: " . ($notes ?? 'No reason provided.'),
            ]);
        }

        $this->logActivity($agreement->id, "approval_{$action}", "Agreement {$action}ed: {$agreement->title}");

        return $this->respondOk(new AgreementResource($agreement->load(['approvals', 'partner', 'category', 'responsibleUser', 'createdBy'])), "Agreement {$action}ed successfully.");
    }

    public function history(Agreement $agreement): JsonResponse
    {
        $logs = ActivityLog::where('module', 'agreement')
            ->where('module_id', $agreement->id)
            ->with('user')
            ->latest()
            ->get();

        return $this->respondOk([
            'agreement' => new AgreementResource($agreement),
            'history' => $logs->map(function ($log) {
                return [
                    'id' => $log->id,
                    'user' => $log->user?->name,
                    'action' => $log->action,
                    'description' => $log->description,
                    'created_at' => $log->created_at,
                ];
            }),
        ], 'Agreement history retrieved successfully.');
    }

    public function reports(Request $request): JsonResponse
    {
        $type = $request->get('type', 'active');

        $query = Agreement::with('partner');

        $data = match ($type) {
            'active' => $query->active()->get(),
            'expired' => $query->expired()->get(),
            'expiring_soon' => $query->expiringSoon($request->get('days', 30))->get(),
            'by_company' => $query->get()->groupBy(fn ($a) => $a->partner?->partner_name ?? 'Unknown'),
            'by_type' => $query->get()->groupBy('agreement_type'),
            default => $query->get(),
        };

        return $this->respondOk([
            'report_type' => $type,
            'data' => $data,
            'total' => is_countable($data) ? count($data) : 0,
        ], 'Report retrieved successfully.');
    }

    private function generateAgreementCode(): string
    {
        $prefix = 'AGR-' . date('Y');
        $last = Agreement::withoutGlobalScope('not_deleted')
            ->where('agreement_code', 'like', $prefix . '-%')
            ->orderBy('id', 'desc')
            ->first();

        if ($last) {
            $num = (int) substr($last->agreement_code, -4) + 1;
        } else {
            $num = 1;
        }

        return $prefix . '-' . str_pad((string) $num, 4, '0', STR_PAD_LEFT);
    }

    private function logActivity(int $moduleId, string $action, string $description): void
    {
        if (!$userId = auth()->id()) {
            return;
        }

        ActivityLog::create([
            'user_id' => $userId,
            'module' => 'agreement',
            'module_id' => $moduleId,
            'action' => $action,
            'description' => $description,
        ]);
    }
}
