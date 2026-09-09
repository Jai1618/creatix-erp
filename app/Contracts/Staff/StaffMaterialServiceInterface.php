<?php

namespace App\Contracts\Staff;

use App\Models\User;
use App\Models\LmsMaterial;

interface StaffMaterialServiceInterface
{
    /**
     * Get materials list.
     */
    public function getMaterialsData(User $user): array;

    /**
     * Store uploaded study material.
     */
    public function storeMaterial(User $user, array $data): LmsMaterial;
}
