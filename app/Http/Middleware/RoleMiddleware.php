<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * RoleMiddleware — enforces role-based access.
 * Usage: ->middleware('role:admin') or ->middleware('role:teacher,admin')
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return $this->redirectToLogin($request);
        }

        $user = auth()->user();

        // Check if user has one of the required roles
        if (!in_array($user->role, $roles)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden. Insufficient role.'], 403);
            }
            return redirect()->route('login')
                             ->with('error', 'You do not have permission to access this page.');
        }

        // Check account status
        if ($user->status !== 'active') {
            auth()->logout();
            return redirect()->route('login')
                             ->with('error', 'Your account is inactive. Please contact the administrator.');
        }

        return $next($request);
    }

    private function redirectToLogin(Request $request): Response
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }
        return redirect()->route('login')->with('error', 'Please login to continue.');
    }
}
