<?php

namespace App\Contracts;

use App\Models\HeroSlide;
use Illuminate\Support\Collection;

/**
 * HeroSlideServiceInterface — Contract for hero slider content management.
 *
 * SOLID — ISP: Segregated interface for hero slides ONLY.
 * DIP: Controller depends on this abstraction, not the concrete service.
 */
interface HeroSlideServiceInterface
{
    /** Get all active slides ordered for public display. */
    public function getActiveSlides(): Collection;

    /** Get all slides (including inactive) for admin management. */
    public function getAllSlides(): Collection;

    /** Create a new hero slide. */
    public function create(array $data): HeroSlide;

    /** Update an existing hero slide by ID. */
    public function update(int $id, array $data): HeroSlide;

    /** Soft-delete a hero slide by ID. */
    public function delete(int $id): bool;

    /** Reorder slides by providing an array of IDs in the new order. */
    public function reorder(array $orderedIds): void;
}
