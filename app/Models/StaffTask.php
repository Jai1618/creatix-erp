<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffTask extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'category',
        'priority',
        'due_date',
        'completed',
        'completed_at',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'due_date'     => 'date',
            'completed'    => 'boolean',
            'completed_at' => 'datetime',
            'meta'         => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
