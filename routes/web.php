<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ReceptionistController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\SharedController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Onboarding\OnboardingController;

/*
|--------------------------------------------------------------------------
| Creatix ERP – Web Routes
| Auth-protected, role-separated, middleware-guarded
|--------------------------------------------------------------------------
*/

// ─── PUBLIC / GUEST ROUTES ────────────────────────────────────────────────
Route::middleware(['guest'])->group(function () {
    Route::get('/',       [PublicController::class, 'home'])->name('home');
    Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

// ─── OTP / VERIFY ─────────────────────────────────────────────────────────
Route::get('/verify',       [OtpController::class, 'showVerifyForm'])->name('verify');
Route::post('/verify',      [OtpController::class, 'verify'])->name('verify.post');
Route::post('/otp/send',    [OtpController::class, 'sendOtp'])->name('otp.send');

// ─── LOGOUT ───────────────────────────────────────────────────────────────
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ─── ONBOARDING (All Roles) ───────────────────────────────────────────────
Route::middleware(['auth'])->prefix('onboarding')->name('onboarding.')->group(function () {
    foreach (['admin', 'teacher', 'student', 'staff', 'sales', 'receptionist'] as $role) {
        Route::middleware("role:{$role}")->prefix($role)->name("{$role}.")->group(function () use ($role) {
            Route::get('/step/{step}',  [OnboardingController::class, 'show'])->name('step');
            Route::post('/step/{step}', [OnboardingController::class, 'save'])->name('step.save');
        });
    }
});

// ─── ADMIN ROUTES ─────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin', 'onboarded', 'audit'])
     ->prefix('admin')->name('admin.')->group(function () {

    // Core
    Route::get('/',            [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users',       [AdminController::class, 'users'])->name('users');
    Route::post('/users',      [AdminController::class, 'userStore'])->name('users.store');
    Route::put('/users/{id}',  [AdminController::class, 'userUpdate'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'userDelete'])->name('users.delete');
    Route::patch('/users/{id}/toggle-status', [AdminController::class, 'userToggleStatus'])->name('users.toggle-status');

    Route::get('/teachers',    [AdminController::class, 'teachers'])->name('teachers');
    Route::get('/students',    [AdminController::class, 'students'])->name('students');
    Route::post('/students/register', [App\Http\Controllers\StudentRegistrationController::class, 'store'])->name('students.register');
    
    Route::get('/courses',      [AdminController::class, 'courses'])->name('courses');
    Route::post('/courses',     [AdminController::class, 'courseStore'])->name('courses.store');
    Route::put('/courses/{id}', [AdminController::class, 'courseUpdate'])->name('courses.update');
    Route::delete('/courses/{id}', [AdminController::class, 'courseDelete'])->name('courses.delete');
    Route::get('/courses/{id}', [AdminController::class, 'courseShow'])->name('courses.show')->where('id', '[0-9]+');

    Route::post('/batches',      [AdminController::class, 'batchStore'])->name('batches.store');

    Route::get('/fees',        [AdminController::class, 'fees'])->name('fees');
    Route::get('/reports',     [AdminController::class, 'reports'])->name('reports');
    Route::get('/audit',       [AdminController::class, 'audit'])->name('audit');
    Route::get('/settings',    [AdminController::class, 'settings'])->name('settings');

    // Branches
    Route::prefix('branches')->name('branches.')->group(function () {
        Route::get('/',         [AdminController::class, 'branches'])->name('index');
        Route::post('/',        [AdminController::class, 'branchStore'])->name('store');
        Route::put('/{id}',     [AdminController::class, 'branchUpdate'])->name('update');
        Route::delete('/{id}',  [AdminController::class, 'branchDelete'])->name('delete');
        Route::get('/revenue',  [AdminController::class, 'branchRevenue'])->name('revenue');
        Route::get('/settings', [AdminController::class, 'branchSettings'])->name('settings');
    });

    // Admission & CRM
    Route::prefix('crm')->name('crm.')->group(function () {
        Route::get('/leads',              [AdminController::class, 'crmLeads'])->name('leads');
        Route::post('/leads',             [AdminController::class, 'crmLeadStore'])->name('leads.store');
        Route::put('/leads/{id}',         [AdminController::class, 'crmLeadUpdate'])->name('leads.update');
        Route::delete('/leads/{id}',      [AdminController::class, 'crmLeadDelete'])->name('leads.delete');
        Route::post('/leads/{id}/convert',[AdminController::class, 'crmLeadConvert'])->name('leads.convert');
        Route::post('/followup',          [AdminController::class, 'crmLeadFollowupStore'])->name('followup.store');

        Route::get('/followup',           [AdminController::class, 'crmFollowup'])->name('followup');
        Route::get('/registration',       [AdminController::class, 'crmRegistration'])->name('registration');
        Route::get('/documents',          [AdminController::class, 'crmDocuments'])->name('documents');
        Route::get('/status',             [AdminController::class, 'crmStatus'])->name('status');
    });

    // Student Management
    Route::prefix('students')->name('students.')->group(function () {
        Route::get('/profile',      [AdminController::class, 'studentProfile'])->name('profile');
        Route::get('/batch',        [AdminController::class, 'studentBatch'])->name('batch');
        Route::get('/attendance',   [AdminController::class, 'studentAttendance'])->name('attendance');
        Route::get('/progress',     [AdminController::class, 'studentProgress'])->name('progress');
        Route::get('/certificates', [AdminController::class, 'studentCerts'])->name('certificates');
        Route::get('/documents',    [AdminController::class, 'studentDocs'])->name('documents');
    });

    // Staff Management
    Route::prefix('staff')->name('staff.')->group(function () {
        Route::get('/profile',     [AdminController::class, 'staffProfile'])->name('profile');
        Route::get('/qr',          [AdminController::class, 'staffQR'])->name('qr');
        Route::get('/leave',       [AdminController::class, 'staffLeave'])->name('leave');
        Route::get('/performance', [AdminController::class, 'staffPerformance'])->name('performance');
    });

    // Course & Batch Management
    Route::prefix('courses')->name('courses.')->group(function () {
        Route::get('/batches',            [AdminController::class, 'courseBatches'])->name('batches');
        Route::get('/timetable',          [AdminController::class, 'courseTimetable'])->name('timetable');
        Route::get('/teacher-allocation', [AdminController::class, 'courseTeacherAlloc'])->name('teacher-allocation');
    });

    // Fee Management
    Route::prefix('fees')->name('fees.')->group(function () {
        Route::get('/pending',   [AdminController::class, 'feePending'])->name('pending');
        Route::get('/discounts', [AdminController::class, 'feeDiscounts'])->name('discounts');
        Route::get('/receipts',  [AdminController::class, 'feeReceipts'])->name('receipts');
        Route::get('/online',    [AdminController::class, 'feeOnline'])->name('online');
    });

    // Attendance Management
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/student', [AdminController::class, 'attendanceStudent'])->name('student');
        Route::get('/staff',   [AdminController::class, 'attendanceStaff'])->name('staff');
        Route::get('/reports', [AdminController::class, 'attendanceReports'])->name('reports');
    });

    // LMS
    Route::prefix('lms')->name('lms.')->group(function () {
        Route::get('/modules',     [AdminController::class, 'lmsModules'])->name('modules');
        Route::get('/materials',   [AdminController::class, 'lmsMaterials'])->name('materials');
        Route::get('/assignments', [AdminController::class, 'lmsAssignments'])->name('assignments');
        Route::get('/quizzes',     [AdminController::class, 'lmsQuizzes'])->name('quizzes');
        Route::get('/progress',    [AdminController::class, 'lmsProgress'])->name('progress');
    });

    // Placement Management
    Route::prefix('placement')->name('placement.')->group(function () {
        Route::get('/resume',     [AdminController::class, 'placementResume'])->name('resume');
        Route::get('/interviews', [AdminController::class, 'placementInterviews'])->name('interviews');
        Route::get('/status',     [AdminController::class, 'placementStatus'])->name('status');
        Route::get('/companies',  [AdminController::class, 'placementCompanies'])->name('companies');
    });
});

// ─── TEACHER ROUTES ───────────────────────────────────────────────────────
Route::middleware(['auth', 'role:teacher', 'onboarded'])
     ->prefix('teacher')->name('teacher.')->group(function () {

    Route::get('/',           [TeacherController::class, 'dashboard'])->name('dashboard');
    Route::get('/grading',    [TeacherController::class, 'grading'])->name('grading');

    Route::get('/classes/batches',  [TeacherController::class, 'classBatches'])->name('classes.batches');
    Route::get('/classes/schedule', [TeacherController::class, 'classSchedule'])->name('classes.schedule');
    Route::get('/classes/start',    [TeacherController::class, 'startClass'])->name('classes.start');

    Route::get('/attendance/student',         [TeacherController::class, 'studentAttendance'])->name('attendance.student');
    Route::get('/attendance/student-report',  [TeacherController::class, 'studentAttendanceReport'])->name('attendance.student-report');
    Route::get('/attendance/teacher-checkin', [TeacherController::class, 'teacherCheckin'])->name('attendance.teacher-checkin');
    Route::get('/attendance/teacher-checkout',[TeacherController::class, 'teacherCheckout'])->name('attendance.teacher-checkout');

    Route::get('/assignments',            [TeacherController::class, 'assignments'])->name('assignments');
    Route::get('/assignments/submissions',[TeacherController::class, 'viewSubmissions'])->name('assignments.submissions');

    Route::get('/progress/marks',    [TeacherController::class, 'marksEntry'])->name('progress.marks');
    Route::get('/progress/remarks',  [TeacherController::class, 'remarks'])->name('progress.remarks');
    Route::get('/progress/tracking', [TeacherController::class, 'progressTracking'])->name('progress.tracking');

    Route::get('/tests/create',  [TeacherController::class, 'createTest'])->name('tests.create');
    Route::get('/tests/results', [TeacherController::class, 'manageResults'])->name('tests.results');
});

// ─── STAFF ROUTES ─────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:staff', 'onboarded'])
     ->prefix('staff')->name('staff.')->group(function () {
    Route::get('/',      [StaffController::class, 'dashboard'])->name('dashboard');
    Route::get('/leave', [StaffController::class, 'leave'])->name('leave');
});

// ─── STUDENT ROUTES ───────────────────────────────────────────────────────
Route::middleware(['auth', 'role:student', 'onboarded'])
     ->prefix('student')->name('student.')->group(function () {

    Route::get('/',                     [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile',              [StudentController::class, 'profile'])->name('profile');

    Route::get('/attendance',           [StudentController::class, 'attendance'])->name('attendance');
    Route::get('/attendance/record',    [StudentController::class, 'attendanceRecord'])->name('attendance.record');
    Route::get('/attendance/percentage',[StudentController::class, 'attendancePercentage'])->name('attendance.percentage');

    Route::get('/progress',             [StudentController::class, 'progress'])->name('progress');
    Route::get('/progress/completed',   [StudentController::class, 'progressCompleted'])->name('progress.completed');
    Route::get('/progress/overall',     [StudentController::class, 'progressOverall'])->name('progress.overall');

    Route::get('/classes/today',        [StudentController::class, 'todayClasses'])->name('classes.today');

    Route::get('/assignments',          [StudentController::class, 'assignments'])->name('assignments');
    Route::get('/assignments/submit',   [StudentController::class, 'assignmentsSubmit'])->name('assignments.submit');

    Route::get('/fees',                 [StudentController::class, 'fees'])->name('fees');
    Route::get('/fees/history',         [StudentController::class, 'feesHistory'])->name('fees.history');
    Route::get('/fees/pay',             [StudentController::class, 'feesPay'])->name('fees.pay');

    Route::get('/notifications',        [StudentController::class, 'notifications'])->name('notifications');
    Route::get('/certificates',         [StudentController::class, 'certificates'])->name('certificates');
});

// ─── RECEPTIONIST / HR ROUTES ─────────────────────────────────────────────
Route::middleware(['auth', 'role:receptionist', 'onboarded'])
     ->prefix('receptionist')->name('receptionist.')->group(function () {
    Route::get('/', [ReceptionistController::class, 'dashboard'])->name('dashboard');
});

// ─── SALES TEAM ROUTES ────────────────────────────────────────────────────
Route::middleware(['auth', 'role:sales', 'onboarded'])
     ->prefix('sales')->name('sales.')->group(function () {

    Route::get('/', [SalesController::class, 'dashboard'])->name('dashboard');

    Route::get('/leads',          [SalesController::class, 'leads'])->name('leads');
    Route::get('/leads/new',      [SalesController::class, 'leadsNew'])->name('leads.new');
    Route::get('/leads/status',   [SalesController::class, 'leadsStatus'])->name('leads.status');
    Route::get('/leads/notes',    [SalesController::class, 'leadsNotes'])->name('leads.notes');
    Route::get('/leads/followup', [SalesController::class, 'leadsFollowup'])->name('leads.followup');

    Route::get('/admission',           [SalesController::class, 'admission'])->name('admission');
    Route::get('/admission/register',  [SalesController::class, 'admissionRegister'])->name('admission.register');
    Route::get('/admission/documents', [SalesController::class, 'admissionDocuments'])->name('admission.documents');
    Route::get('/admission/fees',      [SalesController::class, 'admissionFees'])->name('admission.fees');
    Route::get('/admission/discount',  [SalesController::class, 'admissionDiscount'])->name('admission.discount');
    Route::get('/admission/receipt',   [SalesController::class, 'admissionReceipt'])->name('admission.receipt');

    Route::get('/students',            [SalesController::class, 'students'])->name('students');
    Route::get('/students/profile',    [SalesController::class, 'studentProfile'])->name('students.profile');
    Route::get('/students/courses',    [SalesController::class, 'studentCourses'])->name('students.courses');
    Route::get('/students/fee-status', [SalesController::class, 'studentFeeStatus'])->name('students.fees');

    Route::get('/reports',           [SalesController::class, 'reports'])->name('reports');
    Route::get('/reports/leads',     [SalesController::class, 'reportsLeads'])->name('reports.leads');
    Route::get('/reports/admission', [SalesController::class, 'reportsAdmission'])->name('reports.admission');
    Route::get('/reports/sales',     [SalesController::class, 'reportsSales'])->name('reports.sales');
});

// ─── AI ROUTES ────────────────────────────────────────────────────────────
Route::middleware(['auth'])->prefix('ai')->name('ai.')->group(function () {
    Route::get('/assistant',  [AIController::class, 'assistant'])->name('assistant');
    Route::get('/assignments',[AIController::class, 'assignments'])->name('assignments');
});

// ─── SHARED ROUTES ────────────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::get('/notifications', [SharedController::class, 'notifications'])->name('notifications');
    Route::get('/attendance',    [SharedController::class, 'attendance'])->name('attendance');
    Route::get('/leave',         [SharedController::class, 'leave'])->name('leave');
    Route::get('/crm',           [SharedController::class, 'crm'])->name('crm');
});
