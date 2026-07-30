<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoginAttempt extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'email', 'ip_address', 'role', 'was_successful', 'user_agent', 'attempted_at',
    ];

    protected function casts(): array
    {
        return [
            'was_successful' => 'boolean',
            'attempted_at'   => 'datetime',
        ];
    }
}
