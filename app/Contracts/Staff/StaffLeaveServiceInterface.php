<?php

namespace App\Contracts\Staff;

use App\Models\User;
use App\Models\LeaveRequest;

interface StaffLeaveServiceInterface
{
    /**
     * Get all leave requests and balance quota for the staff user.
     */
    public function getLeaveData(User $user): array;

    /**
     * Apply for a new leave request.
     */
    public function applyLeave(User $user, array $data): LeaveRequest;
}
