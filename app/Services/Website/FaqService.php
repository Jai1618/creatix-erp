<?php

namespace App\Services\Website;

use App\Contracts\FaqServiceInterface;
use App\Models\Faq;
use Illuminate\Support\Collection;

/**
 * FaqService — Manages FAQ content for the public website.
 *
 * SOLID — SRP: Only FAQ business logic.
 * OCP: New categories are supported without code changes — they're just new DB rows.
 */
class FaqService implements FaqServiceInterface
{
    /** Valid FAQ categories — single source of truth. */
    public const CATEGORIES = ['general', 'admission', 'fee', 'course', 'placement'];

    public function getActive(?string $category = null): Collection
    {
        $query = Faq::active()->ordered();

        if ($category && in_array($category, self::CATEGORIES)) {
            $query->byCategory($category);
        }

        return $query->get();
    }

    public function getAll(): Collection
    {
        return Faq::ordered()->get();
    }

    public function getCategories(): array
    {
        return self::CATEGORIES;
    }

    public function create(array $data): Faq
    {
        $data['is_active']  = $data['is_active'] ?? true;
        $data['sort_order'] = $data['sort_order'] ?? Faq::max('sort_order') + 1;

        return Faq::create($data);
    }

    public function update(int $id, array $data): Faq
    {
        $faq = Faq::findOrFail($id);
        $faq->update($data);
        return $faq->fresh();
    }

    public function delete(int $id): bool
    {
        return (bool) Faq::findOrFail($id)->delete();
    }
}
