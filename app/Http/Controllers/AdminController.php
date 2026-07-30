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
        return view('admin.dashboard', [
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

        return view('admin.users', [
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
        return view('admin.teachers', [
            'teachers' => $this->userService->getTeachersList($request->query('search')),
        ]);
    }

    public function students(Request $request)
    {
        return view('admin.students', [
            'students' => $this->userService->getStudentsList($request->query('search')),
        ]);
    }

    public function courses(Request $request)
    {
        return view('admin.courses', [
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
        return view('admin.courses.show', ['id' => $id]);
    }

    public function fees(Request $request)
    {
        return view('admin.fees', [
            'invoices' => $this->feeService->getFeeInvoices($request->query('status')),
            'stats'    => $this->feeService->getFeeStats(),
            'payments' => $this->feeService->getRecentPayments(5),
        ]);
    }

    public function reports()
    {
        return view('admin.reports', [
            'quickReports' => $this->dashboardService->getQuickReports(),
            'overview'     => $this->dashboardService->getOverviewStats(),
        ]);
    }

    public function audit()
    {
        return view('admin.audit', [
            'logs' => $this->auditService->getPaginatedAuditLogs(20),
        ]);
    }

    public function settings()
    {
        return view('admin.settings');
    }

    // ─── BRANCHES ────────────────────────────────────────────────────────────
    public function branches(Request $request)
    {
        return view('admin.branches.index', [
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

    public function branchRevenue()  { return view('admin.branches.revenue'); }
    public function branchSettings() { return view('admin.branches.settings'); }

    // ─── ADMISSION & CRM ─────────────────────────────────────────────────────
    public function crmLeads(Request $request)
    {
        $search   = $request->query('search');
        $status   = $request->query('status');
        $courseId = $request->query('course_id');
        $branchId = $request->query('branch_id');

        return view('admin.crm.leads', [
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
        return view('admin.crm.followup', [
            'followups' => $this->crmFollowupService->getPendingFollowups($request->query('branch_id')),
            'stats'     => $this->crmLeadService->getLeadStats(),
            'leads'     => $this->crmLeadService->getPaginatedLeads(perPage: 100),
        ]);
    }

    public function crmRegistration(Request $request)
    {
        return view('admin.crm.registration', [
            'convertedLeads' => $this->crmLeadService->getPaginatedLeads(status: 'converted'),
            'courses'        => $this->courseService->getCourses(),
            'batches'        => $this->courseService->getBatchesList(),
            'branches'       => $this->branchService->getAllBranches(),
        ]);
    }

    public function crmDocuments()
    {
        return view('admin.crm.documents', [
            'convertedLeads' => $this->crmLeadService->getPaginatedLeads(status: 'converted'),
            'branches'       => $this->branchService->getAllBranches(),
        ]);
    }

    public function crmStatus()
    {
        return view('admin.crm.status', [
            'groupedLeads' => $this->crmLeadService->getLeadsGroupedByStatus(),
            'stats'        => $this->crmLeadService->getLeadStats(),
        ]);
    }

    // ─── STUDENT MANAGEMENT ──────────────────────────────────────────────────
    public function studentProfile()    { return view('admin.students.profile'); }
    public function studentBatch()      { return view('admin.students.batch-allocation'); }
    public function studentAttendance() { return view('admin.students.attendance-report'); }
    public function studentProgress()   { return view('admin.students.progress'); }
    public function studentCerts()      { return view('admin.students.certificates'); }
    public function studentDocs()       { return view('admin.students.documents'); }

    // ─── STAFF MANAGEMENT ────────────────────────────────────────────────────
    public function staffProfile()     { return view('admin.staff.profile'); }
    public function staffQR()          { return view('admin.staff.qr-attendance'); }
    public function staffLeave()       { return view('admin.staff.leave'); }
    public function staffPerformance() { return view('admin.staff.performance'); }

    // ─── COURSE & BATCH ──────────────────────────────────────────────────────
    public function courseBatches()        { return view('admin.courses.batches'); }
    public function courseTimetable()      { return view('admin.courses.timetable'); }
    public function courseTeacherAlloc()   { return view('admin.courses.teacher-allocation'); }

    // ─── FEE MANAGEMENT ──────────────────────────────────────────────────────
    public function feePending()   { return view('admin.fees.pending'); }
    public function feeDiscounts() { return view('admin.fees.discounts'); }
    public function feeReceipts()  { return view('admin.fees.receipts'); }
    public function feeOnline()    { return view('admin.fees.online-payments'); }

    // ─── ATTENDANCE ──────────────────────────────────────────────────────────
    public function attendanceStudent() { return view('admin.attendance.student'); }
    public function attendanceStaff()   { return view('admin.attendance.staff'); }
    public function attendanceReports() { return view('admin.attendance.reports'); }

    // ─── LMS ─────────────────────────────────────────────────────────────────
    public function lmsModules()     { return view('admin.lms.modules'); }
    public function lmsMaterials()   { return view('admin.lms.materials'); }
    public function lmsAssignments() { return view('admin.lms.assignments'); }
    public function lmsQuizzes()     { return view('admin.lms.quizzes'); }
    public function lmsProgress()    { return view('admin.lms.progress'); }

    // ─── PLACEMENT ───────────────────────────────────────────────────────────
    public function placementResume()      { return view('admin.placement.resume'); }
    public function placementInterviews()  { return view('admin.placement.interviews'); }
    public function placementStatus()      { return view('admin.placement.status'); }
    public function placementCompanies()   { return view('admin.placement.companies'); }
}
