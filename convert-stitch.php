<?php

$brainDir = 'C:\\Users\\Acer\\.gemini\\antigravity-ide\\brain\\c2c76f63-ab33-49b6-a937-276fe4639f37\\.system_generated\\steps';
$viewsDir = __DIR__ . '/resources/views';

$mappings = [
    '29' => 'admin/branches/settings.blade.php',
    '30' => 'admin/dashboard.blade.php',
    '31' => 'public/login.blade.php',
    '32' => 'staff/dashboard.blade.php',
    '33' => 'student/dashboard.blade.php',
    '34' => 'teacher/dashboard.blade.php',
    '36' => 'public/home.blade.php',
    '37' => 'admin/teachers.blade.php',
    '38' => 'admin/students.blade.php',
    '39' => 'admin/courses.blade.php',
    '41' => 'admin/fees.blade.php',
    '43' => 'admin/audit.blade.php',
    '44' => 'shared/leave.blade.php',
    '46' => 'teacher/grading.blade.php',
    '47' => 'teacher/assignments.blade.php',
    '48' => 'receptionist/dashboard.blade.php',
    '51' => 'admin/users.blade.php',
    '53' => 'shared/ai-assignments.blade.php',
    '54' => 'shared/notifications.blade.php',
    '64' => 'admin/reports.blade.php',
    '65' => 'shared/attendance.blade.php',
    '66' => 'shared/ai-assistant.blade.php',
    '71' => 'admin/settings.blade.php',
    '72' => 'shared/crm.blade.php',
    '73' => 'public/verify.blade.php',
    '122' => 'admin/branches/index.blade.php',
    '123' => 'admin/branches/revenue.blade.php'
];

foreach ($mappings as $step => $target) {
    $filePath = "$brainDir/$step/content.md";
    if (!file_exists($filePath)) {
        echo "Warning: File $filePath does not exist.\n";
        continue;
    }
    
    $content = file_get_contents($filePath);
    $pos = strpos($content, '<!DOCTYPE html>');
    if ($pos === false) {
        $pos = strpos($content, '<html');
    }
    
    if ($pos !== false) {
        $html = substr($content, $pos);
        
        // Clean up markdown block endings if present
        $html = rtrim($html);
        if (substr($html, -3) === '```') {
            $html = substr($html, 0, -3);
        }
        
        // Write to destination view
        $destPath = "$viewsDir/$target";
        $dir = dirname($destPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        
        file_put_contents($destPath, $html);
        echo "Successfully wrote $target from step $step\n";
    } else {
        echo "Error: Could not find HTML tag in $filePath\n";
    }
}
