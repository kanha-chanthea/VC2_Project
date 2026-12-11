<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgreementApprovalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'agreement_id' => $this->agreement_id,
            'reviewer' => new UserResource($this->whenLoaded('reviewer')),
            'approver' => new UserResource($this->whenLoaded('approver')),
            'status' => $this->status,
            'review_notes' => $this->review_notes,
            'approval_notes' => $this->approval_notes,
            'reviewed_at' => $this->reviewed_at,
            'approved_at' => $this->approved_at,
            'created_at' => $this->created_at,
        ];
    }
}
