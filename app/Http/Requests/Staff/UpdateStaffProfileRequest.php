<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStaffProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name'                     => ['nullable', 'string', 'max:150'],
            'phone'                    => ['nullable', 'string', 'max:20'],
            'phone_alt'                => ['nullable', 'string', 'max:20'],
            'address'                  => ['nullable', 'string', 'max:500'],
            'city'                     => ['nullable', 'string', 'max:100'],
            'state'                    => ['nullable', 'string', 'max:100'],
            'pincode'                  => ['nullable', 'string', 'max:10'],
            'emergency_contact_name'   => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone'  => ['nullable', 'string', 'max:20'],
            'emergency_contact_relation'=> ['nullable', 'string', 'max:50'],
        ];
    }
}
