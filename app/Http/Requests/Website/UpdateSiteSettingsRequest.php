<?php

namespace App\Http\Requests\Website;

use Illuminate\Foundation\Http\FormRequest;

/**
 * UpdateSiteSettingsRequest — Validates bulk site settings update.
 * SOLID — SRP: Only validates settings form, nothing else.
 * OCP: New settings = new keys in the 'settings' array. No rule changes needed.
 */
class UpdateSiteSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            // OCP: wildcard rule — any key is valid, value must be string or null.
            'settings'       => 'required|array',
            'settings.*'     => 'nullable|string|max:500',
        ];
    }
}
