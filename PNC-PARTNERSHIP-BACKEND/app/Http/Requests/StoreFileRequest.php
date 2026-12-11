<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,docx,doc,xlsx,jpg,jpeg,png,webp|max:20480',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The file name is required.',
            'file.required' => 'The file is required.',
            'file.file'     => 'The uploaded item must be a file.',
            'file.mimes'    => 'Supported formats: pdf, docx, doc, xlsx, jpg, jpeg, png, webp.',
            'file.max'      => 'The file must not be larger than 20MB.',
        ];
    }
}
