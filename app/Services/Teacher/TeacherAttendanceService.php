<?php

namespace App\Services\Teacher;

use App\Contracts\Teacher\TeacherAttendanceServiceInterface;
use App\Models\User;

class TeacherAttendanceService implements TeacherAttendanceServiceInterface
{
    public function getStudentAttendanceData(?User $user): array
    {
        return [
            'batches' => [
                ['id' => 'FS-Nov23', 'name' => 'FS-Nov23 (Full Stack)', 'totalStudents' => 32],
                ['id' => 'DS-Oct23', 'name' => 'DS-Oct23 (Data Science)', 'totalStudents' => 28],
                ['id' => 'WD-Jan24', 'name' => 'WD-Jan24 (Web Dev)', 'totalStudents' => 24],
                ['id' => 'ML-Mar24', 'name' => 'ML-Mar24 (Machine Learning)', 'totalStudents' => 30],
            ],
            'selectedBatch' => 'FS-Nov23',
            'sessionCode' => 'CRX-8829-LIVE',
            'qrCodeValue' => 'https://creatix-erp.local/student/attendance/scan?session=CRX-8829-LIVE&t=' . time(),
            'liveScannedCount' => 27,
            'totalStudentsInBatch' => 32,
            'studentsRoster' => [
                ['id' => 1, 'roll' => 'FS23-001', 'name' => 'Aarav Patel', 'status' => 'present', 'scanTime' => '08:58 AM'],
                ['id' => 2, 'roll' => 'FS23-002', 'name' => 'Ananya Sharma', 'status' => 'present', 'scanTime' => '09:01 AM'],
                ['id' => 3, 'roll' => 'FS23-003', 'name' => 'Rohan Mehta', 'status' => 'present', 'scanTime' => '09:02 AM'],
                ['id' => 4, 'roll' => 'FS23-004', 'name' => 'Pooja Iyer', 'status' => 'late', 'scanTime' => '09:15 AM'],
                ['id' => 5, 'roll' => 'FS23-005', 'name' => 'Vikram Singh', 'status' => 'absent', 'scanTime' => null],
                ['id' => 6, 'roll' => 'FS23-006', 'name' => 'Sneha Verma', 'status' => 'present', 'scanTime' => '08:55 AM'],
                ['id' => 7, 'roll' => 'FS23-007', 'name' => 'Kabir Kapoor', 'status' => 'present', 'scanTime' => '08:59 AM'],
                ['id' => 8, 'roll' => 'FS23-008', 'name' => 'Dia Mukherjee', 'status' => 'present', 'scanTime' => '09:00 AM'],
                ['id' => 9, 'roll' => 'FS23-009', 'name' => 'Nikhil Joshi', 'status' => 'present', 'scanTime' => '09:04 AM'],
                ['id' => 10, 'roll' => 'FS23-010', 'name' => 'Tanvi Chawla', 'status' => 'absent', 'scanTime' => null],
            ]
        ];
    }

    public function saveStudentAttendance(?User $user, array $data): array
    {
        return [
            'success' => true,
            'message' => 'Student attendance has been recorded successfully.',
        ];
    }

    public function getStudentReportData(?User $user, ?string $batch = null, ?string $dateRange = null): array
    {
        return [
            'batches' => ['All Batches', 'FS-Nov23', 'DS-Oct23', 'WD-Jan24', 'ML-Mar24', 'BE-Feb24'],
            'selectedBatch' => $batch ?? 'FS-Nov23',
            'summaryStats' => [
                'totalClassesHeld' => 42,
                'avgBatchAttendance' => '89.4%',
                'studentsAboveThreshold' => 28,
                'defaultersCount' => 4, // Below 75%
            ],
            'records' => [
                ['rollNo' => 'FS23-001', 'name' => 'Aarav Patel', 'batch' => 'FS-Nov23', 'conducted' => 42, 'present' => 40, 'absent' => 2, 'percentage' => 95.2, 'status' => 'Good'],
                ['rollNo' => 'FS23-002', 'name' => 'Ananya Sharma', 'batch' => 'FS-Nov23', 'conducted' => 42, 'present' => 39, 'absent' => 3, 'percentage' => 92.8, 'status' => 'Good'],
                ['rollNo' => 'FS23-003', 'name' => 'Rohan Mehta', 'batch' => 'FS-Nov23', 'conducted' => 42, 'present' => 36, 'absent' => 6, 'percentage' => 85.7, 'status' => 'Good'],
                ['rollNo' => 'FS23-004', 'name' => 'Pooja Iyer', 'batch' => 'FS-Nov23', 'conducted' => 42, 'present' => 33, 'absent' => 9, 'percentage' => 78.5, 'status' => 'Warning'],
                ['rollNo' => 'FS23-005', 'name' => 'Vikram Singh', 'batch' => 'FS-Nov23', 'conducted' => 42, 'present' => 28, 'absent' => 14, 'percentage' => 66.7, 'status' => 'Critical'],
                ['rollNo' => 'FS23-006', 'name' => 'Sneha Verma', 'batch' => 'FS-Nov23', 'conducted' => 42, 'present' => 42, 'absent' => 0, 'percentage' => 100.0, 'status' => 'Excellent'],
                ['rollNo' => 'FS23-007', 'name' => 'Kabir Kapoor', 'batch' => 'FS-Nov23', 'conducted' => 42, 'present' => 38, 'absent' => 4, 'percentage' => 90.4, 'status' => 'Good'],
                ['rollNo' => 'FS23-008', 'name' => 'Dia Mukherjee', 'batch' => 'FS-Nov23', 'conducted' => 42, 'present' => 41, 'absent' => 1, 'percentage' => 97.6, 'status' => 'Excellent'],
                ['rollNo' => 'FS23-009', 'name' => 'Nikhil Joshi', 'batch' => 'FS-Nov23', 'conducted' => 42, 'present' => 30, 'absent' => 12, 'percentage' => 71.4, 'status' => 'Critical'],
                ['rollNo' => 'FS23-010', 'name' => 'Tanvi Chawla', 'batch' => 'FS-Nov23', 'conducted' => 42, 'present' => 37, 'absent' => 5, 'percentage' => 88.1, 'status' => 'Good'],
            ]
        ];
    }

    public function getTeacherCheckinData(?User $user): array
    {
        return [
            'isCheckedIn' => true,
            'todayCheckinTime' => '08:45:12 AM',
            'facultyId' => 'FAC-2024-8841',
            'department' => 'Computer Science & Engineering',
            'roomAssigned' => 'Staff Cabin 14 (Floor 2)',
            'recentPunchLogs' => [
                ['date' => 'Today (Oct 26, 2026)', 'inTime' => '08:45 AM', 'outTime' => '-- : --', 'status' => 'Active Duty', 'mode' => 'Campus QR Scanner (Gate 1)'],
                ['date' => 'Yesterday (Oct 25, 2026)', 'inTime' => '08:50 AM', 'outTime' => '05:35 PM', 'status' => 'Completed (8h 45m)', 'mode' => 'Mobile QR Scan'],
                ['date' => 'Oct 24, 2026', 'inTime' => '08:42 AM', 'outTime' => '05:40 PM', 'status' => 'Completed (8h 58m)', 'mode' => 'Faculty Biometric'],
                ['date' => 'Oct 23, 2026', 'inTime' => '08:48 AM', 'outTime' => '05:30 PM', 'status' => 'Completed (8h 42m)', 'mode' => 'Campus QR Scanner'],
            ]
        ];
    }

    public function recordTeacherCheckin(?User $user, ?string $token = null): array
    {
        return [
            'success' => true,
            'message' => 'Attendance punched successfully! Welcome to duty.',
            'time' => date('h:i:s A'),
        ];
    }

    public function getTeacherCheckoutData(?User $user): array
    {
        return [
            'isCheckedIn' => true,
            'checkinTime' => '08:45 AM',
            'durationElapsed' => '6 Hours 45 Minutes',
            'classesConductedToday' => 3,
            'totalAssignedClasses' => 4,
            'pendingTasks' => 2,
        ];
    }

    public function recordTeacherCheckout(?User $user, array $data = []): array
    {
        return [
            'success' => true,
            'message' => 'Checked out successfully. Have a wonderful evening!',
            'time' => date('h:i:s A'),
        ];
    }
}
