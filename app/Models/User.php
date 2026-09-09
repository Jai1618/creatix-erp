<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * User model — master identity for all roles.
 * SOLID: SRP — auth identity only; profile data lives in role-specific tables.
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'status',
        'branch_id',
        'avatar',
        'onboarding_completed',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'      => 'datetime',
            'password'               => 'hashed',
            'onboarding_completed'   => 'boolean',
            'last_login_at'          => 'datetime',
        ];
    }

    // ─── Relationships ──────────────────────────────────────────────────────

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function adminProfile(): HasOne
    {
        return $this->hasOne(AdminProfile::class);
    }

    public function teacherProfile(): HasOne
    {
        return $this->hasOne(TeacherProfile::class);
    }

    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function staffProfile(): HasOne
    {
        return $this->hasOne(StaffProfile::class);
    }

    public function salesProfile(): HasOne
    {
        return $this->hasOne(SalesProfile::class);
    }

    public function receptionistProfile(): HasOne
    {
        return $this->hasOne(ReceptionistProfile::class);
    }

    public function onboardingStep(): HasOne
    {
        return $this->hasOne(OnboardingStep::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(UserNotification::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function staffTasks(): HasMany
    {
        return $this->hasMany(StaffTask::class);
    }

    // ─── Helpers ────────────────────────────────────────────────────────────

    /**
     * Get role-specific profile dynamically.
     */
    public function profile(): ?object
    {
        return match ($this->role) {
            'admin'        => $this->adminProfile,
            'teacher'      => $this->teacherProfile,
            'student'      => $this->studentProfile,
            'staff'        => $this->staffProfile,
            'sales'        => $this->salesProfile,
            'receptionist' => $this->receptionistProfile,
            default        => null,
        };
    }

    /**
     * Returns the dashboard route name for this user's role.
     * Used by RoleRedirectService after login.
     */
    public function getDashboardRoute(): string
    {
        return match ($this->role) {
            'admin'        => 'admin.dashboard',
            'teacher'      => 'teacher.dashboard',
            'student'      => 'student.dashboard',
            'staff'        => 'staff.dashboard',
            'sales'        => 'sales.dashboard',
            'receptionist' => 'receptionist.dashboard',
            default        => 'home',
        };
    }

    /**
     * Returns the onboarding route for this role.
     */
    public function getOnboardingRoute(): string
    {
        return 'onboarding.' . $this->role . '.step';
    }

    public function isAdmin(): bool        { return $this->role === 'admin'; }
    public function isTeacher(): bool      { return $this->role === 'teacher'; }
    public function isStudent(): bool      { return $this->role === 'student'; }
    public function isStaff(): bool        { return $this->role === 'staff'; }
    public function isSales(): bool        { return $this->role === 'sales'; }
    public function isReceptionist(): bool { return $this->role === 'receptionist'; }
    public function isActive(): bool       { return $this->status === 'active'; }

    /**
     * Get display name: uses name, falls back to email prefix.
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->name ?: explode('@', $this->email)[0];
    }

    /**
     * Get unread notification count (cached in Redis for 1 minute).
     */
    public function getUnreadNotificationCountAttribute(): int
    {
        return $this->notifications()->where('is_read', false)->count();
    }
}
