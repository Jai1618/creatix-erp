<?php

namespace App\Services;

use App\Models\User;

/**
 * RoleRedirectService — SRP: single purpose is post-login redirect logic.
 * Dependency Inversion: consumers inject this, not use static calls.
 */
class RoleRedirectService
{
    /**
     * Get the route name to redirect to after login.
     * If onboarding is not complete, redirect there first.
     */
    public function getRedirectAfterLogin(User $user): string
    {
        if (!$user->onboarding_completed) {
            return route('onboarding.' . $user->role . '.step', ['step' => 1]);
        }

        return route($user->getDashboardRoute());
    }

    /**
     * Get the redirect route name (not URL) for the user's dashboard.
     */
    public function getDashboardRouteName(User $user): string
    {
        return $user->getDashboardRoute();
    }

    /**
     * Get the route to redirect unauthorized access — per role login page.
     */
    public function getLoginRoute(string $role): string
    {
        return route('login', ['role' => $role]);
    }
}
