<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RenewAgreementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'new_start_date' => 'required|date',
            'new_end_date' => 'required|date|after:new_start_date',
            'notes' => 'nullable|string',
        ];
    }
}
