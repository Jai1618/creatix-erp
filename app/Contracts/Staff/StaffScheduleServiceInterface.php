<?php

namespace App\Contracts\Staff;

use App\Models\User;

interface StaffScheduleServiceInterface
{
    /**
     * Get weekly schedule grouped by day of week.
     */
    public function getWeeklySchedule(User $user): array;
}
