<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Contracts\AuthServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\User;

/**
 * OtpController — handles OTP send, verify for login 2FA & email verification.
 */
class OtpController extends Controller
{
    public function __construct(
        private readonly AuthServiceInterface $authService,
    ) {}

    /**
     * Show OTP verification page.
     */
    public function showVerifyForm()
    {
        // Only allow if user_id stored in session (after login step 1)
        if (!session('otp_user_id')) {
            return redirect()->route('login')->with('error', 'Session expired. Please login again.');
        }
        return \Inertia\Inertia::render('Auth/Verify');
    }

    /**
     * Send OTP to the authenticated/pending user.
     */
    public function sendOtp(Request $request): RedirectResponse
    {
        $userId = session('otp_user_id') ?? auth()->id();
        $user   = User::find($userId);

        if (!$user) {
            return redirect()->route('login')->with('error', 'User not found.');
        }

        $this->authService->sendOtp($user);

        return back()->with('success', 'OTP sent to your registered email. Please check your inbox.');
    }

    /**
     * Verify the submitted OTP.
     */
    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'string', 'digits:6'],
        ]);

        $userId = session('otp_user_id') ?? auth()->id();
        $user   = User::find($userId);

        if (!$user) {
            return redirect()->route('login')->with('error', 'Session expired.');
        }

        if (!$this->authService->verifyOtp($user, $request->otp)) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP. Please try again.']);
        }

        // Mark email as verified
        $user->update(['email_verified_at' => now(), 'status' => 'active']);

        // Clear OTP session
        $request->session()->forget('otp_user_id');

        // Login if not already logged in
        if (!auth()->check()) {
            auth()->login($user);
        }

        return redirect()->route($user->getDashboardRoute())
                         ->with('success', 'OTP verified successfully. Welcome!');
    }
}
