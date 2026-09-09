<?php

namespace App\Services\Teacher;

use App\Contracts\Teacher\TeacherProgressServiceInterface;
use App\Models\User;

class TeacherProgressService implements TeacherProgressServiceInterface
{
    public function getMarksEntryData(?User $user, ?string $batch = null, ?string $examType = null): array
    {
        return [
            'batches' => ['FS-Nov23', 'DS-Oct23', 'WD-Jan24', 'ML-Mar24', 'BE-Feb24'],
            'selectedBatch' => $batch ?? 'FS-Nov23',
            'assessmentTypes' => ['Mid-Term Exam (100M)', 'Unit Test 1 (25M)', 'Unit Test 2 (25M)', 'Final Practical Lab (50M)', 'Capstone Project (100M)'],
            'selectedExam' => $examType ?? 'Mid-Term Exam (100M)',
            'maxMarks' => 100,
            'students' => [
                ['id' => 1, 'roll' => 'FS23-001', 'name' => 'Aarav Patel', 'theory' => 45, 'practical' => 48, 'total' => 93, 'grade' => 'A+', 'remarks' => 'Outstanding analytical capabilities'],
                ['id' => 2, 'roll' => 'FS23-002', 'name' => 'Ananya Sharma', 'theory' => 42, 'practical' => 46, 'total' => 88, 'grade' => 'A', 'remarks' => 'Very good grasp of core concepts'],
                ['id' => 3, 'roll' => 'FS23-003', 'name' => 'Rohan Mehta', 'theory' => 38, 'practical' => 40, 'total' => 78, 'grade' => 'B+', 'remarks' => 'Consistent performance in labs'],
                ['id' => 4, 'roll' => 'FS23-004', 'name' => 'Pooja Iyer', 'theory' => 34, 'practical' => 38, 'total' => 72, 'grade' => 'B', 'remarks' => 'Needs more practice in backend joins'],
                ['id' => 5, 'roll' => 'FS23-005', 'name' => 'Vikram Singh', 'theory' => 22, 'practical' => 28, 'total' => 50, 'grade' => 'C', 'remarks' => 'Attendance issue reflecting in exam'],
                ['id' => 6, 'roll' => 'FS23-006', 'name' => 'Sneha Verma', 'theory' => 48, 'practical' => 50, 'total' => 98, 'grade' => 'A+', 'remarks' => 'Top scorer of the batch'],
                ['id' => 7, 'roll' => 'FS23-007', 'name' => 'Kabir Kapoor', 'theory' => 40, 'practical' => 42, 'total' => 82, 'grade' => 'A', 'remarks' => 'Good effort and active in discussions'],
                ['id' => 8, 'roll' => 'FS23-008', 'name' => 'Dia Mukherjee', 'theory' => 44, 'practical' => 47, 'total' => 91, 'grade' => 'A+', 'remarks' => 'Remarkable code neatness and logic'],
            ]
        ];
    }

    public function saveMarks(?User $user, array $data): array
    {
        return [
            'success' => true,
            'message' => 'Assessment marks updated and grade calculations published successfully.',
        ];
    }

    public function getRemarksData(?User $user, ?string $batch = null): array
    {
        return [
            'batches' => ['All Batches', 'FS-Nov23', 'DS-Oct23', 'WD-Jan24', 'ML-Mar24'],
            'selectedBatch' => $batch ?? 'FS-Nov23',
            'remarksHistory' => [
                [
                    'id' => 1,
                    'studentName' => 'Aarav Patel',
                    'rollNo' => 'FS23-001',
                    'batch' => 'FS-Nov23',
                    'tag' => 'Top Performer',
                    'tagColor' => 'emerald',
                    'remark' => 'Demonstrated exceptional problem-solving in the Redux architecture sprint. Very proactive in helping peers.',
                    'date' => 'Oct 24, 2026',
                    'author' => 'Dr. Priya Sharma',
                ],
                [
                    'id' => 2,
                    'studentName' => 'Vikram Singh',
                    'rollNo' => 'FS23-005',
                    'batch' => 'FS-Nov23',
                    'tag' => 'Needs Attendance Attention',
                    'tagColor' => 'red',
                    'remark' => 'Missed 3 consecutive lab sessions. Sent counseling note to improve lecture participation before midterms.',
                    'date' => 'Oct 22, 2026',
                    'author' => 'Dr. Priya Sharma',
                ],
                [
                    'id' => 3,
                    'studentName' => 'Pooja Iyer',
                    'rollNo' => 'FS23-004',
                    'batch' => 'FS-Nov23',
                    'tag' => 'Improvement Noticed',
                    'tagColor' => 'cyan',
                    'remark' => 'Significant progress in CSS animations and component layout structure after one-on-one mentoring.',
                    'date' => 'Oct 19, 2026',
                    'author' => 'Dr. Priya Sharma',
                ],
                [
                    'id' => 4,
                    'studentName' => 'Sneha Verma',
                    'rollNo' => 'FS23-006',
                    'batch' => 'FS-Nov23',
                    'tag' => 'Top Performer',
                    'tagColor' => 'emerald',
                    'remark' => 'Outstanding project submission. Flawless code quality and comprehensive test coverage.',
                    'date' => 'Oct 15, 2026',
                    'author' => 'Dr. Priya Sharma',
                ],
            ]
        ];
    }

    public function saveRemark(?User $user, array $data): array
    {
        return [
            'success' => true,
            'message' => 'Academic remark recorded into student dossier successfully.',
        ];
    }

    public function getTrackingData(?User $user, ?string $batch = null): array
    {
        return [
            'batches' => ['FS-Nov23', 'DS-Oct23', 'WD-Jan24', 'ML-Mar24'],
            'selectedBatch' => $batch ?? 'FS-Nov23',
            'courseTitle' => 'Full Stack Web Development (MERN/Laravel)',
            'overallProgress' => 74,
            'modules' => [
                ['id' => 1, 'name' => 'Module 1: Advanced Semantic HTML & CSS Systems', 'hours' => '24 hrs', 'status' => 'Completed', 'progress' => 100, 'color' => 'emerald'],
                ['id' => 2, 'name' => 'Module 2: JavaScript ES6+, Async & DOM Mastery', 'hours' => '30 hrs', 'status' => 'Completed', 'progress' => 100, 'color' => 'emerald'],
                ['id' => 3, 'name' => 'Module 3: React 19 Core, Hooks & Routing Architecture', 'hours' => '36 hrs', 'status' => 'Completed', 'progress' => 100, 'color' => 'emerald'],
                ['id' => 4, 'name' => 'Module 4: Global State Management (Redux Toolkit & Zustand)', 'hours' => '28 hrs', 'status' => 'In Progress', 'progress' => 65, 'color' => 'cyan'],
                ['id' => 5, 'name' => 'Module 5: Node.js, Express & RESTful Microservices', 'hours' => '32 hrs', 'status' => 'Pending', 'progress' => 0, 'color' => 'slate'],
                ['id' => 6, 'name' => 'Module 6: Capstone Project Deployment & CI/CD Pipeline', 'hours' => '40 hrs', 'status' => 'Pending', 'progress' => 0, 'color' => 'slate'],
            ],
            'performanceMetrics' => [
                'batchAvgGpa' => '8.6 / 10',
                'assignmentSubmissionRate' => '92.4%',
                'quizPassRate' => '89.0%',
                'topPerformingStudents' => 12,
            ]
        ];
    }
}
