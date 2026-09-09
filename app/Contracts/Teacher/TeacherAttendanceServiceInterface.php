<?php

namespace App\Contracts\Teacher;

use App\Models\User;

interface TeacherAttendanceServiceInterface
{
    public function getStudentAttendanceData(?User $user): array;
    public function saveStudentAttendance(?User $user, array $data): array;
    public function getStudentReportData(?User $user, ?string $batch = null, ?string $dateRange = null): array;
    public function getTeacherCheckinData(?User $user): array;
    public function recordTeacherCheckin(?User $user, ?string $token = null): array;
    public function getTeacherCheckoutData(?User $user): array;
    public function recordTeacherCheckout(?User $user, array $data = []): array;
}
