<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffProfile extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'branch_id',
        'department_id',
        'employee_id',
        'designation',
        'dob',
        'gender',
        'phone_alt',
        'address',
        'city',
        'state',
        'pincode',
        'id_proof_type',
        'id_proof_path',
        'photo_path',
        'bank_account',
        'bank_ifsc',
        'bank_name',
        'salary',
        'joining_date',
        'leaving_date',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relation',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'dob'          => 'date',
            'joining_date' => 'date',
            'leaving_date' => 'date',
            'salary'       => 'decimal:2',
            'meta'         => 'array',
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

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
