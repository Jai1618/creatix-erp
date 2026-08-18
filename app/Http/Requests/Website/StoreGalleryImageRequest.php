<?php

namespace App\Http\Requests\Website;

use Illuminate\Foundation\Http\FormRequest;
use App\Services\Website\GalleryService;

/** StoreGalleryImageRequest — Validates gallery image creation. */
class StoreGalleryImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $categories = implode(',', GalleryService::CATEGORIES);

        return [
            'image_url'  => 'required|url|max:500',
            'caption'    => 'nullable|string|max:300',
            'category'   => "required|in:{$categories}",
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable|boolean',
        ];
    }
}
