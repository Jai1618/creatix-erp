<?php

namespace App\Contracts\Staff;

use App\Models\User;

interface StaffAttendanceServiceInterface
{
    /**
     * Get attendance overview metrics & history logs for the staff member.
     */
    public function getAttendanceData(User $user): array;

    /**
     * Clock in or Clock out the staff member.
     */
    public function toggleClock(User $user, ?string $ip = null): array;

    /**
     * Process simulated or live QR check-in scan.
     */
    public function recordQrScan(User $user, ?string $token = null): array;
}
