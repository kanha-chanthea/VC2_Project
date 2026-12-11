<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePartnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'partner_name'      => 'sometimes|required|string|max:255',
            'industry'          => 'nullable|string|max:255',
            'partnership_type'  => 'nullable|string|max:255',
            'organization_type' => 'nullable|string|max:255',
            'description'       => 'nullable|string|max:5000',
            'contact_person'    => 'nullable|string|max:255',
            'website'           => 'nullable|url|max:255',
            'email'             => 'nullable|email|max:255',
            'phone'             => 'nullable|string|max:50',
            'address'           => 'nullable|string|max:1000',
            'status'            => 'nullable|string|in:active,inactive',
            'start_date'        => 'nullable|date',
            'end_date'          => 'nullable|date|after_or_equal:start_date',
            'logo'              => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'partner_name.required' => 'The partner name is required.',
            'website.url'           => 'The website must be a valid URL.',
            'email.email'           => 'The email must be a valid email address.',
            'status.in'             => 'The status must be one of: active or inactive.',
            'logo.image'            => 'The logo must be an image.',
            'logo.mimes'            => 'The logo must be a file of type: jpeg, jpg, png, webp.',
            'logo.max'              => 'The logo must not be larger than 2MB.',
        ];
    }
}
