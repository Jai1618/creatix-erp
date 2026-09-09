<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class StoreStaffMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title'        => ['required', 'string', 'max:255'],
            'course'       => ['nullable', 'string', 'max:100'],
            'module_id'    => ['nullable', 'integer'],
            'type'         => ['nullable', 'string', 'in:pdf,docx,pptx,zip,video,link,other'],
            'file'         => ['nullable', 'file', 'max:51200'], // 50MB
            'file_size_kb' => ['nullable', 'integer'],
            'external_url' => ['nullable', 'url'],
        ];
    }
}
