<?php

namespace App\Contracts\Staff;

use App\Models\User;

interface StaffPerformanceServiceInterface
{
    /**
     * Get KPIs, scorecard, rating, appraisal history.
     */
    public function getPerformanceData(User $user): array;
}
