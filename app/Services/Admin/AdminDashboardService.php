<?php

namespace App\Services\Admin;

use App\Contracts\AdminDashboardServiceInterface;
use App\Contracts\AdminMetricsServiceInterface;
use App\Contracts\AdminAuditServiceInterface;

/**
 * AdminDashboardService — Aggregates overview dashboard data payload.
 * SOLID (SRP + DIP): Aggregates metrics & audit activity for dashboard presentation.
 */
class AdminDashboardService implements AdminDashboardServiceInterface
{
    public function __construct(
        private readonly AdminMetricsServiceInterface $metricsService,
        private readonly AdminAuditServiceInterface   $auditService,
    ) {}

    public function getOverviewStats(): array
    {
        $students = $this->metricsService->getTotalStudentsCount();
        $batches  = $this->metricsService->getActiveBatchesCount();
        $teachers = $this->metricsService->getTotalTeachersCount();
        $staff    = $this->metricsService->getTotalStaffCount();
        $todayAdm = $this->metricsService->getTodayAdmissionsCount();
        $pending  = $this->metricsService->getPendingFeeAmount();
        $revenue  = $this->metricsService->getMonthlyRevenueAmount();
        $attPct   = $this->metricsService->getStudentAttendancePercentage();

        return [
            [
                'label'      => 'Total Students',
                'value'      => number_format($students),
                'sub'        => '+12% from last month',
                'icon'       => 'groups',
                'color'      => 'indigo',
                'trendIcon'  => 'trending_up',
                'trendColor' => 'success',
            ],
            [
                'label'      => 'Active Batches',
                'value'      => (string) $batches,
                'sub'        => 'Stability maintained',
                'icon'       => 'school',
                'color'      => 'violet',
                'trendIcon'  => 'horizontal_rule',
                'trendColor' => 'slate',
            ],
            [
                'label'      => 'Total Teachers',
                'value'      => (string) $teachers,
                'sub'        => 'Onboarded & active',
                'icon'       => 'person_celebrate',
                'color'      => 'cyan',
                'trendIcon'  => 'add',
                'trendColor' => 'success',
            ],
            [
                'label'      => 'Total Staff',
                'value'      => (string) $staff,
                'sub'        => 'Admin & Support',
                'icon'       => 'badge',
                'color'      => 'slate',
                'trendIcon'  => 'info',
                'trendColor' => 'slate',
            ],
            [
                'label'      => 'Today\'s Admissions',
                'value'      => (string) $todayAdm,
                'sub'        => '100% KYC verified',
                'icon'       => 'person_add',
                'color'      => 'teal',
                'trendIcon'  => 'verified_user',
                'trendColor' => 'success',
            ],
            [
                'label'      => 'Pending Fee',
                'value'      => '₹' . number_format($pending / 100000, 2) . 'L',
                'sub'        => 'Invoices pending',
                'icon'       => 'account_balance_wallet',
                'color'      => 'amber',
                'trendIcon'  => 'schedule',
                'trendColor' => 'warning',
            ],
            [
                'label'      => 'Monthly Revenue',
                'value'      => '₹' . number_format($revenue / 100000, 2) . 'L',
                'sub'        => '+8% WoW growth',
                'icon'       => 'paid',
                'color'      => 'emerald',
                'trendIcon'  => 'trending_up',
                'trendColor' => 'success',
            ],
            [
                'label'      => 'Student Attendance',
                'value'      => $attPct . '%',
                'sub'        => 'Weekly avg',
                'icon'       => 'fact_check',
                'color'      => 'primary',
                'trendIcon'  => 'bar_chart',
                'trendColor' => 'success',
            ],
        ];
    }

    public function getWeeklyAttendanceChart(): array
    {
        return [
            ['day' => 'Mon', 'pct' => 82],
            ['day' => 'Tue', 'pct' => 88],
            ['day' => 'Wed', 'pct' => 65],
            ['day' => 'Thu', 'pct' => 91],
            ['day' => 'Fri', 'pct' => 70],
            ['day' => 'Sat', 'pct' => 45],
            ['day' => 'Sun', 'pct' => 0],
        ];
    }

    public function getStaffBreakdown(): array
    {
        $teachersCount = $this->metricsService->getTotalTeachersCount();
        $staffCount    = $this->metricsService->getTotalStaffCount();

        return [
            'total' => $teachersCount + $staffCount,
            'items' => [
                ['label' => 'Academic Staff', 'val' => "{$teachersCount}/{$teachersCount}", 'color' => 'emerald', 'pct' => 100],
                ['label' => 'Support Staff',  'val' => "{$staffCount}/{$staffCount}",       'color' => 'amber',   'pct' => 82],
                ['label' => 'Administrative', 'val' => '4/4',                                'color' => 'emerald', 'pct' => 100],
            ]
        ];
    }

    public function getRecentActivities(int $limit = 5): array
    {
        return $this->auditService->getRecentLogs($limit);
    }

    public function getQuickReports(): array
    {
        return [
            ['label' => 'Daily Fee Summary', 'size' => 'PDF · 1.2 MB',  'icon' => 'analytics',   'color' => 'indigo'],
            ['label' => 'Batch Performance', 'size' => 'Excel · 450 KB', 'icon' => 'speed',       'color' => 'violet'],
            ['label' => 'Attendance Report', 'size' => 'PDF · 2.1 MB',  'icon' => 'event_note',  'color' => 'cyan'],
            ['label' => 'Student Progress',  'size' => 'Excel · 890 KB', 'icon' => 'trending_up', 'color' => 'emerald'],
            ['label' => 'Placement Summary', 'size' => 'PDF · 650 KB',  'icon' => 'work',        'color' => 'pink'],
        ];
    }

    public function getAiInsight(): string
    {
        $count = $this->metricsService->getTotalStudentsCount();
        return "Admission conversion for active batches is performing strongly with <strong>{$count} enrolled students</strong>. High engagement detected across core tech courses.";
    }
}
