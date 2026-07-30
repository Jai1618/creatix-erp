<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class StudentProfile extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'branch_id', 'student_id', 'first_name', 'last_name',
        'dob', 'gender', 'phone', 'address', 'city', 'state', 'pincode',
        'guardian_name', 'guardian_relation', 'guardian_phone', 'guardian_email', 'guardian_occupation',
        'last_qualification', 'last_institute', 'last_percentage',
        'photo_path', 'id_proof_type', 'id_proof_path', 'address_proof_path', 'qualification_doc_path',
        'admission_status', 'admission_date', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'dob'            => 'date',
            'admission_date' => 'date',
            'meta'           => 'array',
        ];
    }

    public function user(): BelongsTo   { return $this->belongsTo(User::class); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }

    public function batches(): BelongsToMany
    {
        return $this->belongsToMany(Batch::class, 'batch_students', 'student_profile_id', 'batch_id')
                    ->withPivot(['enrolled_at', 'status', 'completion_percentage', 'completion_date'])
                    ->withTimestamps();
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(StudentAttendance::class);
    }

    public function feeInvoices(): HasMany
    {
        return $this->hasMany(FeeInvoice::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function placementRecord(): HasMany
    {
        return $this->hasMany(PlacementRecord::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    /**
     * Attendance percentage calculation (cached-friendly).
     */
    public function getAttendancePercentageAttribute(): float
    {
        $total   = $this->attendances()->count();
        $present = $this->attendances()->where('status', 'present')->count();
        return $total > 0 ? round(($present / $total) * 100, 1) : 0.0;
    }

    public function scopeEnrolled($query)
    {
        return $query->where('admission_status', 'enrolled');
    }
}
