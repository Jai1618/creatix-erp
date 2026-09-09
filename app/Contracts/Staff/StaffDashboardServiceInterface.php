<?php

namespace App\Contracts\Staff;

use App\Models\User;

interface StaffDashboardServiceInterface
{
    /**
     * Get dashboard summary metrics, schedule, tasks, notifications, deadlines.
     */
    public function getDashboardData(User $user): array;
}
