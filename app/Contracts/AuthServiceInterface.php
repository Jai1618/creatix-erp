<?php

namespace App\Contracts;

use App\Models\User;
use Illuminate\Http\Request;

/**
 * Interface Segregation Principle (ISP):
 * Auth service contract — only methods relevant to authentication.
 */
interface AuthServiceInterface
{
    /**
     * Attempt login for a specific role.
     * Returns authenticated User or null on failure.
     */
    public function attemptLogin(string $email, string $password, string $role, bool $remember = false): ?User;

    /**
     * Log out the current user from all guards.
     */
    public function logout(Request $request): void;

    /**
     * Check if the user is locked out due to too many failed attempts.
     */
    public function isLockedOut(string $email, string $ip): bool;

    /**
     * Record a login attempt (success or failure).
     */
    public function recordAttempt(string $email, string $ip, string $role, bool $success): void;

    /**
     * Generate and send OTP to user email/phone.
     */
    public function sendOtp(User $user): string;

    /**
     * Verify OTP for the given user.
     */
    public function verifyOtp(User $user, string $otp): bool;
}
