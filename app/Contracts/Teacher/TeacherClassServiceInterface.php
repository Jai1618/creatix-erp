<?php

namespace App\Contracts\Teacher;

use App\Models\User;

interface TeacherClassServiceInterface
{
    public function getBatchesData(?User $user): array;
    public function getScheduleData(?User $user): array;
    public function getStartClassData(?User $user): array;
    public function endClassSession(?User $user, array $data): array;
}
