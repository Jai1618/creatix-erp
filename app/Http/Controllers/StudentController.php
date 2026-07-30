<?php

namespace App\Http\Controllers;

class StudentController extends Controller
{
    public function dashboard()   { return view('student.dashboard'); }

    // Profile
    public function profile()     { return view('student.profile.index', ['active' => 'profile']); }

    // Attendance
    public function attendance()           { return view('student.attendance.index',      ['active' => 'attendance']); }
    public function attendanceRecord()     { return view('student.attendance.record',     ['active' => 'attendance.record']); }
    public function attendancePercentage() { return view('student.attendance.percentage', ['active' => 'attendance.percentage']); }

    // Course Progress
    public function progress()          { return view('student.progress.index',             ['active' => 'progress']); }
    public function progressCompleted() { return view('student.progress.completed-modules', ['active' => 'progress.completed']); }
    public function progressOverall()   { return view('student.progress.overall',            ['active' => 'progress.overall']); }

    // Classes
    public function todayClasses() { return view('student.classes.today', ['active' => 'classes.today']); }

    // Assignments
    public function assignments()       { return view('student.assignments.index',  ['active' => 'assignments']); }
    public function assignmentsSubmit() { return view('student.assignments.submit', ['active' => 'assignments.submit']); }

    // Fees
    public function fees()        { return view('student.fees.index',   ['active' => 'fees']); }
    public function feesHistory() { return view('student.fees.history', ['active' => 'fees.history']); }
    public function feesPay()     { return view('student.fees.pay',     ['active' => 'fees.pay']); }

    // Notifications
    public function notifications() { return view('student.notifications.index', ['active' => 'notifications']); }

    // Certificates
    public function certificates() { return view('student.certificates.index', ['active' => 'certificates']); }
}
