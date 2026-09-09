<?php

namespace App\Contracts\Teacher;

use App\Models\User;

interface TeacherAssignmentServiceInterface
{
    public function getAssignmentsData(?User $user, ?string $filter = null): array;
    public function storeAssignment(?User $user, array $data): array;
    public function deleteAssignment(?User $user, int $id): bool;
    public function getSubmissionsData(?User $user, ?int $assignmentId = null): array;
    public function gradeSubmission(?User $user, int $submissionId, array $data): array;
}
