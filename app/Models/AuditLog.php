<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'user_role', 'event', 'model_type', 'model_id',
        'old_values', 'new_values', 'ip_address', 'user_agent', 'url', 'method', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'old_values'  => 'array',
            'new_values'  => 'array',
            'meta'        => 'array',
            'created_at'  => 'datetime',
        ];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public static function record(string $event, ?object $model = null, array $old = [], array $new = []): void
    {
        static::create([
            'user_id'    => auth()->id(),
            'user_role'  => auth()->user()?->role,
            'event'      => $event,
            'model_type' => $model ? get_class($model) : null,
            'model_id'   => $model?->id,
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url'        => request()->fullUrl(),
            'method'     => request()->method(),
            'created_at' => now(),
        ]);
    }
}
