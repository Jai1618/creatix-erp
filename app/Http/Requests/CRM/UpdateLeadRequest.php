<?php

namespace App\Http\Requests\CRM;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && in_array($this->user()->role, ['admin', 'sales', 'receptionist']);
    }

    public function rules(): array
    {
        return [
            'name'               => 'sometimes|required|string|max:150',
            'phone'              => 'sometimes|required|string|max:20',
            'email'              => 'nullable|email|max:150',
            'city'               => 'nullable|string|max:100',
            'source'             => 'nullable|string|max:100',
            'branch_id'          => 'sometimes|required|exists:branches,id',
            'course_id'          => 'nullable|exists:courses,id',
            'assigned_to'        => 'nullable|exists:users,id',
            'status'             => 'nullable|in:new,contacted,interested,not_interested,converted,lost',
            'next_followup_date' => 'nullable|date',
            'notes'              => 'nullable|string',
        ];
    }
}
