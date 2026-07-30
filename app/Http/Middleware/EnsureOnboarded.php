<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * EnsureOnboarded — redirects incomplete users to onboarding wizard.
 * Runs after RoleMiddleware.
 */
class EnsureOnboarded
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user) {
            return $next($request);
        }

        // Skip if already on onboarding route
        if ($request->routeIs('onboarding.*')) {
            return $next($request);
        }

        // Skip for logout route
        if ($request->routeIs('logout')) {
            return $next($request);
        }

        if (!$user->onboarding_completed) {
            $step = $user->onboardingStep?->current_step ?? 1;
            return redirect()->route('onboarding.' . $user->role . '.step', ['step' => $step])
                             ->with('info', 'Please complete your profile setup to continue.');
        }

        return $next($request);
    }
}
