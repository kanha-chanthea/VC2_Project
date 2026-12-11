<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadAvatarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'avatar.required' => 'Avatar file is required.',
            'avatar.image' => 'File must be an image.',
            'avatar.mimes' => 'Image format must be jpg, jpeg, png, or webp.',
            'avatar.max' => 'Image size must not exceed 2MB.',
        ];
    }
}
