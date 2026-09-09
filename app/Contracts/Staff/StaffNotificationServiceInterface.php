<?php

namespace App\Contracts\Staff;

use App\Models\User;

interface StaffNotificationServiceInterface
{
    /**
     * Get user notifications.
     */
    public function getNotificationsData(User $user, ?string $filter = null): array;

    /**
     * Mark notification as read.
     */
    public function markAsRead(User $user, int $id): bool;
}
