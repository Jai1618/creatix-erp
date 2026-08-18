<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class TeacherController extends Controller
{
    public function dashboard()              { return Inertia::render('Teacher/Dashboard'); }
    public function grading()               { return Inertia::render('Teacher/Grading'); }
    public function assignments()           { return Inertia::render('Teacher/Assignments'); }

    // Class Management
    public function classBatches()          { return Inertia::render('Teacher/Classes/Batches'); }
    public function classSchedule()         { return Inertia::render('Teacher/Classes/Schedule'); }
    public function startClass()            { return Inertia::render('Teacher/Classes/StartClass'); }

    // Attendance Management
    public function studentAttendance()         { return Inertia::render('Teacher/Attendance/Student'); }
    public function studentAttendanceReport()   { return Inertia::render('Teacher/Attendance/StudentReport'); }
    public function teacherCheckin()            { return Inertia::render('Teacher/Attendance/Checkin'); }
    public function teacherCheckout()           { return Inertia::render('Teacher/Attendance/Checkout'); }

    // Assignment Management
    public function viewSubmissions()       { return Inertia::render('Teacher/Assignments/Submissions'); }

    // Student Progress
    public function marksEntry()            { return Inertia::render('Teacher/Progress/MarksEntry'); }
    public function remarks()               { return Inertia::render('Teacher/Progress/Remarks'); }
    public function progressTracking()      { return Inertia::render('Teacher/Progress/Tracking'); }

    // Test & Assessment
    public function createTest()            { return Inertia::render('Teacher/Tests/Create'); }
    public function manageResults()         { return Inertia::render('Teacher/Tests/Results'); }
}
