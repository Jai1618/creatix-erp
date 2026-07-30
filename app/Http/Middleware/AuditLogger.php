<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\AuditLog;

/**
 * AuditLogger — logs write operations to audit_logs table.
 * Applied only to admin routes as per plan.
 * SRP: only responsibility is recording admin write operations.
 */
class AuditLogger
{
    private const TRACKED_METHODS = ['POST', 'PUT', 'PATCH', 'DELETE'];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only log mutating HTTP methods
        if (!in_array($request->method(), self::TRACKED_METHODS)) {
            return $response;
        }

        // Only log for authenticated users
        if (!auth()->check()) {
            return $response;
        }

        // Only log successful operations (2xx responses)
        if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
            AuditLog::create([
                'user_id'    => auth()->id(),
                'user_role'  => auth()->user()->role,
                'event'      => $request->method() . ':' . $request->path(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'url'        => $request->fullUrl(),
                'method'     => $request->method(),
                'new_values' => $request->except(['password', 'password_confirmation', '_token']),
                'created_at' => now(),
            ]);
        }

        return $response;
    }
}
