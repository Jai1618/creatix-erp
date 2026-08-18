<?php

namespace App\Http\Controllers;

use App\Contracts\AdminDashboardServiceInterface;
use App\Contracts\AdminUserServiceInterface;
use App\Contracts\AdminCourseServiceInterface;
use App\Contracts\AdminFeeServiceInterface;
use App\Contracts\AdminAuditServiceInterface;
use App\Contracts\AdminBranchServiceInterface;
use App\Contracts\CrmLeadServiceInterface;
use App\Contracts\CrmFollowupServiceInterface;

use App\Http\Requests\CRM\StoreLeadRequest;
use App\Http\Requests\CRM\UpdateLeadRequest;
use App\Http\Requests\CRM\StoreFollowupRequest;
use App\Http\Requests\Admin\StoreBranchRequest;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\StoreCourseRequest;

use Illuminate\Http\Request;
use Inertia\Inertia;

/**
 * AdminController — Core Controller for Admin Console.
 * SOLID Architecture:
 * - SRP: Handles HTTP request validation orchestration & response rendering.
 * - DIP: Depends on Service Interfaces (Abstractions), not concrete implementations.
 */
class AdminController extends Controller
{
    public function __construct(
        private readonly AdminDashboardServiceInterface $dashboardService,
        private readonly AdminUserServiceInterface      $userService,
        private readonly AdminCourseServiceInterface    $courseService,
        private readonly AdminFeeServiceInterface       $feeService,
        private readonly AdminAuditServiceInterface     $auditService,
        private readonly AdminBranchServiceInterface    $branchService,
        private readonly CrmLeadServiceInterface        $crmLeadService,
        private readonly CrmFollowupServiceInterface    $crmFollowupService,
    ) {}

    // ─── CORE ────────────────────────────────────────────────────────────────
    public function dashboard()
    {
        return Inertia::render('Admin/Dashboard', [
            'stats'            => $this->dashboardService->getOverviewStats(),
            'attendanceChart'  => $this->dashboardService->getWeeklyAttendanceChart(),
            'staffBreakdown'   => $this->dashboardService->getStaffBreakdown(),
            'recentActivities' => $this->dashboardService->getRecentActivities(5),
            'quickReports'     => $this->dashboardService->getQuickReports(),
            'aiInsight'        => $this->dashboardService->getAiInsight(),
        ]);
    }

    public function users(Request $request)
    {
        $role   = $request->query('role');
        $search = $request->query('search');

        return Inertia::render('Admin/Users', [
            'users'      => $this->userService->getPaginatedUsers($role, $search),
            'roleCounts' => $this->userService->getRoleCounts(),
            'activeRole' => $role ?? 'all',
            'search'     => $search,
            'branches'   => $this->branchService->getAllBranches(),
        ]);
    }

    public function userStore(StoreUserRequest $request)
    {
        $user = $this->userService->createUser($request->validated());
        return redirect()->back()->with('success', "User {$user->name} created successfully.");
    }

    public function userUpdate(Request $request, int $id)
    {
        $validated = $request->validate([
            'name'      => 'sometimes|required|string|max:150',
            'email'     => 'sometimes|required|email|max:150|unique:users,email,' . $id,
            'phone'     => 'nullable|string|max:20',
            'password'  => 'nullable|string|min:6',
            'role'      => 'sometimes|required|in:admin,teacher,student,staff,sales,receptionist',
            'branch_id' => 'nullable|exists:branches,id',
            'status'    => 'nullable|in:active,inactive',
        ]);

        $user = $this->userService->updateUser($id, $validated);
        return redirect()->back()->with('success', "User {$user->name} updated successfully.");
    }

    public function userDelete(int $id)
    {
        $this->userService->deleteUser($id);
        return redirect()->back()->with('success', 'User deleted successfully.');
    }

    public function userToggleStatus(int $id)
    {
        $user = $this->userService->toggleUserStatus($id);
        return redirect()->back()->with('success', "User status updated to {$user->status}.");
    }

    public function teachers(Request $request)
    {
        return Inertia::render('Admin/Teachers', [
            'teachers' => $this->userService->getTeachersList($request->query('search')),
        ]);
    }

    public function students(Request $request)
    {
        return Inertia::render('Admin/Students', [
            'students' => $this->userService->getStudentsList($request->query('search')),
        ]);
    }

    public function courses(Request $request)
    {
        return Inertia::render('Admin/Courses', [
            'courses'  => $this->courseService->getCourses($request->query('search')),
            'stats'    => $this->courseService->getCourseStats(),
            'branches' => $this->branchService->getAllBranches(),
        ]);
    }

    public function courseStore(StoreCourseRequest $request)
    {
        $course = $this->courseService->createCourse($request->validated());
        return redirect()->back()->with('success', "Course {$course->name} created successfully.");
    }

    public function courseUpdate(Request $request, int $id)
    {
        $validated = $request->validate([
            'name'           => 'sometimes|required|string|max:150',
            'code'           => 'sometimes|required|string|max:50|unique:courses,code,' . $id,
            'branch_id'      => 'nullable|exists:branches,id',
            'duration_weeks' => 'nullable|integer|min:1',
            'total_fee'      => 'nullable|numeric|min:0',
            'description'    => 'nullable|string',
            'is_active'      => 'nullable|boolean',
        ]);

        $course = $this->courseService->updateCourse($id, $validated);
        return redirect()->back()->with('success', "Course {$course->name} updated successfully.");
    }

    public function courseDelete(int $id)
    {
        $this->courseService->deleteCourse($id);
        return redirect()->back()->with('success', 'Course deleted successfully.');
    }

    public function batchStore(Request $request)
    {
        $validated = $request->validate([
            'course_id'  => 'required|exists:courses,id',
            'branch_id'  => 'nullable|exists:branches,id',
            'name'       => 'required|string|max:150',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date',
            'status'     => 'nullable|in:upcoming,active,completed,cancelled',
            'max_seats'  => 'nullable|integer|min:1',
        ]);

        $batch = $this->courseService->createBatch($validated);
        return redirect()->back()->with('success', "Batch {$batch->name} created successfully.");
    }

    public function courseShow($id)
    {
        return Inertia::render('Admin/Courses/Show', ['id' => $id]);
    }

    public function fees(Request $request)
    {
        return Inertia::render('Admin/Fees', [
            'invoices' => $this->feeService->getFeeInvoices($request->query('status')),
            'stats'    => $this->feeService->getFeeStats(),
            'payments' => $this->feeService->getRecentPayments(5),
        ]);
    }

    public function reports()
    {
        return Inertia::render('Admin/Reports', [
            'quickReports' => $this->dashboardService->getQuickReports(),
            'overview'     => $this->dashboardService->getOverviewStats(),
        ]);
    }

    public function audit()
    {
        return Inertia::render('Admin/Audit', [
            'logs' => $this->auditService->getPaginatedAuditLogs(20),
        ]);
    }

    public function settings()
    {
        return Inertia::render('Admin/Settings');
    }

    // ─── BRANCHES ────────────────────────────────────────────────────────────
    public function branches(Request $request)
    {
        return Inertia::render('Admin/Branches/Index', [
            'branches' => $this->branchService->getPaginatedBranches($request->query('search')),
            'stats'    => $this->branchService->getBranchStats(),
        ]);
    }

    public function branchStore(StoreBranchRequest $request)
    {
        $branch = $this->branchService->createBranch($request->validated());
        return redirect()->back()->with('success', "Branch {$branch->name} created successfully.");
    }

    public function branchUpdate(Request $request, int $id)
    {
        $validated = $request->validate([
            'name'         => 'sometimes|required|string|max:150',
            'code'         => 'sometimes|required|string|max:20|unique:branches,code,' . $id,
            'city'         => 'nullable|string|max:100',
            'state'        => 'nullable|string|max:100',
            'address'      => 'nullable|string',
            'phone'        => 'nullable|string|max:20',
            'email'        => 'nullable|email|max:150',
            'manager_name' => 'nullable|string|max:150',
            'is_active'    => 'nullable|boolean',
        ]);

        $branch = $this->branchService->updateBranch($id, $validated);
        return redirect()->back()->with('success', "Branch {$branch->name} updated successfully.");
    }

    public function branchDelete(int $id)
    {
        $this->branchService->deleteBranch($id);
        return redirect()->back()->with('success', 'Branch deleted successfully.');
    }

    public function branchRevenue()  { return Inertia::render('Admin/Branches/Revenue'); }
    public function branchSettings() { return Inertia::render('Admin/Branches/Settings'); }

    // ─── ADMISSION & CRM ─────────────────────────────────────────────────────
    public function crmLeads(Request $request)
    {
        $search   = $request->query('search');
        $status   = $request->query('status');
        $courseId = $request->query('course_id');
        $branchId = $request->query('branch_id');

        return Inertia::render('Admin/Crm/Leads', [
            'leads'     => $this->crmLeadService->getPaginatedLeads($search, $status, $courseId, $branchId),
            'stats'     => $this->crmLeadService->getLeadStats(),
            'courses'   => $this->courseService->getCourses(),
            'branches'  => $this->branchService->getAllBranches(),
            'search'    => $search,
            'status'    => $status,
            'courseId'  => $courseId,
        ]);
    }

    public function crmLeadStore(StoreLeadRequest $request)
    {
        $lead = $this->crmLeadService->createLead($request->validated(), $request->user()->id);
        return redirect()->back()->with('success', "Lead {$lead->name} created successfully.");
    }

    public function crmLeadUpdate(UpdateLeadRequest $request, int $id)
    {
        $lead = $this->crmLeadService->updateLead($id, $request->validated());
        return redirect()->back()->with('success', "Lead {$lead->name} updated successfully.");
    }

    public function crmLeadDelete(int $id)
    {
        $this->crmLeadService->deleteLead($id);
        return redirect()->back()->with('success', 'Lead deleted successfully.');
    }

    public function crmLeadConvert(Request $request, int $id)
    {
        $validated = $request->validate([
            'branch_id'      => 'nullable|exists:branches,id',
            'course_id'      => 'nullable|exists:courses,id',
            'batch_id'       => 'nullable|exists:batches,id',
            'password'       => 'nullable|string|min:6',
            'dob'            => 'nullable|date',
            'gender'         => 'nullable|in:male,female,other',
            'city'           => 'nullable|string|max:100',
            'guardian_name'  => 'nullable|string|max:150',
            'guardian_phone' => 'nullable|string|max:20',
        ]);

        $profile = $this->crmLeadService->convertLeadToStudent($id, $validated);
        return redirect()->back()->with('success', "Lead converted successfully to Student Student ID: {$profile->student_id}.");
    }

    public function crmLeadFollowupStore(StoreFollowupRequest $request)
    {
        $followup = $this->crmFollowupService->addFollowup($request->validated(), $request->user()->id);
        return redirect()->back()->with('success', 'Follow-up recorded successfully.');
    }

    public function crmFollowup(Request $request)
    {
        return Inertia::render('Admin/Crm/Followup', [
            'followups' => $this->crmFollowupService->getPendingFollowups($request->query('branch_id')),
            'stats'     => $this->crmLeadService->getLeadStats(),
            'leads'     => $this->crmLeadService->getPaginatedLeads(perPage: 100),
        ]);
    }

    public function crmRegistration(Request $request)
    {
        return Inertia::render('Admin/Crm/Registration', [
            'convertedLeads' => $this->crmLeadService->getPaginatedLeads(status: 'converted'),
            'courses'        => $this->courseService->getCourses(),
            'batches'        => $this->courseService->getBatchesList(),
            'branches'       => $this->branchService->getAllBranches(),
        ]);
    }

    public function crmDocuments()
    {
        return Inertia::render('Admin/Crm/Documents', [
            'convertedLeads' => $this->crmLeadService->getPaginatedLeads(status: 'converted'),
            'branches'       => $this->branchService->getAllBranches(),
        ]);
    }

    public function crmStatus()
    {
        return Inertia::render('Admin/Crm/Status', [
            'groupedLeads' => $this->crmLeadService->getLeadsGroupedByStatus(),
            'stats'        => $this->crmLeadService->getLeadStats(),
        ]);
    }

    // ─── STUDENT MANAGEMENT ──────────────────────────────────────────────────
    public function studentProfile()    { return Inertia::render('Admin/Students/Profile'); }
    public function studentBatch()      { return Inertia::render('Admin/Students/BatchAllocation'); }
    public function studentAttendance() { return Inertia::render('Admin/Students/AttendanceReport'); }
    public function studentProgress()   { return Inertia::render('Admin/Students/Progress'); }
    public function studentCerts()      { return Inertia::render('Admin/Students/Certificates'); }
    public function studentDocs()       { return Inertia::render('Admin/Students/Documents'); }

    // ─── STAFF MANAGEMENT ────────────────────────────────────────────────────
    public function staffProfile()     { return Inertia::render('Admin/Staff/Profile'); }
    public function staffQR()          { return Inertia::render('Admin/Staff/QrAttendance'); }
    public function staffLeave()       { return Inertia::render('Admin/Staff/Leave'); }
    public function staffPerformance() { return Inertia::render('Admin/Staff/Performance'); }

    // ─── COURSE & BATCH ──────────────────────────────────────────────────────
    public function courseBatches()        { return Inertia::render('Admin/Courses/Batches'); }
    public function courseTimetable()      { return Inertia::render('Admin/Courses/Timetable'); }
    public function courseTeacherAlloc()   { return Inertia::render('Admin/Courses/TeacherAllocation'); }

    // ─── FEE MANAGEMENT ──────────────────────────────────────────────────────
    public function feePending()   { return Inertia::render('Admin/Fees/Pending'); }
    public function feeDiscounts() { return Inertia::render('Admin/Fees/Discounts'); }
    public function feeReceipts()  { return Inertia::render('Admin/Fees/Receipts'); }
    public function feeOnline()    { return Inertia::render('Admin/Fees/OnlinePayments'); }

    // ─── ATTENDANCE ──────────────────────────────────────────────────────────
    public function attendanceStudent() { return Inertia::render('Admin/Attendance/Student'); }
    public function attendanceStaff()   { return Inertia::render('Admin/Attendance/Staff'); }
    public function attendanceReports() { return Inertia::render('Admin/Attendance/Reports'); }

    // ─── LMS ─────────────────────────────────────────────────────────────────
    public function lmsModules()     { return Inertia::render('Admin/Lms/Modules'); }
    public function lmsMaterials()   { return Inertia::render('Admin/Lms/Materials'); }
    public function lmsAssignments() { return Inertia::render('Admin/Lms/Assignments'); }
    public function lmsQuizzes()     { return Inertia::render('Admin/Lms/Quizzes'); }
    public function lmsProgress()    { return Inertia::render('Admin/Lms/Progress'); }

    // ─── PLACEMENT ───────────────────────────────────────────────────────────
    public function placementResume()      { return Inertia::render('Admin/Placement/Resume'); }
    public function placementInterviews()  { return Inertia::render('Admin/Placement/Interviews'); }
    public function placementStatus()      { return Inertia::render('Admin/Placement/Status'); }
    public function placementCompanies()   { return Inertia::render('Admin/Placement/Companies'); }
}
