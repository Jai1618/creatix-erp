<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffAttendance extends Model
{
    protected $fillable = [
        'user_id',
        'branch_id',
        'attendance_date',
        'check_in_at',
        'check_out_at',
        'check_in_qr_token',
        'check_out_qr_token',
        'check_in_ip',
        'check_out_ip',
        'working_minutes',
        'status',
        'remarks',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'check_in_at'     => 'datetime',
            'check_out_at'    => 'datetime',
            'meta'            => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
