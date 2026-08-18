<?php

namespace App\Http\Requests\Website;

use Illuminate\Foundation\Http\FormRequest;

/** StoreTestimonialRequest — Validates testimonial creation. */
class StoreTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:150',
            'role'        => 'nullable|string|max:150',
            'company'     => 'nullable|string|max:150',
            'avatar_url'  => 'nullable|url|max:500',
            'content'     => 'required|string|max:2000',
            'rating'      => 'nullable|numeric|min:1|max:5',
            'batch_year'  => 'nullable|integer|min:2000|max:2100',
            'course_id'   => 'nullable|exists:courses,id',
            'is_featured' => 'nullable|boolean',
            'is_active'   => 'nullable|boolean',
            'sort_order'  => 'nullable|integer|min:0',
        ];
    }
}
