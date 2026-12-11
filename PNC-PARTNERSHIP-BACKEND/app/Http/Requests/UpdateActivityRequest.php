<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $allowedTypes = implode(',', \App\Models\Activity::ALLOWED_TYPES);

        return [
            'partner_id'      => 'sometimes|required|exists:partners,id',
            'activity_type'   => ['sometimes', 'required', 'array', 'min:1'],
            'activity_type.*' => ['sometimes', 'required', 'string', "in:{$allowedTypes}"],
            'start_time'      => 'sometimes|nullable|date',
            'end_time'        => 'nullable|date',
            'location'        => 'sometimes|required|string|max:255',
            'description'     => 'nullable|string|max:5000',
            'title'           => 'sometimes|required|string|max:255',
            'activity_date'   => 'nullable|date',
            'total_hour'      => 'nullable|numeric|min:0|max:999999.99',
            'attachments'     => 'nullable|array',
            'attachments.*'   => 'file|mimes:jpg,jpeg,png,webp,pdf,docx,doc|max:20480',
        ];
    }

    public function messages(): array
    {
        $allowedList = implode(', ', \App\Models\Activity::ALLOWED_TYPES);

        return [
            'partner_id.exists'       => 'The selected partner does not exist.',
            'partner_id.required'     => 'The partner is required.',
            'activity_type.required'  => 'The activity type is required.',
            'activity_type.array'     => 'The activity type must be an array.',
            'activity_type.min'       => 'At least one activity type must be selected.',
            'activity_type.*.in'      => "Each activity type must be one of: {$allowedList}.",
            'start_time.date'         => 'The start time must be a valid date.',
            'end_time.date'           => 'The end time must be a valid date.',
            'location.required'       => 'The location is required.',
            'attachments.*.file'      => 'Each attachment must be a valid file.',
            'attachments.*.mimes'     => 'Each attachment must be a file of type: jpg, jpeg, png, webp, pdf, docx, doc.',
            'attachments.*.max'       => 'Each attachment must not be larger than 20MB.',
        ];
    }
}
