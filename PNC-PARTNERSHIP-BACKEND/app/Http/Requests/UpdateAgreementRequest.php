<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAgreementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'partner_id' => 'sometimes|exists:partners,id',
            'category_id' => 'sometimes|exists:agreement_categories,id',
            'title' => 'sometimes|string|max:255',
            'agreement_type' => 'nullable|string|max:100',
            'start_date' => 'sometimes|date',
            'end_date' => 'nullable|date',
            'description' => 'nullable|string',
            'responsible_user_id' => 'sometimes|exists:users,id',
            'reporting_requirement' => 'nullable|string',
            'status' => 'sometimes|string|in:Draft,Active,Inactive,Expired,Expiring,Renewed,Terminated',
            'file' => 'nullable|file|mimes:pdf,docx,doc,xls,xlsx,txt,jpg,jpeg,png|max:20480',

            // Partner fields (updated inline with the agreement)
            'partner_name' => 'sometimes|string|max:255',
            'industry' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'partnership_type' => 'nullable|string|max:100',
            'organization_type' => 'nullable|string|max:100',
        ];

        if ($this->has('start_date')) {
            $rules['end_date'] = 'nullable|date|after_or_equal:start_date';
        }

        return $rules;
    }
}
