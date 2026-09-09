<?php

namespace App\Services\Staff;

use App\Contracts\Staff\StaffPerformanceServiceInterface;
use App\Models\User;

class StaffPerformanceService implements StaffPerformanceServiceInterface
{
    public function getPerformanceData(User $user): array
    {
        return [
            'overallScore' => '4.8',
            'grade'        => 'Grade A+ (Outstanding Performance)',
            'gradeDesc'    => 'Evaluated across punctuality, student ratings, curriculum completion, and administrative compliance.',
            'kpis'         => [
                ['title' => 'Lecture Delivery & Punctuality', 'score' => '98%', 'status' => 'Excellent', 'color' => 'emerald'],
                ['title' => 'Student Feedback Rating', 'score' => '4.8 / 5.0', 'status' => 'Top Tier', 'color' => 'indigo'],
                ['title' => 'Assignment Grading SLA', 'score' => '95%', 'status' => 'On Track', 'color' => 'emerald'],
                ['title' => 'Research & Curriculum Contributions', 'score' => '88%', 'status' => 'Good', 'color' => 'cyan'],
            ],
            'appraisals'   => [
                ['period' => 'Q3 2023 Review', 'reviewer' => 'HOD - Dr. S. Raman', 'score' => '94 / 100', 'remark' => 'Exceptional dedication to course delivery and student mentoring.'],
                ['period' => 'Q2 2023 Review', 'reviewer' => 'HOD - Dr. S. Raman', 'score' => '91 / 100', 'remark' => 'Strong academic performance and punctual submission of records.'],
                ['period' => 'Q1 2023 Review', 'reviewer' => 'HOD - Dr. S. Raman', 'score' => '89 / 100', 'remark' => 'Consistent instructional quality and active faculty participation.'],
            ],
        ];
    }
}
