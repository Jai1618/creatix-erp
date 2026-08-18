<?php

namespace App\Contracts;

use App\Models\Faq;
use Illuminate\Support\Collection;

/**
 * FaqServiceInterface — Contract for FAQ content management.
 *
 * SOLID — ISP: Only FAQ operations. Category-aware for filtered public display.
 */
interface FaqServiceInterface
{
    /** Get all active FAQs, optionally filtered by category, for public display. */
    public function getActive(?string $category = null): Collection;

    /** Get all FAQs for admin management. */
    public function getAll(): Collection;

    /** Get available categories list. */
    public function getCategories(): array;

    public function create(array $data): Faq;

    public function update(int $id, array $data): Faq;

    public function delete(int $id): bool;
}
