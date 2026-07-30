<?php

namespace App\Contracts;

/**
 * AdminDashboardServiceInterface — Contract for Admin Overview Dashboard data.
 * SOLID (ISP & DIP): Provides clear interface for dashboard data aggregation.
 */
interface AdminDashboardServiceInterface
{
    /**
     * Get 8 core metric cards data for overview.
     */
    public function getOverviewStats(): array;

    /**
     * Get 7-day student attendance chart values and days.
     */
    public function getWeeklyAttendanceChart(): array;

    /**
     * Get staff attendance status breakdown.
     */
    public function getStaffBreakdown(): array;

    /**
     * Get recent audit activities for dashboard feed.
     */
    public function getRecentActivities(int $limit = 5): array;

    /**
     * Get quick reports shortcut list.
     */
    public function getQuickReports(): array;

    /**
     * Get dynamic AI insight text recommendation.
     */
    public function getAiInsight(): string;
}
