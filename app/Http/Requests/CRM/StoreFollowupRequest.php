<?php

namespace App\Http\Requests\CRM;

use Illuminate\Foundation\Http\FormRequest;

class StoreFollowupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && in_array($this->user()->role, ['admin', 'sales', 'receptionist']);
    }

    public function rules(): array
    {
        return [
            'lead_id'            => 'required|exists:leads,id',
            'type'               => 'required|in:call,email,sms,walk_in,whatsapp,other',
            'notes'              => 'nullable|string',
            'outcome'            => 'nullable|in:interested,not_interested,callback,converted,no_response',
            'next_followup_date' => 'nullable|date',
            'followed_up_at'     => 'nullable|date',
        ];
    }
}
