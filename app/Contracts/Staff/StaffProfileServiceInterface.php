<?php

namespace App\Contracts\Staff;

use App\Models\User;

interface StaffProfileServiceInterface
{
    /**
     * Get staff profile with relations & employment metadata.
     */
    public function getProfileData(User $user): array;

    /**
     * Update staff profile & personal details.
     */
    public function updateProfile(User $user, array $data): bool;
}
