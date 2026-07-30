<?php

namespace App\Contracts;

/**
 * AdminMetricsServiceInterface — Contract for real-time institute metrics calculation.
 * SOLID (SRP): Focused purely on calculating metric values.
 */
interface AdminMetricsServiceInterface
{
    public function getTotalStudentsCount(): int;
    public function getActiveBatchesCount(): int;
    public function getTotalTeachersCount(): int;
    public function getTotalStaffCount(): int;
    public function getTodayAdmissionsCount(): int;
    public function getPendingFeeAmount(): float;
    public function getMonthlyRevenueAmount(): float;
    public function getStudentAttendancePercentage(): float;
}
