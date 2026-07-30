<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Contracts\AuthServiceInterface;
use App\Services\RoleRedirectService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

/**
 * LoginController — Handles role-aware authentication.
 * DIP: depends on AuthServiceInterface, not concrete AuthService.
 * SRP: only handles login/logout request handling — no business logic here.
 */
class LoginController extends Controller
{
    public function __construct(
        private readonly AuthServiceInterface $authService,
        private readonly RoleRedirectService  $redirectService,
    ) {}

    /**
     * Show the login form.
     */
    public function showLoginForm(Request $request)
    {
        // Already authenticated — redirect to dashboard
        if (auth()->check()) {
            return redirect()->to($this->redirectService->getRedirectAfterLogin(auth()->user()));
        }

        return view('public.login', [
            'selectedRole' => $request->query('role', 'admin'),
        ]);
    }

    /**
     * Handle login POST request.
     */
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email'    => ['required', 'string', 'max:150'],
            'password' => ['required', 'string', 'min:6'],
            'role'     => ['required', 'string', 'in:admin,teacher,student,staff,sales,receptionist'],
        ]);

        $email    = $validated['email'];
        $password = $validated['password'];
        $role     = $validated['role'];
        $remember = $request->boolean('remember');

        // Brute-force check
        if ($this->authService->isLockedOut($email, $request->ip())) {
            return back()
                ->withInput($request->only('email', 'role'))
                ->withErrors(['email' => 'Too many login attempts. Please try again after 15 minutes.']);
        }

        // Attempt login
        $user = $this->authService->attemptLogin($email, $password, $role, $remember);

        // Record the attempt
        $this->authService->recordAttempt($email, $request->ip(), $role, $user !== null);

        if (!$user) {
            return back()
                ->withInput($request->only('email', 'role'))
                ->withErrors(['email' => 'Invalid credentials or role mismatch. Please try again.']);
        }

        // Regenerate session to prevent fixation
        $request->session()->regenerate();

        return redirect()->to($this->redirectService->getRedirectAfterLogin($user))
                         ->with('success', 'Welcome back, ' . $user->name . '!');
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        $this->authService->logout($request);

        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }
}
