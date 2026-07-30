<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreBranchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name'         => 'required|string|max:150',
            'code'         => 'required|string|max:20|unique:branches,code,' . $this->route('id'),
            'city'         => 'nullable|string|max:100',
            'state'        => 'nullable|string|max:100',
            'country'      => 'nullable|string|max:100',
            'address'      => 'nullable|string',
            'phone'        => 'nullable|string|max:20',
            'email'        => 'nullable|email|max:150',
            'manager_name' => 'nullable|string|max:150',
            'is_active'    => 'nullable|boolean',
        ];
    }
}
