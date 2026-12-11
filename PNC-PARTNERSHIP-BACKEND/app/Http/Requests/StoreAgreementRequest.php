<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAgreementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'partner_id' => 'required|exists:partners,id',
            'category_id' => 'required|exists:agreement_categories,id',
            'title' => 'required|string|max:255',
            'agreement_type' => 'required|string|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|string|in:Draft,Active,Inactive,Expired,Expiring,Renewed,Terminated',
            'description' => 'nullable|string',
            'responsible_user_id' => 'required|exists:users,id',
            'reporting_requirement' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,docx,doc,xls,xlsx,txt,jpg,jpeg,png|max:20480',
        ];
    }
}
