<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name'            => 'required|string|max:150',
            'code'            => 'required|string|max:50|unique:courses,code',
            'branch_id'       => 'nullable|exists:branches,id',
            'duration_weeks'  => 'nullable|integer|min:1',
            'total_fee'       => 'nullable|numeric|min:0',
            'description'     => 'nullable|string',
            'is_active'       => 'nullable|boolean',
        ];
    }
}
