<?php

namespace App\Services\Website;

use App\Contracts\TestimonialServiceInterface;
use App\Models\Testimonial;
use Illuminate\Support\Collection;

/**
 * TestimonialService — Manages student testimonials for the public website.
 *
 * SOLID — SRP: Only testimonial business logic.
 */
class TestimonialService implements TestimonialServiceInterface
{
    public function getActive(int $limit = 8): Collection
    {
        return Testimonial::active()->ordered()->limit($limit)->get();
    }

    public function getFeatured(int $limit = 3): Collection
    {
        return Testimonial::active()->featured()->ordered()->limit($limit)->get();
    }

    public function getAll(): Collection
    {
        return Testimonial::withTrashed()->ordered()->with('course:id,name')->get();
    }

    public function create(array $data): Testimonial
    {
        $data['is_active']   = $data['is_active'] ?? true;
        $data['is_featured'] = $data['is_featured'] ?? false;
        $data['sort_order']  = $data['sort_order'] ?? Testimonial::max('sort_order') + 1;

        return Testimonial::create($data);
    }

    public function update(int $id, array $data): Testimonial
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->update($data);
        return $testimonial->fresh();
    }

    public function delete(int $id): bool
    {
        return (bool) Testimonial::findOrFail($id)->delete();
    }
}
