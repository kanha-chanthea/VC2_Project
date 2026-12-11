<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadPartnerLogoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'logo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'logo.required' => 'The logo file is required.',
            'logo.image'    => 'The file must be an image.',
            'logo.mimes'    => 'The logo must be a file of type: jpg, jpeg, png, webp.',
            'logo.max'      => 'The logo must not be larger than 2MB.',
        ];
    }
}
