<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Services\Student\LmsService;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    private LmsService $lms;

    public function __construct()
    {
        $this->lms = new LmsService();
    }

    public function dashboard()   { return Inertia::render('Student/Dashboard'); }

    // Profile
    public function profile()     { return Inertia::render('Student/Profile'); }

    // Attendance
    public function attendance()           { return Inertia::render('Student/Attendance/Index'); }
    public function attendanceRecord()     { return Inertia::render('Student/Attendance/Record'); }
    public function attendancePercentage() { return Inertia::render('Student/Attendance/Percentage'); }

    // Course Progress
    public function progress()          { return Inertia::render('Student/Progress/Index'); }
    public function progressCompleted() { return Inertia::render('Student/Progress/Completed'); }
    public function progressOverall()   { return Inertia::render('Student/Progress/Overall'); }

    // Classes
    public function todayClasses() { return Inertia::render('Student/Classes/Today'); }

    // Assignments
    public function assignments()       { return Inertia::render('Student/Assignments/Index'); }
    public function assignmentsSubmit() { return Inertia::render('Student/Assignments/Submit'); }

    // Fees
    public function fees()        { return Inertia::render('Student/Fees/Index'); }
    public function feesHistory() { return Inertia::render('Student/Fees/History'); }
    public function feesPay()     { return Inertia::render('Student/Fees/Pay'); }

    // Notifications
    public function notifications() { return Inertia::render('Student/Notifications'); }

    // Certificates
    public function certificates() { return Inertia::render('Student/Certificates'); }

    // ─── LMS ──────────────────────────────────────────────────────────────────

    /** Course listing page */
    public function lmsCourses()
    {
        $studentId = auth()->id() ?? 1;
        return Inertia::render('Student/Lms/Index', [
            'courses' => $this->lms->getAllCourses($studentId),
        ]);
    }

    /** Course detail with full module/lesson/quiz tree */
    public function lmsCourseDetail(string $courseId)
    {
        $studentId = auth()->id() ?? 1;
        $course = $this->lms->getCourseById($courseId, $studentId);

        if (!$course) abort(404);

        return Inertia::render('Student/Lms/Show', [
            'course' => $course,
        ]);
    }

    /** Single lesson viewer */
    public function lmsLearn(string $courseId, string $lessonId)
    {
        $studentId = auth()->id() ?? 1;
        $data = $this->lms->getLessonById($courseId, $lessonId, $studentId);

        if (!$data) abort(404);

        return Inertia::render('Student/Lms/Learn', $data);
    }

    /** Quiz page for a module */
    public function lmsQuiz(string $courseId, string $moduleId)
    {
        $studentId = auth()->id() ?? 1;
        $data = $this->lms->getQuizByModuleId($courseId, $moduleId, $studentId);

        if (!$data) abort(404);

        return Inertia::render('Student/Lms/Quiz', $data);
    }

    /** Mark lesson complete (POST) */
    public function lmsLessonComplete(Request $request, string $courseId, string $lessonId)
    {
        $studentId = auth()->id() ?? 1;
        $result = $this->lms->markLessonComplete($courseId, $lessonId, $studentId);

        return response()->json($result);
    }

    /** Submit quiz answers (POST) */
    public function lmsQuizSubmit(Request $request, string $courseId, string $moduleId)
    {
        $studentId = auth()->id() ?? 1;
        $answers   = $request->input('answers', []);
        $result    = $this->lms->submitQuiz($courseId, $moduleId, $studentId, $answers);

        return response()->json($result);
    }
}
