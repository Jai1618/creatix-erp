<?php

namespace App\Contracts;

use App\Models\User;

/**
 * Onboarding service contract — ISP compliant.
 * Only methods relevant to onboarding workflow.
 */
interface OnboardingServiceInterface
{
    /**
     * Initialize onboarding for a newly registered user.
     */
    public function initializeForUser(User $user): void;

    /**
     * Get the total steps for this role's onboarding.
     */
    public function getTotalSteps(string $role): int;

    /**
     * Save data for a specific onboarding step.
     */
    public function saveStep(User $user, int $step, array $data): bool;

    /**
     * Mark onboarding as complete for the user.
     */
    public function markComplete(User $user): void;

    /**
     * Check if onboarding is complete for the user.
     */
    public function isComplete(User $user): bool;

    /**
     * Get the current step number for the user.
     */
    public function getCurrentStep(User $user): int;
}
