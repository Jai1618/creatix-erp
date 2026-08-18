<?php

namespace App\Services\Website;

use App\Contracts\GalleryServiceInterface;
use App\Models\GalleryImage;
use Illuminate\Support\Collection;

/**
 * GalleryService — Manages campus/events gallery for the public website.
 *
 * SOLID — SRP: Only gallery image business logic.
 */
class GalleryService implements GalleryServiceInterface
{
    public const CATEGORIES = ['campus', 'events', 'labs', 'placement', 'graduation'];

    public function getActive(?string $category = null, int $limit = 12): Collection
    {
        $query = GalleryImage::active()->ordered();

        if ($category && in_array($category, self::CATEGORIES)) {
            $query->byCategory($category);
        }

        return $query->limit($limit)->get();
    }

    public function getAll(): Collection
    {
        return GalleryImage::ordered()->get();
    }

    public function create(array $data): GalleryImage
    {
        $data['is_active']  = $data['is_active'] ?? true;
        $data['sort_order'] = $data['sort_order'] ?? GalleryImage::max('sort_order') + 1;

        return GalleryImage::create($data);
    }

    public function update(int $id, array $data): GalleryImage
    {
        $image = GalleryImage::findOrFail($id);
        $image->update($data);
        return $image->fresh();
    }

    public function delete(int $id): bool
    {
        return (bool) GalleryImage::findOrFail($id)->delete();
    }
}
