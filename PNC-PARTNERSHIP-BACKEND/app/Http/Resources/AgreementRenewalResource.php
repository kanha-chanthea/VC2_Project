<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgreementRenewalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'agreement_id' => $this->agreement_id,
            'previous_start_date' => $this->previous_start_date?->format('Y-m-d'),
            'previous_end_date' => $this->previous_end_date?->format('Y-m-d'),
            'new_start_date' => $this->new_start_date?->format('Y-m-d'),
            'new_end_date' => $this->new_end_date?->format('Y-m-d'),
            'notes' => $this->notes,
            'renewed_by' => new UserResource($this->whenLoaded('renewedBy')),
            'created_at' => $this->created_at,
        ];
    }
}
