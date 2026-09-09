<?php

namespace App\Contracts\Staff;

use App\Models\User;
use App\Models\StaffTask;

interface StaffTaskServiceInterface
{
    /**
     * Get all tasks for the user.
     */
    public function getTasksData(User $user): array;

    /**
     * Toggle task completion status.
     */
    public function toggleTask(User $user, int $taskId): StaffTask;

    /**
     * Create a new task.
     */
    public function createTask(User $user, array $data): StaffTask;
}
