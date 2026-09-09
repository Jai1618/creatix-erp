<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeaveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'type'      => ['required', 'string', 'in:Casual Leave,Medical Leave,Earned Leave,Duty Leave (OD),casual,medical,earned,duty'],
            'from_date' => ['required', 'date'],
            'to_date'   => ['required', 'date', 'after_or_equal:from_date'],
            'reason'    => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }
}
