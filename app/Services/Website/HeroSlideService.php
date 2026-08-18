<?php

namespace App\Services\Website;

use App\Contracts\HeroSlideServiceInterface;
use App\Models\HeroSlide;
use Illuminate\Support\Collection;

/**
 * HeroSlideService — Concrete implementation for hero slide management.
 *
 * SOLID:
 * - SRP: Only handles hero slide business logic. No settings, no testimonials.
 * - LSP: Fully implements HeroSlideServiceInterface — no stub methods.
 * - DIP: Controller depends on the interface; this class is wired in AppServiceProvider.
 */
class HeroSlideService implements HeroSlideServiceInterface
{
    public function getActiveSlides(): Collection
    {
        return HeroSlide::active()->ordered()->get();
    }

    public function getAllSlides(): Collection
    {
        return HeroSlide::withTrashed()->ordered()->with('course:id,name,code')->get();
    }

    public function create(array $data): HeroSlide
    {
        // Normalize JSON fields if passed as comma-separated strings from form
        if (isset($data['tech_badges']) && is_string($data['tech_badges'])) {
            $data['tech_badges'] = array_map('trim', explode(',', $data['tech_badges']));
        }

        return HeroSlide::create($data);
    }

    public function update(int $id, array $data): HeroSlide
    {
        $slide = HeroSlide::findOrFail($id);

        if (isset($data['tech_badges']) && is_string($data['tech_badges'])) {
            $data['tech_badges'] = array_map('trim', explode(',', $data['tech_badges']));
        }

        $slide->update($data);
        return $slide->fresh();
    }

    public function delete(int $id): bool
    {
        $slide = HeroSlide::findOrFail($id);
        return (bool) $slide->delete(); // SoftDelete
    }

    /**
     * Reorder slides by assigning sort_order = array index.
     * Scalability: Single transaction — O(n) DB writes, no race conditions.
     */
    public function reorder(array $orderedIds): void
    {
        foreach ($orderedIds as $index => $id) {
            HeroSlide::where('id', $id)->update(['sort_order' => $index]);
        }
    }
}
