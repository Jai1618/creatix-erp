<?php

namespace App\Http\Requests\Website;

use Illuminate\Foundation\Http\FormRequest;
use App\Services\Website\FaqService;

/** StoreFaqRequest — Validates FAQ creation with category enum. */
class StoreFaqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $categories = implode(',', FaqService::CATEGORIES);

        return [
            'question'   => 'required|string|max:500',
            'answer'     => 'required|string|max:5000',
            'category'   => "required|in:{$categories}",
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable|boolean',
        ];
    }
}
