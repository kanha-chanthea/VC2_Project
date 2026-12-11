<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAgreementCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('agreementCategory');
        $categoryId = is_object($categoryId) ? $categoryId->id : $categoryId;

        return [
            'category_name' => [
                'required', 'string', 'max:255',
                Rule::unique('agreement_categories', 'category_name')->ignore($categoryId),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'color' => ['nullable', 'string', 'max:20'],
        ];
    }
}
