<?php

namespace App\Services\Teacher;

use App\Contracts\Teacher\TeacherDashboardServiceInterface;
use App\Models\User;

class TeacherDashboardService implements TeacherDashboardServiceInterface
{
    public function getDashboardData(?User $user): array
    {
        $teacherName = $user?->name ?? 'Dr. Priya Sharma';

        return [
            'stats' => [
                'todayClasses' => 4,
                'completedClasses' => 2,
                'assignedBatches' => 5,
                'totalStudents' => 140,
                'pendingSubmissions' => 18,
                'urgentSubmissions' => 7,
                'attendanceRate' => '89.4%',
                'attendanceTrend' => '+2.3%',
                'isCheckedIn' => true,
                'checkinTime' => '08:45 AM',
                'activeAcademicYear' => 'AY 2025–26 (Odd Sem)',
            ],
            'todayClasses' => [
                [
                    'id' => 1,
                    'time' => '09:00 AM - 10:30 AM',
                    'batch' => 'FS-Nov23',
                    'subject' => 'Full Stack Web Architecture & React 19',
                    'room' => 'Lab Alpha (Floor 2)',
                    'studentsCount' => 32,
                    'status' => 'completed',
                    'statusColor' => 'emerald',
                    'syllabusProgress' => 74,
                ],
                [
                    'id' => 2,
                    'time' => '11:00 AM - 12:30 PM',
                    'batch' => 'DS-Oct23',
                    'subject' => 'Python Data Structures & Pandas Analytics',
                    'room' => 'Data Science Lab B',
                    'studentsCount' => 28,
                    'status' => 'ongoing',
                    'statusColor' => 'cyan',
                    'syllabusProgress' => 58,
                ],
                [
                    'id' => 3,
                    'time' => '02:00 PM - 03:30 PM',
                    'batch' => 'WD-Jan24',
                    'subject' => 'Advanced CSS Grid, Flexbox & Tailwind CSS',
                    'room' => 'Seminar Hall 3',
                    'studentsCount' => 24,
                    'status' => 'upcoming',
                    'statusColor' => 'indigo',
                    'syllabusProgress' => 35,
                ],
                [
                    'id' => 4,
                    'time' => '04:00 PM - 05:30 PM',
                    'batch' => 'BE-Feb24',
                    'subject' => 'REST APIs & Database Optimizations',
                    'room' => 'Backend Lab 102',
                    'studentsCount' => 26,
                    'status' => 'upcoming',
                    'statusColor' => 'slate',
                    'syllabusProgress' => 45,
                ],
            ],
            'pendingAssignments' => [
                [
                    'id' => 101,
                    'title' => 'Responsive React Portfolio with SSR',
                    'batch' => 'FS-Nov23',
                    'submitted' => 24,
                    'total' => 32,
                    'due' => 'Oct 28, 2026',
                    'urgent' => true,
                    'gradeProgress' => 75,
                ],
                [
                    'id' => 102,
                    'title' => 'Exploratory Data Analysis Worksheet',
                    'batch' => 'DS-Oct23',
                    'submitted' => 26,
                    'total' => 28,
                    'due' => 'Oct 30, 2026',
                    'urgent' => false,
                    'gradeProgress' => 92,
                ],
                [
                    'id' => 103,
                    'title' => 'Custom Hooks & State Reducers',
                    'batch' => 'WD-Jan24',
                    'submitted' => 14,
                    'total' => 24,
                    'due' => 'Nov 02, 2026',
                    'urgent' => true,
                    'gradeProgress' => 58,
                ],
            ],
            'recentActivity' => [
                ['icon' => 'fact_check', 'color' => 'emerald', 'text' => 'Graded 24 submissions for React Portfolio', 'time' => '30 mins ago'],
                ['icon' => 'qr_code_2', 'color' => 'cyan', 'text' => 'QR Attendance recorded for Batch DS-Oct23 (27 Present)', 'time' => '2 hours ago'],
                ['icon' => 'add_circle', 'color' => 'indigo', 'text' => 'Created Mid-Term Quiz on Python Algorithms', 'time' => '5 hours ago'],
                ['icon' => 'rate_review', 'color' => 'amber', 'text' => 'Published monthly academic remarks for WD-Jan24', 'time' => 'Yesterday'],
                ['icon' => 'upload_file', 'color' => 'violet', 'text' => 'Uploaded Lecture Notes: REST API Security Guidelines', 'time' => '2 days ago'],
            ],
            'notices' => [
                ['id' => 1, 'title' => 'Mid-Semester Marks Submission Deadline', 'date' => 'Oct 31, 2026', 'priority' => 'High', 'color' => 'red'],
                ['id' => 2, 'title' => 'Faculty Council Monthly Meeting (Room 401)', 'date' => 'Nov 02, 2026', 'priority' => 'Normal', 'color' => 'indigo'],
                ['id' => 3, 'title' => 'Semester Project Evaluation Schedule Released', 'date' => 'Nov 08, 2026', 'priority' => 'Important', 'color' => 'amber'],
            ]
        ];
    }
}
