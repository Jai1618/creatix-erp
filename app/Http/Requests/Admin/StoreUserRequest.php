<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name'      => 'required|string|max:150',
            'email'     => 'required|email|max:150|unique:users,email',
            'phone'     => 'nullable|string|max:20',
            'password'  => 'required|string|min:6',
            'role'      => 'required|in:admin,teacher,student,staff,sales,receptionist',
            'branch_id' => 'nullable|exists:branches,id',
            'status'    => 'nullable|in:active,inactive',
        ];
    }
}
