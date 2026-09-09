<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Contracts\AuthServiceInterface;
use App\Contracts\OnboardingServiceInterface;
use App\Contracts\AdminDashboardServiceInterface;
use App\Contracts\AdminMetricsServiceInterface;
use App\Contracts\AdminUserServiceInterface;
use App\Contracts\AdminCourseServiceInterface;
use App\Contracts\AdminFeeServiceInterface;
use App\Contracts\AdminAuditServiceInterface;
use App\Contracts\AdminBranchServiceInterface;
use App\Contracts\AdminDepartmentServiceInterface;
use App\Contracts\CrmLeadServiceInterface;
use App\Contracts\CrmFollowupServiceInterface;

use App\Services\AuthService;
use App\Services\OnboardingService;
use App\Services\RoleRedirectService;
use App\Services\Admin\AdminDashboardService;
use App\Services\Admin\AdminMetricsService;
use App\Services\Admin\AdminUserService;
use App\Services\Admin\AdminCourseService;
use App\Services\Admin\AdminFeeService;
use App\Services\Admin\AdminActivityService;
use App\Services\Admin\AdminBranchService;
use App\Services\Admin\AdminDepartmentService;
use App\Services\CRM\CrmLeadService;
use App\Services\CRM\CrmFollowupService;

// ─── Website Content Services ─────────────────────────────────────────────────
use App\Contracts\HeroSlideServiceInterface;
use App\Contracts\TestimonialServiceInterface;
use App\Contracts\FaqServiceInterface;
use App\Contracts\GalleryServiceInterface;
use App\Contracts\SiteSettingServiceInterface;
use App\Services\Website\HeroSlideService;
use App\Services\Website\TestimonialService;
use App\Services\Website\FaqService;
use App\Services\Website\GalleryService;
use App\Services\Website\SiteSettingService;

/**
 * AppServiceProvider — Dependency Inversion Principle (DIP).
 * Binds all interfaces to their concrete implementations.
 * Controllers depend on interfaces, this provider wires the implementations.
 */
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // ─── Core Services Bindings ───────────────────────────────────────
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(OnboardingServiceInterface::class, OnboardingService::class);

        // ─── Admin Services Bindings (SOLID: DIP) ───────────────────────────
        $this->app->bind(AdminDashboardServiceInterface::class, AdminDashboardService::class);
        $this->app->bind(AdminMetricsServiceInterface::class, AdminMetricsService::class);
        $this->app->bind(AdminUserServiceInterface::class, AdminUserService::class);
        $this->app->bind(AdminCourseServiceInterface::class, AdminCourseService::class);
        $this->app->bind(AdminFeeServiceInterface::class, AdminFeeService::class);
        $this->app->bind(AdminAuditServiceInterface::class, AdminActivityService::class);
        $this->app->bind(AdminBranchServiceInterface::class, AdminBranchService::class);
        $this->app->bind(AdminDepartmentServiceInterface::class, AdminDepartmentService::class);

        // ─── CRM Services Bindings (SOLID: DIP) ─────────────────────────────
        $this->app->bind(CrmLeadServiceInterface::class, CrmLeadService::class);
        $this->app->bind(CrmFollowupServiceInterface::class, CrmFollowupService::class);

        // ─── Website Content Services Bindings (ISP: one interface per content type) ──
        $this->app->bind(HeroSlideServiceInterface::class, HeroSlideService::class);
        $this->app->bind(TestimonialServiceInterface::class, TestimonialService::class);
        $this->app->bind(FaqServiceInterface::class, FaqService::class);
        $this->app->bind(GalleryServiceInterface::class, GalleryService::class);
        $this->app->bind(SiteSettingServiceInterface::class, SiteSettingService::class);

        // ─── Staff Services Bindings (SOLID: DIP) ──────────────────────────
        $this->app->bind(\App\Contracts\Staff\StaffDashboardServiceInterface::class, \App\Services\Staff\StaffDashboardService::class);
        $this->app->bind(\App\Contracts\Staff\StaffAttendanceServiceInterface::class, \App\Services\Staff\StaffAttendanceService::class);
        $this->app->bind(\App\Contracts\Staff\StaffLeaveServiceInterface::class, \App\Services\Staff\StaffLeaveService::class);
        $this->app->bind(\App\Contracts\Staff\StaffScheduleServiceInterface::class, \App\Services\Staff\StaffScheduleService::class);
        $this->app->bind(\App\Contracts\Staff\StaffProfileServiceInterface::class, \App\Services\Staff\StaffProfileService::class);
        $this->app->bind(\App\Contracts\Staff\StaffTaskServiceInterface::class, \App\Services\Staff\StaffTaskService::class);
        $this->app->bind(\App\Contracts\Staff\StaffMaterialServiceInterface::class, \App\Services\Staff\StaffMaterialService::class);
        $this->app->bind(\App\Contracts\Staff\StaffPerformanceServiceInterface::class, \App\Services\Staff\StaffPerformanceService::class);
        $this->app->bind(\App\Contracts\Staff\StaffNotificationServiceInterface::class, \App\Services\Staff\StaffNotificationService::class);

        // ─── Teacher Services Bindings (SOLID: DIP) ────────────────────────
        $this->app->bind(\App\Contracts\Teacher\TeacherDashboardServiceInterface::class, \App\Services\Teacher\TeacherDashboardService::class);
        $this->app->bind(\App\Contracts\Teacher\TeacherClassServiceInterface::class, \App\Services\Teacher\TeacherClassService::class);
        $this->app->bind(\App\Contracts\Teacher\TeacherAttendanceServiceInterface::class, \App\Services\Teacher\TeacherAttendanceService::class);
        $this->app->bind(\App\Contracts\Teacher\TeacherAssignmentServiceInterface::class, \App\Services\Teacher\TeacherAssignmentService::class);
        $this->app->bind(\App\Contracts\Teacher\TeacherProgressServiceInterface::class, \App\Services\Teacher\TeacherProgressService::class);
        $this->app->bind(\App\Contracts\Teacher\TeacherTestServiceInterface::class, \App\Services\Teacher\TeacherTestService::class);
        $this->app->bind(\App\Contracts\Teacher\TeacherGradingServiceInterface::class, \App\Services\Teacher\TeacherGradingService::class);

        // RoleRedirectService has no interface (small utility)
        $this->app->singleton(RoleRedirectService::class);
    }

    public function boot(): void
    {
        // ─── Authorization Gates (granular permissions) ─────────────────────
        Gate::define('manage-users', fn ($user) => $user->isAdmin());
        Gate::define('manage-teachers', fn ($user) => $user->isAdmin());
        Gate::define('manage-students', fn ($user) => in_array($user->role, ['admin', 'teacher', 'receptionist']));
        Gate::define('manage-fees', fn ($user) => in_array($user->role, ['admin', 'sales', 'receptionist']));
        Gate::define('manage-leads', fn ($user) => in_array($user->role, ['admin', 'sales', 'receptionist']));
        Gate::define('manage-courses', fn ($user) => $user->isAdmin());
        Gate::define('manage-batches', fn ($user) => in_array($user->role, ['admin', 'teacher']));
        Gate::define('mark-attendance', fn ($user) => in_array($user->role, ['admin', 'teacher']));
        Gate::define('view-reports', fn ($user) => in_array($user->role, ['admin', 'sales']));
        Gate::define('manage-lms', fn ($user) => in_array($user->role, ['admin', 'teacher']));
        Gate::define('view-audit-logs', fn ($user) => $user->isAdmin());
        Gate::define('manage-placements', fn ($user) => in_array($user->role, ['admin', 'teacher']));
        Gate::define('request-leave', fn ($user) => in_array($user->role, ['teacher', 'staff', 'receptionist', 'sales']));
        Gate::define('approve-leave', fn ($user) => $user->isAdmin());
        Gate::define('manage-branches', fn ($user) => $user->isAdmin());
        Gate::define('manage-website',  fn ($user) => $user->isAdmin());  // Website content
    }
}
