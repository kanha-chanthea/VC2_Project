<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PartnerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'user_id'           => $this->user_id,
            'partner_name'      => $this->partner_name,
            'industry'          => $this->industry,
            'partnership_type'  => $this->partnership_type,
            'organization_type' => $this->organization_type,
            'description'       => $this->description,
            'contact_person'    => $this->contact_person,
            'website'           => $this->website,
            'email'             => $this->email,
            'phone'             => $this->phone,
            'address'           => $this->address,
            'logo'              => $this->logo_url,
            'logo_path'         => $this->logo,
            'logo_url'          => $this->logo_url,
            'status'            => $this->status,
            'effective_status'  => $this->computeEffectiveStatus(),
            'is_archived'       => $this->isArchived(),
            'archived_at'       => $this->archived_at?->toISOString(),
            'created_at'        => $this->created_at?->toISOString(),
            'updated_at'        => $this->updated_at?->toISOString(),
            'start_date'        => $this->start_at?->toISOString(),
            'end_date'          => $this->end_at?->toISOString(),
            'owner'             => $this->whenLoaded('user', fn() => $this->user?->name),
            'partner_contact'   => $this->whenLoaded('contacts', fn() =>
                $this->contacts->where('is_primary', true)->first() ?? $this->contacts->first()
            ),
        ];
    }

    private function computeEffectiveStatus(): string
    {
        if ($this->end_at === null) {
            return $this->status;
        }

        $threeMonths = now()->addMonths(3)->endOfDay();

        if ($this->end_at->isPast()) {
            return 'expired';
        }

        if ($this->end_at->lessThanOrEqualTo($threeMonths)) {
            return 'expiring';
        }

        return $this->status;
    }
}
