<?php

namespace App\Services\Teacher;

use App\Contracts\Teacher\TeacherTestServiceInterface;
use App\Models\User;

class TeacherTestService implements TeacherTestServiceInterface
{
    public function getCreateTestData(?User $user): array
    {
        return [
            'batches' => ['FS-Nov23', 'DS-Oct23', 'WD-Jan24', 'ML-Mar24', 'BE-Feb24'],
            'testTemplates' => [
                'React Component & State Management MCQ (30 Questions)',
                'Python & Pandas Analytics Practical Assessment',
                'Web UI/UX Speed Coding Sprint Test',
                'SQL Schema Normalization & Complex Joins',
            ],
            'recentTests' => [
                ['id' => 1, 'title' => 'JavaScript Async & Promises Quiz', 'batch' => 'FS-Nov23', 'duration' => '45 mins', 'totalMarks' => 30, 'date' => 'Oct 20, 2026', 'status' => 'Conducted'],
                ['id' => 2, 'title' => 'NumPy Matrix Operations Test', 'batch' => 'DS-Oct23', 'duration' => '60 mins', 'totalMarks' => 50, 'date' => 'Oct 18, 2026', 'status' => 'Conducted'],
            ]
        ];
    }

    public function storeTest(?User $user, array $data): array
    {
        return [
            'success' => true,
            'message' => 'Online Assessment scheduled and student notifications dispatched.',
        ];
    }

    public function getResultsData(?User $user, ?string $testId = null): array
    {
        return [
            'tests' => [
                ['id' => '1', 'title' => 'JavaScript Async & Promises Quiz', 'batch' => 'FS-Nov23', 'date' => 'Oct 20, 2026', 'maxMarks' => 30],
                ['id' => '2', 'title' => 'NumPy Matrix Operations Test', 'batch' => 'DS-Oct23', 'date' => 'Oct 18, 2026', 'maxMarks' => 50],
            ],
            'selectedTest' => [
                'id' => 1,
                'title' => 'JavaScript Async & Promises Quiz',
                'batch' => 'FS-Nov23',
                'totalAppeared' => 31,
                'totalEnrolled' => 32,
                'maxMarks' => 30,
                'avgScore' => '24.8 / 30',
                'highestScore' => '30 / 30 (Sneha Verma)',
                'passPercentage' => '93.5%',
                'isPublished' => true,
            ],
            'studentResults' => [
                ['rollNo' => 'FS23-001', 'name' => 'Aarav Patel', 'score' => 29, 'percentage' => 96.6, 'grade' => 'A+', 'status' => 'Pass'],
                ['rollNo' => 'FS23-002', 'name' => 'Ananya Sharma', 'score' => 27, 'percentage' => 90.0, 'grade' => 'A', 'status' => 'Pass'],
                ['rollNo' => 'FS23-003', 'name' => 'Rohan Mehta', 'score' => 25, 'percentage' => 83.3, 'grade' => 'A', 'status' => 'Pass'],
                ['rollNo' => 'FS23-004', 'name' => 'Pooja Iyer', 'score' => 21, 'percentage' => 70.0, 'grade' => 'B', 'status' => 'Pass'],
                ['rollNo' => 'FS23-005', 'name' => 'Vikram Singh', 'score' => 12, 'percentage' => 40.0, 'grade' => 'D', 'status' => 'Needs Retest'],
                ['rollNo' => 'FS23-006', 'name' => 'Sneha Verma', 'score' => 30, 'percentage' => 100.0, 'grade' => 'A+', 'status' => 'Pass (Top Score)'],
                ['rollNo' => 'FS23-007', 'name' => 'Kabir Kapoor', 'score' => 26, 'percentage' => 86.6, 'grade' => 'A', 'status' => 'Pass'],
                ['rollNo' => 'FS23-008', 'name' => 'Dia Mukherjee', 'score' => 28, 'percentage' => 93.3, 'grade' => 'A+', 'status' => 'Pass'],
            ]
        ];
    }

    public function togglePublishResults(?User $user, int $testId): array
    {
        return [
            'success' => true,
            'message' => 'Result publication status toggled successfully.',
        ];
    }
}
