<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id', 'name', 'code', 'description', 'category',
        'duration_months', 'total_hours', 'fee_amount', 'thumbnail_path',
        'syllabus', 'mode', 'is_active', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'is_active'   => 'boolean',
            'syllabus'    => 'array',
            'meta'        => 'array',
            'fee_amount'  => 'decimal:2',
        ];
    }

    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }

    public function batches(): HasMany  { return $this->hasMany(Batch::class); }

    public function feePlans(): HasMany { return $this->hasMany(FeePlan::class); }

    public function modules(): HasMany  { return $this->hasMany(LmsModule::class); }

    public function leads(): HasMany    { return $this->hasMany(Lead::class); }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
