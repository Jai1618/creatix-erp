<?php

namespace App\Services\Teacher;

use App\Contracts\Teacher\TeacherGradingServiceInterface;
use App\Models\User;

class TeacherGradingService implements TeacherGradingServiceInterface
{
    public function getGradingData(?User $user, ?string $batch = null): array
    {
        return [
            'batches' => ['FS-Nov23', 'DS-Oct23', 'WD-Jan24', 'ML-Mar24', 'BE-Feb24'],
            'selectedBatch' => $batch ?? 'FS-Nov23',
            'gradingScale' => [
                ['grade' => 'A+', 'range' => '90 - 100%', 'gpa' => '10.0', 'color' => 'emerald'],
                ['grade' => 'A',  'range' => '80 - 89%',  'gpa' => '9.0',  'color' => 'cyan'],
                ['grade' => 'B+', 'range' => '70 - 79%',  'gpa' => '8.0',  'color' => 'indigo'],
                ['grade' => 'B',  'range' => '60 - 69%',  'gpa' => '7.0',  'color' => 'blue'],
                ['grade' => 'C',  'range' => '50 - 59%',  'gpa' => '6.0',  'color' => 'amber'],
                ['grade' => 'F',  'range' => '< 50%',     'gpa' => '0.0',  'color' => 'red'],
            ],
            'gradeBook' => [
                [
                    'id' => 1,
                    'rollNo' => 'FS23-001',
                    'name' => 'Aarav Patel',
                    'assignments' => 95,
                    'quizzes' => 92,
                    'midTerm' => 93,
                    'practical' => 96,
                    'finalWeighted' => 94.2,
                    'finalGrade' => 'A+',
                    'gpa' => '10.0',
                    'attendance' => '95.2%',
                ],
                [
                    'id' => 2,
                    'rollNo' => 'FS23-002',
                    'name' => 'Ananya Sharma',
                    'assignments' => 88,
                    'quizzes' => 90,
                    'midTerm' => 88,
                    'practical' => 92,
                    'finalWeighted' => 89.4,
                    'finalGrade' => 'A',
                    'gpa' => '9.0',
                    'attendance' => '92.8%',
                ],
                [
                    'id' => 3,
                    'rollNo' => 'FS23-003',
                    'name' => 'Rohan Mehta',
                    'assignments' => 80,
                    'quizzes' => 82,
                    'midTerm' => 78,
                    'practical' => 85,
                    'finalWeighted' => 81.0,
                    'finalGrade' => 'A',
                    'gpa' => '9.0',
                    'attendance' => '85.7%',
                ],
                [
                    'id' => 4,
                    'rollNo' => 'FS23-004',
                    'name' => 'Pooja Iyer',
                    'assignments' => 74,
                    'quizzes' => 70,
                    'midTerm' => 72,
                    'practical' => 78,
                    'finalWeighted' => 73.6,
                    'finalGrade' => 'B+',
                    'gpa' => '8.0',
                    'attendance' => '78.5%',
                ],
                [
                    'id' => 5,
                    'rollNo' => 'FS23-005',
                    'name' => 'Vikram Singh',
                    'assignments' => 55,
                    'quizzes' => 45,
                    'midTerm' => 50,
                    'practical' => 58,
                    'finalWeighted' => 52.4,
                    'finalGrade' => 'C',
                    'gpa' => '6.0',
                    'attendance' => '66.7%',
                ],
                [
                    'id' => 6,
                    'rollNo' => 'FS23-006',
                    'name' => 'Sneha Verma',
                    'assignments' => 98,
                    'quizzes' => 100,
                    'midTerm' => 98,
                    'practical' => 100,
                    'finalWeighted' => 98.8,
                    'finalGrade' => 'A+',
                    'gpa' => '10.0',
                    'attendance' => '100%',
                ],
                [
                    'id' => 7,
                    'rollNo' => 'FS23-007',
                    'name' => 'Kabir Kapoor',
                    'assignments' => 85,
                    'quizzes' => 86,
                    'midTerm' => 82,
                    'practical' => 88,
                    'finalWeighted' => 85.1,
                    'finalGrade' => 'A',
                    'gpa' => '9.0',
                    'attendance' => '90.4%',
                ],
                [
                    'id' => 8,
                    'rollNo' => 'FS23-008',
                    'name' => 'Dia Mukherjee',
                    'assignments' => 92,
                    'quizzes' => 94,
                    'midTerm' => 91,
                    'practical' => 95,
                    'finalWeighted' => 92.8,
                    'finalGrade' => 'A+',
                    'gpa' => '10.0',
                    'attendance' => '97.6%',
                ],
            ],
            'summaryStats' => [
                'batchGpaAverage' => '8.8 / 10',
                'topGradeCount' => 3,
                'passPercentage' => '100%',
            ]
        ];
    }

    public function updateGradeRecord(?User $user, int $studentId, array $data): array
    {
        return [
            'success' => true,
            'message' => 'Student grade record updated successfully.',
        ];
    }
}
