<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class StudentController extends Controller
{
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
}
