<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadFollowup extends Model
{
    protected $fillable = [
        'lead_id', 'done_by', 'type', 'notes', 'outcome', 'next_followup_date', 'followed_up_at', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'next_followup_date' => 'date',
            'followed_up_at'     => 'datetime',
            'meta'               => 'array',
        ];
    }

    public function lead(): BelongsTo   { return $this->belongsTo(Lead::class); }
    public function doneBy(): BelongsTo { return $this->belongsTo(User::class, 'done_by'); }
}
