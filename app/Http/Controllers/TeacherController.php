<?php

namespace App\Http\Controllers;

class TeacherController extends Controller
{
    public function dashboard()              { return view('teacher.dashboard'); }
    public function grading()               { return view('teacher.grading'); }
    public function assignments()           { return view('teacher.assignments'); }

    // Class Management
    public function classBatches()          { return view('teacher.class-management.batch-wise-classes'); }
    public function classSchedule()         { return view('teacher.class-management.class-schedule'); }
    public function startClass()            { return view('teacher.class-management.start-class'); }

    // Attendance Management
    public function studentAttendance()         { return view('teacher.attendance.student-attendance'); }
    public function studentAttendanceReport()   { return view('teacher.attendance.student-attendance-report'); }
    public function teacherCheckin()            { return view('teacher.attendance.teacher-qr-checkin'); }
    public function teacherCheckout()           { return view('teacher.attendance.teacher-qr-checkout'); }

    // Assignment Management
    public function viewSubmissions()       { return view('teacher.assignments.view-submissions'); }

    // Student Progress
    public function marksEntry()            { return view('teacher.progress.marks-entry'); }
    public function remarks()               { return view('teacher.progress.remarks'); }
    public function progressTracking()      { return view('teacher.progress.progress-tracking'); }

    // Test & Assessment
    public function createTest()            { return view('teacher.tests.create-test'); }
    public function manageResults()         { return view('teacher.tests.manage-results'); }
}
