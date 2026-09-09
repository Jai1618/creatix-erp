<?php

namespace App\Contracts\Teacher;

use App\Models\User;

interface TeacherDashboardServiceInterface
{
    public function getDashboardData(?User $user): array;
}
