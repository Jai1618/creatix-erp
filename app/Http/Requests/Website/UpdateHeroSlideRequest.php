<?php

namespace App\Http\Requests\Website;

use Illuminate\Foundation\Http\FormRequest;

/**
 * UpdateHeroSlideRequest — Validates hero slide update (partial allowed with 'sometimes').
 */
class UpdateHeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title'          => 'sometimes|required|string|max:200',
            'headline'       => 'sometimes|required|string|max:300',
            'highlight_text' => 'nullable|string|max:200',
            'subtitle'       => 'nullable|string|max:1000',
            'tag_text'       => 'nullable|string|max:200',
            'badge_text'     => 'nullable|string|max:200',
            'bg_image_url'   => 'nullable|url|max:500',
            'accent_color'   => 'nullable|string|max:20',
            'tech_badges'    => 'nullable',
            'stats'          => 'nullable|array',
            'stats.*.label'  => 'required_with:stats|string|max:100',
            'stats.*.value'  => 'required_with:stats|string|max:100',
            'rating_text'    => 'nullable|string|max:100',
            'next_batch_date'=> 'nullable|string|max:100',
            'course_id'      => 'nullable|exists:courses,id',
            'sort_order'     => 'nullable|integer|min:0',
            'is_active'      => 'nullable|boolean',
        ];
    }
}
