<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePartnerContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'partner_id' => 'required|exists:partners,id',
            'full_name'  => 'required|string|max:255',
            'position'   => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'phone'      => 'required|array',
            'phone.*'    => 'required|string|max:20',
            'is_primary' => 'sometimes|boolean',
            'status'     => 'sometimes|string|in:active,deactive',
        ];
    }
}
