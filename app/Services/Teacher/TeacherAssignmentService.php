<?php

namespace App\Services\Teacher;

use App\Contracts\Teacher\TeacherAssignmentServiceInterface;
use App\Models\User;

class TeacherAssignmentService implements TeacherAssignmentServiceInterface
{
    public function getAssignmentsData(?User $user, ?string $filter = null): array
    {
        return [
            'batches' => ['All Batches', 'FS-Nov23', 'DS-Oct23', 'WD-Jan24', 'ML-Mar24', 'BE-Feb24'],
            'assignments' => [
                [
                    'id' => 1,
                    'title' => 'HTML & CSS Responsive Portfolio with CSS Grid',
                    'batch' => 'FS-Nov23',
                    'course' => 'Full Stack Web Development',
                    'createdDate' => 'Oct 15, 2026',
                    'due' => 'Oct 28, 2026',
                    'submitted' => 24,
                    'total' => 32,
                    'graded' => 18,
                    'maxMarks' => 50,
                    'status' => 'active',
                    'description' => 'Build a responsive multi-page portfolio website using modern semantic HTML5 and CSS Grid/Flexbox layouts.',
                    'attachments' => 'portfolio_rubric.pdf (1.2 MB)',
                ],
                [
                    'id' => 2,
                    'title' => 'Python Statistics & Exploratory Data Analysis',
                    'batch' => 'DS-Oct23',
                    'course' => 'Data Science Pro',
                    'createdDate' => 'Oct 12, 2026',
                    'due' => 'Oct 30, 2026',
                    'submitted' => 26,
                    'total' => 28,
                    'graded' => 26,
                    'maxMarks' => 100,
                    'status' => 'active',
                    'description' => 'Complete the EDA Jupyter notebook on the provided housing prices dataset with clean matplotlib/seaborn charts.',
                    'attachments' => 'housing_dataset.csv (4.5 MB)',
                ],
                [
                    'id' => 3,
                    'title' => 'React Component Patterns & Custom Hooks',
                    'batch' => 'WD-Jan24',
                    'course' => 'Web Development',
                    'createdDate' => 'Oct 20, 2026',
                    'due' => 'Nov 02, 2026',
                    'submitted' => 14,
                    'total' => 24,
                    'graded' => 5,
                    'maxMarks' => 50,
                    'status' => 'active',
                    'description' => 'Create reusable modal, dropdown, and form debounce custom hooks with TypeScript types.',
                    'attachments' => 'starter_boilerplate.zip (3.1 MB)',
                ],
                [
                    'id' => 4,
                    'title' => 'SQL Relational Queries & Database Normalization',
                    'batch' => 'DS-Oct23',
                    'course' => 'Data Science Pro',
                    'createdDate' => 'Oct 01, 2026',
                    'due' => 'Oct 15, 2026',
                    'submitted' => 28,
                    'total' => 28,
                    'graded' => 28,
                    'maxMarks' => 40,
                    'status' => 'closed',
                    'description' => 'Write complex multi-table joins, subqueries, and window functions on the retail database schema.',
                    'attachments' => 'schema_diagram.png (850 KB)',
                ],
            ],
            'stats' => [
                'totalAssignments' => 8,
                'activeAssignments' => 3,
                'pendingToGrade' => 15,
                'avgSubmissionRate' => '86.5%',
            ]
        ];
    }

    public function storeAssignment(?User $user, array $data): array
    {
        return [
            'success' => true,
            'message' => 'Assignment created and published to students successfully.',
        ];
    }

    public function deleteAssignment(?User $user, int $id): bool
    {
        return true;
    }

    public function getSubmissionsData(?User $user, ?int $assignmentId = null): array
    {
        return [
            'assignment' => [
                'id' => 1,
                'title' => 'HTML & CSS Responsive Portfolio with CSS Grid',
                'batch' => 'FS-Nov23',
                'maxMarks' => 50,
                'dueDate' => 'Oct 28, 2026 (11:59 PM)',
            ],
            'submissions' => [
                [
                    'id' => 101,
                    'studentName' => 'Aarav Patel',
                    'rollNo' => 'FS23-001',
                    'submittedAt' => 'Oct 24, 2026 • 04:30 PM',
                    'fileUrl' => 'aarav_portfolio_v2.zip (2.4 MB)',
                    'score' => 48,
                    'status' => 'Graded',
                    'feedback' => 'Excellent use of CSS Grid and CSS variables. Very smooth animations!',
                ],
                [
                    'id' => 102,
                    'studentName' => 'Ananya Sharma',
                    'rollNo' => 'FS23-002',
                    'submittedAt' => 'Oct 25, 2026 • 09:15 AM',
                    'fileUrl' => 'ananya_submission.zip (3.1 MB)',
                    'score' => 46,
                    'status' => 'Graded',
                    'feedback' => 'Great responsiveness across mobile viewports. Minor font contrast fix recommended.',
                ],
                [
                    'id' => 103,
                    'studentName' => 'Rohan Mehta',
                    'rollNo' => 'FS23-003',
                    'submittedAt' => 'Oct 26, 2026 • 11:20 AM',
                    'fileUrl' => 'rohan_web_final.zip (1.8 MB)',
                    'score' => null,
                    'status' => 'Pending Review',
                    'feedback' => null,
                ],
                [
                    'id' => 104,
                    'studentName' => 'Pooja Iyer',
                    'rollNo' => 'FS23-004',
                    'submittedAt' => 'Oct 26, 2026 • 02:45 PM',
                    'fileUrl' => 'pooja_portfolio.zip (4.0 MB)',
                    'score' => null,
                    'status' => 'Pending Review',
                    'feedback' => null,
                ],
                [
                    'id' => 105,
                    'studentName' => 'Sneha Verma',
                    'rollNo' => 'FS23-006',
                    'submittedAt' => 'Oct 24, 2026 • 07:10 PM',
                    'fileUrl' => 'sneha_responsive_proj.zip (2.9 MB)',
                    'score' => 50,
                    'status' => 'Graded',
                    'feedback' => 'Perfect execution and outstanding dark mode toggle implementation.',
                ],
                [
                    'id' => 106,
                    'studentName' => 'Kabir Kapoor',
                    'rollNo' => 'FS23-007',
                    'submittedAt' => 'Oct 26, 2026 • 05:00 PM',
                    'fileUrl' => 'kabir_code.zip (1.5 MB)',
                    'score' => null,
                    'status' => 'Pending Review',
                    'feedback' => null,
                ],
            ]
        ];
    }

    public function gradeSubmission(?User $user, int $submissionId, array $data): array
    {
        return [
            'success' => true,
            'message' => 'Submission grade and feedback recorded successfully.',
        ];
    }
}
