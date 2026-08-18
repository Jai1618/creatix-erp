<?php

namespace App\Contracts;

use App\Models\Testimonial;
use Illuminate\Support\Collection;

/**
 * TestimonialServiceInterface — Contract for testimonials management.
 *
 * SOLID — ISP: Handles testimonials ONLY. Completely separate from other website content.
 */
interface TestimonialServiceInterface
{
    /** Get active testimonials for public display (limited count). */
    public function getActive(int $limit = 8): Collection;

    /** Get featured testimonials (for hero/spotlight sections). */
    public function getFeatured(int $limit = 3): Collection;

    /** Get all testimonials (including inactive) for admin management. */
    public function getAll(): Collection;

    public function create(array $data): Testimonial;

    public function update(int $id, array $data): Testimonial;

    public function delete(int $id): bool;
}
