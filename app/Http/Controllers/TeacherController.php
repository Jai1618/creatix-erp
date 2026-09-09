<?php

namespace App\Http\Controllers;

use App\Contracts\Teacher\TeacherDashboardServiceInterface;
use App\Contracts\Teacher\TeacherClassServiceInterface;
use App\Contracts\Teacher\TeacherAttendanceServiceInterface;
use App\Contracts\Teacher\TeacherAssignmentServiceInterface;
use App\Contracts\Teacher\TeacherProgressServiceInterface;
use App\Contracts\Teacher\TeacherTestServiceInterface;
use App\Contracts\Teacher\TeacherGradingServiceInterface;

use Illuminate\Http\Request;
use Inertia\Inertia;

/**
 * TeacherController — Orchestrates the Teacher Portal.
 * SOLID Architecture:
 * - SRP: Handles HTTP request/response flow for the Teacher portal.
 * - DIP: Injects and depends on Service Interfaces.
 */
class TeacherController extends Controller
{
    public function __construct(
        private readonly TeacherDashboardServiceInterface  $dashboardService,
        private readonly TeacherClassServiceInterface      $classService,
        private readonly TeacherAttendanceServiceInterface $attendanceService,
        private readonly TeacherAssignmentServiceInterface $assignmentService,
        private readonly TeacherProgressServiceInterface   $progressService,
        private readonly TeacherTestServiceInterface       $testService,
        private readonly TeacherGradingServiceInterface    $gradingService,
    ) {}

    // ─── DASHBOARD ──────────────────────────────────────────────────────────
    public function dashboard(Request $request)
    {
        $data = $this->dashboardService->getDashboardData($request->user());
        return Inertia::render('Teacher/Dashboard', $data);
    }

    // ─── CLASS MANAGEMENT ───────────────────────────────────────────────────
    public function classBatches(Request $request)
    {
        $data = $this->classService->getBatchesData($request->user());
        return Inertia::render('Teacher/Classes/Batches', $data);
    }

    public function classSchedule(Request $request)
    {
        $data = $this->classService->getScheduleData($request->user());
        return Inertia::render('Teacher/Classes/Schedule', $data);
    }

    public function startClass(Request $request)
    {
        $data = $this->classService->getStartClassData($request->user());
        return Inertia::render('Teacher/Classes/StartClass', $data);
    }

    public function endClassSession(Request $request)
    {
        $result = $this->classService->endClassSession($request->user(), $request->all());
        return back()->with('success', $result['message']);
    }

    // ─── ATTENDANCE MANAGEMENT ──────────────────────────────────────────────
    public function studentAttendance(Request $request)
    {
        $data = $this->attendanceService->getStudentAttendanceData($request->user());
        return Inertia::render('Teacher/Attendance/Student', $data);
    }

    public function saveStudentAttendance(Request $request)
    {
        $result = $this->attendanceService->saveStudentAttendance($request->user(), $request->all());
        return back()->with('success', $result['message']);
    }

    public function studentAttendanceReport(Request $request)
    {
        $data = $this->attendanceService->getStudentReportData(
            $request->user(),
            $request->query('batch'),
            $request->query('dateRange')
        );
        return Inertia::render('Teacher/Attendance/StudentReport', $data);
    }

    public function teacherCheckin(Request $request)
    {
        $data = $this->attendanceService->getTeacherCheckinData($request->user());
        return Inertia::render('Teacher/Attendance/Checkin', $data);
    }

    public function recordTeacherCheckin(Request $request)
    {
        $result = $this->attendanceService->recordTeacherCheckin($request->user(), $request->input('token'));
        return back()->with('success', $result['message']);
    }

    public function teacherCheckout(Request $request)
    {
        $data = $this->attendanceService->getTeacherCheckoutData($request->user());
        return Inertia::render('Teacher/Attendance/Checkout', $data);
    }

    public function recordTeacherCheckout(Request $request)
    {
        $result = $this->attendanceService->recordTeacherCheckout($request->user(), $request->all());
        return back()->with('success', $result['message']);
    }

    // ─── ASSIGNMENT MANAGEMENT ──────────────────────────────────────────────
    public function assignments(Request $request)
    {
        $data = $this->assignmentService->getAssignmentsData($request->user(), $request->query('filter'));
        return Inertia::render('Teacher/Assignments', $data);
    }

    public function storeAssignment(Request $request)
    {
        $result = $this->assignmentService->storeAssignment($request->user(), $request->all());
        return back()->with('success', $result['message']);
    }

    public function deleteAssignment(Request $request, int $id)
    {
        $this->assignmentService->deleteAssignment($request->user(), $id);
        return back()->with('success', 'Assignment deleted successfully.');
    }

    public function viewSubmissions(Request $request)
    {
        $data = $this->assignmentService->getSubmissionsData($request->user(), $request->query('id'));
        return Inertia::render('Teacher/Assignments/Submissions', $data);
    }

    public function gradeSubmission(Request $request, int $submissionId)
    {
        $result = $this->assignmentService->gradeSubmission($request->user(), $submissionId, $request->all());
        return back()->with('success', $result['message']);
    }

    // ─── STUDENT PROGRESS & MARKS ───────────────────────────────────────────
    public function marksEntry(Request $request)
    {
        $data = $this->progressService->getMarksEntryData(
            $request->user(),
            $request->query('batch'),
            $request->query('exam')
        );
        return Inertia::render('Teacher/Progress/MarksEntry', $data);
    }

    public function saveMarks(Request $request)
    {
        $result = $this->progressService->saveMarks($request->user(), $request->all());
        return back()->with('success', $result['message']);
    }

    public function remarks(Request $request)
    {
        $data = $this->progressService->getRemarksData($request->user(), $request->query('batch'));
        return Inertia::render('Teacher/Progress/Remarks', $data);
    }

    public function saveRemark(Request $request)
    {
        $result = $this->progressService->saveRemark($request->user(), $request->all());
        return back()->with('success', $result['message']);
    }

    public function progressTracking(Request $request)
    {
        $data = $this->progressService->getTrackingData($request->user(), $request->query('batch'));
        return Inertia::render('Teacher/Progress/Tracking', $data);
    }

    // ─── TEST & ASSESSMENT ──────────────────────────────────────────────────
    public function createTest(Request $request)
    {
        $data = $this->testService->getCreateTestData($request->user());
        return Inertia::render('Teacher/Tests/Create', $data);
    }

    public function storeTest(Request $request)
    {
        $result = $this->testService->storeTest($request->user(), $request->all());
        return back()->with('success', $result['message']);
    }

    public function manageResults(Request $request)
    {
        $data = $this->testService->getResultsData($request->user(), $request->query('testId'));
        return Inertia::render('Teacher/Tests/Results', $data);
    }

    public function togglePublishResults(Request $request, int $testId)
    {
        $result = $this->testService->togglePublishResults($request->user(), $testId);
        return back()->with('success', $result['message']);
    }

    // ─── GRADE BOOK ─────────────────────────────────────────────────────────
    public function grading(Request $request)
    {
        $data = $this->gradingService->getGradingData($request->user(), $request->query('batch'));
        return Inertia::render('Teacher/Grading', $data);
    }

    public function updateGradeRecord(Request $request, int $studentId)
    {
        $result = $this->gradingService->updateGradeRecord($request->user(), $studentId, $request->all());
        return back()->with('success', $result['message']);
    }
}
