<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgreementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'agreement_code' => $this->agreement_code,
            'title' => $this->title,
            'agreement_type' => $this->agreement_type,
            'partner' => new PartnerResource($this->whenLoaded('partner')),
            'category' => new AgreementCategoryResource($this->whenLoaded('category')),
            'start_date' => $this->start_date?->format('Y-m-d'),
            'end_date' => $this->end_date?->format('Y-m-d'),
            'duration' => $this->duration,
            'description' => $this->description,
            'status' => $this->status,
            'reporting_requirement' => $this->reporting_requirement,
            'responsible_user' => new UserResource($this->whenLoaded('responsibleUser')),
            'created_by' => new UserResource($this->whenLoaded('createdBy')),
            'file_path' => $this->file_path,
            'file_url' => $this->file_path ? url('storage/' . $this->file_path) : null,
            'termination_date' => $this->termination_date?->format('Y-m-d'),
            'termination_reason' => $this->termination_reason,
            'terminated_by' => new UserResource($this->whenLoaded('terminatedBy')),
            'parent_agreement_id' => $this->parent_agreement_id,
            'renewals' => AgreementRenewalResource::collection($this->whenLoaded('renewals')),
            'approvals' => AgreementApprovalResource::collection($this->whenLoaded('approvals')),
            'attachments' => AttachmentResource::collection($this->whenLoaded('attachments')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
