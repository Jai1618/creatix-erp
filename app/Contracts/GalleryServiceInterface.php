<?php

namespace App\Contracts;

use App\Models\GalleryImage;
use Illuminate\Support\Collection;

/**
 * GalleryServiceInterface — Contract for campus/event gallery management.
 *
 * SOLID — ISP: Only gallery image operations.
 */
interface GalleryServiceInterface
{
    /** Get active gallery images, optionally filtered by category. */
    public function getActive(?string $category = null, int $limit = 12): Collection;

    /** Get all gallery images for admin management. */
    public function getAll(): Collection;

    public function create(array $data): GalleryImage;

    public function update(int $id, array $data): GalleryImage;

    public function delete(int $id): bool;
}
