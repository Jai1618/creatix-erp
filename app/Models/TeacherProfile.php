<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TeacherProfile extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'branch_id', 'department_id', 'employee_id', 'qualification',
        'specialization', 'experience_years', 'dob', 'gender', 'phone_alt',
        'address', 'city', 'state', 'pincode', 'id_proof_type', 'id_proof_path',
        'resume_path', 'photo_path', 'bank_account', 'bank_ifsc', 'bank_name',
        'salary', 'joining_date', 'leaving_date', 'subjects', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'dob'          => 'date',
            'joining_date' => 'date',
            'leaving_date' => 'date',
            'subjects'     => 'array',
            'meta'         => 'array',
        ];
    }

    public function user(): BelongsTo       { return $this->belongsTo(User::class); }
    public function branch(): BelongsTo     { return $this->belongsTo(Branch::class); }
    public function department(): BelongsTo { return $this->belongsTo(Department::class); }

    public function batchAllocations(): HasMany
    {
        return $this->hasMany(TeacherBatchAllocation::class);
    }

    public function batches(): BelongsToMany
    {
        return $this->belongsToMany(Batch::class, 'teacher_batch_allocations', 'teacher_profile_id', 'batch_id')
                    ->withPivot(['is_primary', 'assigned_from', 'assigned_to'])
                    ->withTimestamps();
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(StaffAttendance::class, 'user_id', 'user_id');
    }

    public function getFullNameAttribute(): string
    {
        return $this->user->name ?? '';
    }
}
