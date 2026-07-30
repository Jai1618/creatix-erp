<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * AdminProfile — 1:1 with User (role=admin)
 */
class AdminProfile extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'branch_id', 'designation', 'employee_id',
        'joining_date', 'permissions_override', 'is_super_admin', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'joining_date'          => 'date',
            'permissions_override'  => 'array',
            'is_super_admin'        => 'boolean',
            'meta'                  => 'array',
        ];
    }

    public function user(): BelongsTo    { return $this->belongsTo(User::class); }
    public function branch(): BelongsTo  { return $this->belongsTo(Branch::class); }
}
