<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$views = [
    'public.home',
    'public.login',
    'public.verify',
    'admin.dashboard',
    'admin.users',
    'admin.teachers',
    'admin.students',
    'admin.courses',
    'admin.fees',
    'admin.reports',
    'admin.audit',
    'admin.settings',
    'admin.branches.index',
    'admin.branches.revenue',
    'admin.branches.settings',
    'teacher.dashboard',
    'teacher.grading',
    'teacher.assignments',
    'staff.dashboard',
    'student.dashboard',
    'receptionist.dashboard',
    'shared.ai-assignments',
    'shared.ai-assistant',
    'shared.notifications',
    'shared.attendance',
    'shared.leave',
    'shared.crm',
];

foreach ($views as $view) {
    try {
        if (view()->exists($view)) {
            echo "SUCCESS: View '$view' exists.\n";
        } else {
            echo "ERROR: View '$view' DOES NOT exist.\n";
        }
    } catch (\Exception $e) {
        echo "EXCEPTION for view '$view': " . $e->getMessage() . "\n";
    }
}
