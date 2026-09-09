<?php

namespace App\Http\Controllers;

use App\Contracts\Staff\StaffDashboardServiceInterface;
use App\Contracts\Staff\StaffAttendanceServiceInterface;
use App\Contracts\Staff\StaffLeaveServiceInterface;
use App\Contracts\Staff\StaffScheduleServiceInterface;
use App\Contracts\Staff\StaffProfileServiceInterface;
use App\Contracts\Staff\StaffTaskServiceInterface;
use App\Contracts\Staff\StaffMaterialServiceInterface;
use App\Contracts\Staff\StaffPerformanceServiceInterface;
use App\Contracts\Staff\StaffNotificationServiceInterface;

use App\Http\Requests\Staff\StoreLeaveRequest;
use App\Http\Requests\Staff\UpdateStaffProfileRequest;
use App\Http\Requests\Staff\ClockAttendanceRequest;
use App\Http\Requests\Staff\StoreStaffMaterialRequest;

use Illuminate\Http\Request;
use Inertia\Inertia;

/**
 * StaffController — Core Controller for Staff Portal.
 * SOLID Architecture:
 * - SRP: Orchestrates HTTP requests & responses only.
 * - DIP: Depends on Service Interfaces (Abstractions), not concrete implementations.
 */
class StaffController extends Controller
{
    public function __construct(
        private readonly StaffDashboardServiceInterface   $dashboardService,
        private readonly StaffAttendanceServiceInterface  $attendanceService,
        private readonly StaffLeaveServiceInterface       $leaveService,
        private readonly StaffScheduleServiceInterface    $scheduleService,
        private readonly StaffProfileServiceInterface     $profileService,
        private readonly StaffTaskServiceInterface        $taskService,
        private readonly StaffMaterialServiceInterface    $materialService,
        private readonly StaffPerformanceServiceInterface $performanceService,
        private readonly StaffNotificationServiceInterface$notificationService,
    ) {}

    // ─── DASHBOARD ──────────────────────────────────────────────────────────
    public function dashboard(Request $request)
    {
        $data = $this->dashboardService->getDashboardData($request->user());
        return Inertia::render('Staff/Dashboard', $data);
    }

    // ─── ATTENDANCE & PUNCH LOGS ────────────────────────────────────────────
    public function attendance(Request $request)
    {
        $data = $this->attendanceService->getAttendanceData($request->user());
        return Inertia::render('Staff/Attendance', $data);
    }

    public function clockToggle(ClockAttendanceRequest $request)
    {
        $result = $this->attendanceService->toggleClock($request->user(), $request->ip());
        return back()->with('success', $result['message']);
    }

    public function attendanceQr(Request $request)
    {
        $profileData = $this->profileService->getProfileData($request->user());
        return Inertia::render('Staff/QrAttendance', $profileData);
    }

    public function qrScan(Request $request)
    {
        $result = $this->attendanceService->recordQrScan($request->user(), $request->input('token'));
        return back()->with('success', $result['message']);
    }

    // ─── SCHEDULE ───────────────────────────────────────────────────────────
    public function schedule(Request $request)
    {
        $data = $this->scheduleService->getWeeklySchedule($request->user());
        return Inertia::render('Staff/Schedule', $data);
    }

    // ─── LEAVE MANAGEMENT ───────────────────────────────────────────────────
    public function leave(Request $request)
    {
        $data = $this->leaveService->getLeaveData($request->user());
        return Inertia::render('Staff/Leave', $data);
    }

    public function applyLeave(StoreLeaveRequest $request)
    {
        $this->leaveService->applyLeave($request->user(), $request->validated());
        return back()->with('success', 'Leave application submitted successfully for review.');
    }

    // ─── TASKS & MILESTONES ─────────────────────────────────────────────────
    public function tasks(Request $request)
    {
        $data = $this->taskService->getTasksData($request->user());
        return Inertia::render('Staff/Tasks', $data);
    }

    public function toggleTask(Request $request, int $id)
    {
        $task = $this->taskService->toggleTask($request->user(), $id);
        $statusMsg = $task->completed ? 'Task marked as completed.' : 'Task marked as pending.';
        return back()->with('success', $statusMsg);
    }

    // ─── PERFORMANCE & SCORECARD ────────────────────────────────────────────
    public function performance(Request $request)
    {
        $data = $this->performanceService->getPerformanceData($request->user());
        return Inertia::render('Staff/Performance', $data);
    }

    // ─── STUDY MATERIALS ────────────────────────────────────────────────────
    public function materials(Request $request)
    {
        $data = $this->materialService->getMaterialsData($request->user());
        return Inertia::render('Staff/Materials', $data);
    }

    public function uploadMaterial(StoreStaffMaterialRequest $request)
    {
        $this->materialService->storeMaterial($request->user(), $request->validated());
        return back()->with('success', 'Document uploaded successfully.');
    }

    // ─── NOTIFICATIONS & NOTICE BOARD ───────────────────────────────────────
    public function notifications(Request $request)
    {
        $data = $this->notificationService->getNotificationsData($request->user(), $request->query('filter'));
        return Inertia::render('Staff/Notifications', $data);
    }

    public function markNotificationRead(Request $request, int $id)
    {
        $this->notificationService->markAsRead($request->user(), $id);
        return back()->with('success', 'Notification marked as read.');
    }

    // ─── PROFILE & SETTINGS ─────────────────────────────────────────────────
    public function profile(Request $request)
    {
        $data = $this->profileService->getProfileData($request->user());
        return Inertia::render('Staff/Profile', $data);
    }

    public function updateProfile(UpdateStaffProfileRequest $request)
    {
        $this->profileService->updateProfile($request->user(), $request->validated());
        return back()->with('success', 'Profile details updated successfully.');
    }
}


