<?php

namespace App\Services;

use App\Contracts\AuthServiceInterface;
use App\Models\User;
use App\Models\LoginAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * AuthService — Dependency Inversion Principle (DIP).
 * Concrete implementation of AuthServiceInterface.
 * Controllers depend on the interface, not this class.
 */
class AuthService implements AuthServiceInterface
{
    private const MAX_ATTEMPTS    = 5;
    private const LOCKOUT_MINUTES = 15;

    public function attemptLogin(string $email, string $password, string $role, bool $remember = false): ?User
    {
        /** @var User|null $user */
        $user = User::where('email', $email)
                    ->where('role', $role)
                    ->where('status', 'active')
                    ->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return null;
        }

        // Login the user
        Auth::login($user, $remember);

        // Update last login meta
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => request()->ip(),
        ]);

        return $user;
    }

    public function logout(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    public function isLockedOut(string $email, string $ip): bool
    {
        $key = "login_lockout:{$email}:{$ip}";
        return Cache::has($key);
    }

    public function recordAttempt(string $email, string $ip, string $role, bool $success): void
    {
        LoginAttempt::create([
            'email'          => $email,
            'ip_address'     => $ip,
            'role'           => $role,
            'was_successful' => $success,
            'user_agent'     => request()->userAgent(),
            'attempted_at'   => now(),
        ]);

        if (!$success) {
            $this->incrementFailedAttempts($email, $ip);
        } else {
            $this->clearFailedAttempts($email, $ip);
        }
    }

    public function sendOtp(User $user): string
    {
        $otp = (string) random_int(100000, 999999);

        // Store hashed OTP in cache for 10 minutes (Redis-backed)
        Cache::put("otp:{$user->id}", Hash::make($otp), now()->addMinutes(10));

        // Also store in password_reset_tokens for persistence
        \DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($otp), 'created_at' => now()]
        );

        // Send via notification (mail/SMS)
        $user->notify(new \App\Notifications\OtpNotification($otp));

        return $otp; // returned for testing purposes only
    }

    public function verifyOtp(User $user, string $otp): bool
    {
        $key   = "otp:{$user->id}";
        $hashed = Cache::get($key);

        if (!$hashed) {
            // Fallback: check DB
            $record = \DB::table('password_reset_tokens')
                         ->where('email', $user->email)
                         ->first();
            if (!$record) return false;
            $hashed = $record->token;
        }

        if (Hash::check($otp, $hashed)) {
            Cache::forget("otp:{$user->id}");
            \DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            return true;
        }

        return false;
    }

    // ─── Private Helpers ────────────────────────────────────────────────────

    private function getAttemptsKey(string $email, string $ip): string
    {
        return "login_attempts:{$email}:{$ip}";
    }

    private function incrementFailedAttempts(string $email, string $ip): void
    {
        $key      = $this->getAttemptsKey($email, $ip);
        $attempts = (int) Cache::get($key, 0) + 1;
        Cache::put($key, $attempts, now()->addMinutes(self::LOCKOUT_MINUTES));

        if ($attempts >= self::MAX_ATTEMPTS) {
            Cache::put(
                "login_lockout:{$email}:{$ip}",
                true,
                now()->addMinutes(self::LOCKOUT_MINUTES)
            );
        }
    }

    private function clearFailedAttempts(string $email, string $ip): void
    {
        Cache::forget($this->getAttemptsKey($email, $ip));
        Cache::forget("login_lockout:{$email}:{$ip}");
    }
}
