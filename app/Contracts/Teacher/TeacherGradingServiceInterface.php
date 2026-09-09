<?php

namespace App\Contracts\Teacher;

use App\Models\User;

interface TeacherGradingServiceInterface
{
    public function getGradingData(?User $user, ?string $batch = null): array;
    public function updateGradeRecord(?User $user, int $studentId, array $data): array;
}
