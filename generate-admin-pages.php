<?php
/**
 * Creatix ERP - Bulk page generator script
 * Run: php generate-admin-pages.php
 */

$base = __DIR__ . '/resources/views/admin/';

// Template function
function makePage($title, $activeKey, $icon, $color, $content) {
    return <<<BLADE
@extends('admin.layout')
@section('title', '{$title}')
@php \$activePage = '{$activeKey}'; \$pageTitle = '{$title}'; @endphp
@section('content')
{$content}
@endsection
BLADE;
}

$pages = [
    // CRM
    'crm/status' => [
        'title' => 'Admission Status',
        'key' => 'admission-status',
        'content' => admissionStatus()
    ],
    // Students
    'students/profile' => ['title' => 'Student Profile', 'key' => 'student-profile', 'content' => studentProfile()],
    'students/batch-allocation' => ['title' => 'Batch Allocation', 'key' => 'batch-allocation', 'content' => batchAllocation()],
    'students/attendance-report' => ['title' => 'Attendance Report', 'key' => 'student-attendance', 'content' => attendanceReport()],
    'students/progress' => ['title' => 'Progress Report', 'key' => 'student-progress', 'content' => progressReport()],
    'students/certificates' => ['title' => 'Certificates', 'key' => 'certificates', 'content' => certificates()],
    'students/documents' => ['title' => 'Student Documents', 'key' => 'student-documents', 'content' => studentDocuments()],
];

foreach ($pages as $path => $page) {
    $file = $base . $path . '.blade.php';
    file_put_contents($file, "@extends('admin.layout')\n@section('title', '{$page['title']}')\n@php \$activePage = '{$page['key']}'; \$pageTitle = '{$page['title']}'; @endphp\n@section('content')\n{$page['content']}\n@endsection");
    echo "Created: $file\n";
}

function admissionStatus() { return "<!-- Admission Status content -->"; }
function studentProfile() { return "<!-- Student Profile content -->"; }
// etc
