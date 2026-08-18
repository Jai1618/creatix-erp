<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

/**
 * Testimonial — Student/alumni review shown on the public website.
 *
 * SOLID:
 * - SRP: Only handles testimonial data and scopes.
 * - Scopes follow OCP: new filter = new scope method, existing code untouched.
 */
class Testimonial extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'course_id', 'name', 'role', 'company', 'avatar_url',
        'content', 'rating', 'batch_year',
        'is_featured', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'rating'      => 'decimal:1',
            'is_featured' => 'boolean',
            'is_active'   => 'boolean',
            'sort_order'  => 'integer',
            'batch_year'  => 'integer',
        ];
    }

    // ─── Relations ────────────────────────────────────────────────────────────

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    // ─── Query Scopes ─────────────────────────────────────────────────────────

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }
}
