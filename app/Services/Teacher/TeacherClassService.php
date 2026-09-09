<?php

namespace App\Services\Teacher;

use App\Contracts\Teacher\TeacherClassServiceInterface;
use App\Models\User;

class TeacherClassService implements TeacherClassServiceInterface
{
    public function getBatchesData(?User $user): array
    {
        return [
            'batches' => [
                [
                    'id' => 1,
                    'name' => 'FS-Nov23',
                    'course' => 'Full Stack Web Development (MERN/Laravel)',
                    'students' => 32,
                    'status' => 'Ongoing',
                    'schedule' => 'Mon, Wed, Fri • 09:00 AM - 10:30 AM',
                    'room' => 'Lab Alpha (Room 204)',
                    'progress' => 74,
                    'activeModule' => 'Module 4: State Management & Redux Toolkit',
                    'totalModules' => 6,
                    'avgAttendance' => '91.2%',
                    'color' => 'indigo',
                ],
                [
                    'id' => 2,
                    'name' => 'DS-Oct23',
                    'course' => 'Data Science & Applied Machine Learning',
                    'students' => 28,
                    'status' => 'Ongoing',
                    'schedule' => 'Tue, Thu • 11:00 AM - 12:30 PM',
                    'room' => 'Data Science Lab B (Room 302)',
                    'progress' => 58,
                    'activeModule' => 'Module 3: Pandas & Feature Engineering',
                    'totalModules' => 5,
                    'avgAttendance' => '88.5%',
                    'color' => 'cyan',
                ],
                [
                    'id' => 3,
                    'name' => 'WD-Jan24',
                    'course' => 'Modern Responsive UI/UX with React & Tailwind',
                    'students' => 24,
                    'status' => 'Ongoing',
                    'schedule' => 'Mon, Wed • 02:00 PM - 03:30 PM',
                    'room' => 'Design Studio Lab C',
                    'progress' => 35,
                    'activeModule' => 'Module 2: Flexbox, Grid & Micro-animations',
                    'totalModules' => 6,
                    'avgAttendance' => '84.0%',
                    'color' => 'violet',
                ],
                [
                    'id' => 4,
                    'name' => 'ML-Mar24',
                    'course' => 'Machine Learning Foundations & Neural Nets',
                    'students' => 30,
                    'status' => 'Scheduled',
                    'schedule' => 'Fri • 04:00 PM - 06:00 PM',
                    'room' => 'Lab Alpha (Room 204)',
                    'progress' => 20,
                    'activeModule' => 'Module 1: Linear Regression & Cost Functions',
                    'totalModules' => 5,
                    'avgAttendance' => '93.1%',
                    'color' => 'amber',
                ],
                [
                    'id' => 5,
                    'name' => 'BE-Feb24',
                    'course' => 'Enterprise Backend Architecture & Microservices',
                    'students' => 26,
                    'status' => 'Ongoing',
                    'schedule' => 'Tue, Thu • 04:00 PM - 05:30 PM',
                    'room' => 'Backend Lab 102',
                    'progress' => 45,
                    'activeModule' => 'Module 3: Relational DB Optimization & Redis',
                    'totalModules' => 6,
                    'avgAttendance' => '89.7%',
                    'color' => 'emerald',
                ],
            ],
            'stats' => [
                'totalActiveBatches' => 4,
                'totalAssignedStudents' => 140,
                'avgCurriculumProgress' => '46.4%',
                'totalWeeklyHours' => '19.5 Hrs',
            ]
        ];
    }

    public function getScheduleData(?User $user): array
    {
        return [
            'days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
            'activeDay' => 'Monday',
            'weeklyTimetable' => [
                'Monday' => [
                    ['time' => '09:00 AM - 10:30 AM', 'batch' => 'FS-Nov23', 'subject' => 'Full Stack Architecture', 'room' => 'Lab Alpha (Room 204)', 'type' => 'Practical Lab', 'color' => 'indigo', 'status' => 'Completed'],
                    ['time' => '11:00 AM - 12:30 PM', 'batch' => 'DS-Oct23', 'subject' => 'Python Analytics Workshop', 'room' => 'Data Science Lab B', 'type' => 'Workshop', 'color' => 'cyan', 'status' => 'Ongoing'],
                    ['time' => '02:00 PM - 03:30 PM', 'batch' => 'WD-Jan24', 'subject' => 'Modern CSS & Animation Techniques', 'room' => 'Seminar Hall 3', 'type' => 'Theory + Lab', 'color' => 'violet', 'status' => 'Upcoming'],
                    ['time' => '04:00 PM - 05:00 PM', 'batch' => 'Faculty Sync', 'subject' => 'Curriculum Review & Weekly Huddle', 'room' => 'Conference Hall C', 'type' => 'Meeting', 'color' => 'slate', 'status' => 'Upcoming'],
                ],
                'Tuesday' => [
                    ['time' => '11:00 AM - 12:30 PM', 'batch' => 'DS-Oct23', 'subject' => 'Pandas & Data Wrangling Lab', 'room' => 'Data Science Lab B', 'type' => 'Lab Session', 'color' => 'cyan', 'status' => 'Scheduled'],
                    ['time' => '02:00 PM - 03:30 PM', 'batch' => 'FS-Nov23', 'subject' => 'Node.js & Express Microservices', 'room' => 'Lab Alpha (Room 204)', 'type' => 'Theory', 'color' => 'indigo', 'status' => 'Scheduled'],
                    ['time' => '04:00 PM - 05:30 PM', 'batch' => 'BE-Feb24', 'subject' => 'Database Indexing & Sharding', 'room' => 'Backend Lab 102', 'type' => 'Hands-on', 'color' => 'emerald', 'status' => 'Scheduled'],
                ],
                'Wednesday' => [
                    ['time' => '09:00 AM - 10:30 AM', 'batch' => 'FS-Nov23', 'subject' => 'React Hooks & State Architecture', 'room' => 'Lab Alpha (Room 204)', 'type' => 'Practical Lab', 'color' => 'indigo', 'status' => 'Scheduled'],
                    ['time' => '02:00 PM - 03:30 PM', 'batch' => 'WD-Jan24', 'subject' => 'UI Component Libraries & Storybook', 'room' => 'Seminar Hall 3', 'type' => 'Lab Session', 'color' => 'violet', 'status' => 'Scheduled'],
                ],
                'Thursday' => [
                    ['time' => '11:00 AM - 12:30 PM', 'batch' => 'DS-Oct23', 'subject' => 'NumPy & SciPy Numerical Computing', 'room' => 'Data Science Lab B', 'type' => 'Lab Session', 'color' => 'cyan', 'status' => 'Scheduled'],
                    ['time' => '04:00 PM - 05:30 PM', 'batch' => 'BE-Feb24', 'subject' => 'Message Queues (RabbitMQ/Kafka)', 'room' => 'Backend Lab 102', 'type' => 'Practical Lab', 'color' => 'emerald', 'status' => 'Scheduled'],
                ],
                'Friday' => [
                    ['time' => '09:00 AM - 10:30 AM', 'batch' => 'FS-Nov23', 'subject' => 'Full Stack Live Project Sprint', 'room' => 'Lab Alpha (Room 204)', 'type' => 'Project Lab', 'color' => 'indigo', 'status' => 'Scheduled'],
                    ['time' => '02:00 PM - 03:30 PM', 'batch' => 'Open Hours', 'subject' => 'Student Doubt Clearing & Mentoring', 'room' => 'Faculty Cabin 14', 'type' => 'Mentoring', 'color' => 'emerald', 'status' => 'Scheduled'],
                    ['time' => '04:00 PM - 06:00 PM', 'batch' => 'ML-Mar24', 'subject' => 'Introduction to Neural Networks', 'room' => 'Lab Alpha (Room 204)', 'type' => 'Lecture & Demo', 'color' => 'amber', 'status' => 'Scheduled'],
                ],
                'Saturday' => [
                    ['time' => '10:00 AM - 01:00 PM', 'batch' => 'Hackathon / Special', 'subject' => 'Weekend Coding Sprint & Review', 'room' => 'Innovation Hall', 'type' => 'Sprint', 'color' => 'cyan', 'status' => 'Scheduled'],
                ],
            ]
        ];
    }

    public function getStartClassData(?User $user): array
    {
        return [
            'activeBatch' => [
                'id' => 1,
                'name' => 'FS-Nov23',
                'course' => 'Full Stack Web Development',
                'subject' => 'React 19 & State Architecture with Redux',
                'room' => 'Lab Alpha (Room 204)',
                'totalEnrolled' => 32,
                'plannedDuration' => '90 Minutes',
                'sessionToken' => 'SESS-FS-20261026-A1',
            ],
            'curriculumChecklist' => [
                ['id' => 1, 'text' => 'Review Component Lifecycle & useEffect cleanup patterns', 'done' => true],
                ['id' => 2, 'text' => 'Demonstrate Custom Hooks for Data Fetching & Caching', 'done' => true],
                ['id' => 3, 'text' => 'Live Coding: Global State Store with Redux Toolkit Slice', 'done' => false],
                ['id' => 4, 'text' => 'Hands-on Student Lab Exercise: Refactor Auth Context to Redux', 'done' => false],
                ['id' => 5, 'text' => 'Q&A and Assignment #4 Briefing', 'done' => false],
            ],
            'students' => [
                ['id' => 1, 'rollNo' => 'FS23-001', 'name' => 'Aarav Patel', 'status' => 'Present', 'time' => '08:58 AM', 'avatar' => 'AP'],
                ['id' => 2, 'rollNo' => 'FS23-002', 'name' => 'Ananya Sharma', 'status' => 'Present', 'time' => '09:01 AM', 'avatar' => 'AS'],
                ['id' => 3, 'rollNo' => 'FS23-003', 'name' => 'Rohan Mehta', 'status' => 'Present', 'time' => '09:02 AM', 'avatar' => 'RM'],
                ['id' => 4, 'rollNo' => 'FS23-004', 'name' => 'Pooja Iyer', 'status' => 'Late', 'time' => '09:12 AM', 'avatar' => 'PI'],
                ['id' => 5, 'rollNo' => 'FS23-005', 'name' => 'Vikram Singh', 'status' => 'Absent', 'time' => '-', 'avatar' => 'VS'],
                ['id' => 6, 'rollNo' => 'FS23-006', 'name' => 'Sneha Verma', 'status' => 'Present', 'time' => '08:55 AM', 'avatar' => 'SV'],
                ['id' => 7, 'rollNo' => 'FS23-007', 'name' => 'Kabir Kapoor', 'status' => 'Present', 'time' => '08:59 AM', 'avatar' => 'KK'],
                ['id' => 8, 'rollNo' => 'FS23-008', 'name' => 'Dia Mukherjee', 'status' => 'Present', 'time' => '09:00 AM', 'avatar' => 'DM'],
            ]
        ];
    }

    public function endClassSession(?User $user, array $data): array
    {
        return [
            'success' => true,
            'message' => 'Class session ended successfully. Attendance record and lecture notes have been archived.',
        ];
    }
}
