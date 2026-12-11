<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class UploadPartnerDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file'      => ['nullable', 'file', 'mimes:pdf,docx,xlsx,jpg,jpeg,png,webp', 'max:10240'],
            'documents' => 'nullable',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $hasFile = $this->hasFile('file');
            $hasDocuments = $this->hasFile('documents');

            if (! $hasFile && ! $hasDocuments) {
                $validator->errors()->add('file', 'Either a single file or an array of documents is required.');
                return;
            }

            if ($hasDocuments) {
                $documents = $this->file('documents');
                $files = is_array($documents) ? $documents : [$documents];

                $allowedMimes = ['pdf', 'docx', 'xlsx', 'jpg', 'jpeg', 'png', 'webp'];
                $maxSize = 10240 * 1024; // 10MB in bytes

                foreach ($files as $key => $file) {
                    if (! $file instanceof UploadedFile) {
                        $validator->errors()->add("documents.{$key}", 'Each document must be a valid file.');
                        continue;
                    }

                    if (! $file->isValid()) {
                        $validator->errors()->add("documents.{$key}", 'The file upload failed.');
                        continue;
                    }

                    $extension = strtolower($file->getClientOriginalExtension());
                    if (! in_array($extension, $allowedMimes)) {
                        $validator->errors()->add("documents.{$key}", 'Supported formats: pdf, docx, xlsx, jpg, jpeg, png, webp.');
                    }

                    if ($file->getSize() > $maxSize) {
                        $validator->errors()->add("documents.{$key}", 'Each document must not be larger than 10MB.');
                    }
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'file.file'  => 'The file must be a valid file.',
            'file.mimes' => 'Supported formats: pdf, docx, xlsx, jpg, jpeg, png, webp.',
            'file.max'   => 'The file must not be larger than 10MB.',
        ];
    }
}
