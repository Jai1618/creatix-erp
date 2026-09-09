<?php

namespace App\Contracts\Teacher;

use App\Models\User;

interface TeacherTestServiceInterface
{
    public function getCreateTestData(?User $user): array;
    public function storeTest(?User $user, array $data): array;
    public function getResultsData(?User $user, ?string $testId = null): array;
    public function togglePublishResults(?User $user, int $testId): array;
}
