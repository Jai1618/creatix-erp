<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function dashboard()     { return Inertia::render('Staff/Dashboard'); }
    public function attendance()    { return Inertia::render('Staff/Attendance'); }
    public function attendanceQr()  { return Inertia::render('Staff/QrAttendance'); }
    public function schedule()      { return Inertia::render('Staff/Schedule'); }
    public function leave()         { return Inertia::render('Staff/Leave'); }
    public function tasks()         { return Inertia::render('Staff/Tasks'); }
    public function performance()   { return Inertia::render('Staff/Performance'); }
    public function materials()     { return Inertia::render('Staff/Materials'); }
    public function notifications() { return Inertia::render('Staff/Notifications'); }
    public function profile()       { return Inertia::render('Staff/Profile'); }
}

