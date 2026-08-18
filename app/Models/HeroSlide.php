<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

/**
 * HeroSlide — Represents one slide in the public home-page hero carousel.
 *
 * SOLID:
 * - SRP: Only models hero-slide data and its DB-level query scopes.
 * - OCP: New fields can be added to 'meta' JSON without breaking existing code.
 */
class HeroSlide extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'course_id', 'title', 'headline', 'highlight_text', 'subtitle',
        'tag_text', 'badge_text', 'bg_image_url', 'accent_color',
        'tech_badges', 'stats', 'rating_text', 'next_batch_date',
        'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tech_badges' => 'array',
            'stats'       => 'array',
            'is_active'   => 'boolean',
            'sort_order'  => 'integer',
        ];
    }

    // ─── Relations ────────────────────────────────────────────────────────────

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    // ─── Query Scopes (reusable, chainable) ───────────────────────────────────

    /** Only active slides for public pages. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Order by sort_order ASC — stable, predictable ordering. */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }
}
