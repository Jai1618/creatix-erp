<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class ClockAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'action' => ['nullable', 'string', 'in:clock_in,clock_out,toggle'],
            'token'  => ['nullable', 'string', 'max:100'],
        ];
    }
}
