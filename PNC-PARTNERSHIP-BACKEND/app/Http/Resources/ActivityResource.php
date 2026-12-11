<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'partner_id'    => $this->partner_id,
            'activity_type' => $this->activity_type,
            'start_time'    => $this->start_time,
            'end_time'      => $this->end_time,
            'activity_type' => is_array($this->activity_type) ? $this->activity_type : [],
            'title'         => $this->title,
            'activity_date' => $this->activity_date,
            'location'      => $this->location,
            'description'   => $this->description,
            'created_by'    => $this->created_by,
            'created_at'    => $this->created_at?->toISOString(),
            'updated_at'    => $this->updated_at?->toISOString(),
            'partner'       => $this->whenLoaded('partner', fn() => [
                'id'   => $this->partner->id,
                'name' => $this->partner->partner_name,
            ]),
            'creator'       => $this->whenLoaded('creator', fn() => [
                'id'   => $this->creator->id,
                'name' => $this->creator->name,
            ]),
            'attachments'   => $this->whenLoaded('attachments', fn() =>
                $this->attachments->map(fn($att) => [
                    'id'         => $att->id,
                    'file_name'  => $att->file_name,
                    'file_path'  => $att->file_path,
                    'file_url'   => url('storage/' . $att->file_path),
                    'uploaded_by' => $att->uploader?->name,
                    'created_at'  => $att->created_at?->toISOString(),
                ])
            ),
        ];
    }
}
