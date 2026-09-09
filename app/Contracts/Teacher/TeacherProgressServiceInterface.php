<?php

namespace App\Contracts\Teacher;

use App\Models\User;

interface TeacherProgressServiceInterface
{
    public function getMarksEntryData(?User $user, ?string $batch = null, ?string $examType = null): array;
    public function saveMarks(?User $user, array $data): array;
    public function getRemarksData(?User $user, ?string $batch = null): array;
    public function saveRemark(?User $user, array $data): array;
    public function getTrackingData(?User $user, ?string $batch = null): array;
}
