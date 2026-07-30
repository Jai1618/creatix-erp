<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lead extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id', 'assigned_to', 'created_by', 'name', 'email', 'phone',
        'city', 'source', 'course_id', 'status', 'next_followup_date', 'notes', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'next_followup_date' => 'date',
            'meta'               => 'array',
        ];
    }

    public function branch(): BelongsTo    { return $this->belongsTo(Branch::class); }
    public function course(): BelongsTo    { return $this->belongsTo(Course::class); }
    public function assignedTo(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function createdBy(): BelongsTo  { return $this->belongsTo(User::class, 'created_by'); }
    public function followups(): HasMany    { return $this->hasMany(LeadFollowup::class); }

    public function scopeByStatus($query, string $status) { return $query->where('status', $status); }
    public function scopeNew($query)         { return $query->where('status', 'new'); }
    public function scopeConverted($query)   { return $query->where('status', 'converted'); }
}
