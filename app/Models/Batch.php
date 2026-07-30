<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Batch extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'course_id', 'branch_id', 'name', 'code', 'start_date', 'end_date',
        'class_time_start', 'class_time_end', 'class_days', 'max_students',
        'status', 'room_number', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'start_date'  => 'date',
            'end_date'    => 'date',
            'class_days'  => 'array',
            'meta'        => 'array',
        ];
    }

    public function course(): BelongsTo  { return $this->belongsTo(Course::class); }
    public function branch(): BelongsTo  { return $this->belongsTo(Branch::class); }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(StudentProfile::class, 'batch_students', 'batch_id', 'student_profile_id')
                    ->withPivot(['enrolled_at', 'status', 'completion_percentage'])
                    ->withTimestamps();
    }

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(TeacherProfile::class, 'teacher_batch_allocations', 'batch_id', 'teacher_profile_id')
                    ->withPivot(['is_primary', 'assigned_from', 'assigned_to'])
                    ->withTimestamps();
    }

    public function timetableSlots(): HasMany
    {
        return $this->hasMany(TimetableSlot::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(StudentAttendance::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function getEnrolledCountAttribute(): int
    {
        return $this->students()->wherePivot('status', 'active')->count();
    }
}
