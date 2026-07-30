<?php

namespace App\Http\Controllers\Onboarding;

use App\Http\Controllers\Controller;
use App\Contracts\OnboardingServiceInterface;
use App\Services\RoleRedirectService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

/**
 * Unified OnboardingController — handles all roles via a single controller.
 * OCP: adding a new role only requires updating OnboardingService::ROLE_STEPS
 * and adding blade partials — no controller changes needed.
 */
class OnboardingController extends Controller
{
    public function __construct(
        private readonly OnboardingServiceInterface $onboardingService,
        private readonly RoleRedirectService        $redirectService,
    ) {}

    /**
     * Show onboarding step for the current user's role.
     */
    public function show(Request $request, int $step)
    {
        $user  = auth()->user();
        $role  = $user->role;
        $total = $this->onboardingService->getTotalSteps($role);

        // Clamp step within valid range
        $step = max(1, min($step, $total));

        // If already complete, go to dashboard
        if ($this->onboardingService->isComplete($user)) {
            return redirect()->to($this->redirectService->getRedirectAfterLogin($user));
        }

        // Initialize if first visit
        $this->onboardingService->initializeForUser($user);

        return view("onboarding.{$role}.step-{$step}", [
            'user'         => $user,
            'step'         => $step,
            'totalSteps'   => $total,
            'stepProgress' => round(($step / $total) * 100),
            'onboarding'   => $user->onboardingStep,
        ]);
    }

    /**
     * Save step data and advance to next step.
     */
    public function save(Request $request, int $step): RedirectResponse
    {
        $user  = auth()->user();
        $role  = $user->role;
        $total = $this->onboardingService->getTotalSteps($role);

        // Validate based on step + role
        $validated = $request->validate(
            $this->getValidationRules($role, $step),
            $this->getValidationMessages($role, $step),
        );

        $this->onboardingService->saveStep($user, $step, $validated);

        // If last step, mark complete
        if ($step >= $total) {
            $this->onboardingService->markComplete($user);
            return redirect()->to($this->redirectService->getRedirectAfterLogin($user))
                             ->with('success', 'Profile setup complete! Welcome to Creatix ERP.');
        }

        return redirect()->route('onboarding.' . $role . '.step', ['step' => $step + 1])
                         ->with('success', 'Step ' . $step . ' saved successfully!');
    }

    // ─── Validation Rules Per Role + Step ───────────────────────────────────

    private function getValidationRules(string $role, int $step): array
    {
        return match ($role) {
            'admin'        => $this->adminRules($step),
            'teacher'      => $this->teacherRules($step),
            'student'      => $this->studentRules($step),
            'staff'        => $this->staffRules($step),
            'sales'        => $this->salesRules($step),
            'receptionist' => $this->receptionistRules($step),
            default        => [],
        };
    }

    private function getValidationMessages(string $role, int $step): array
    {
        return [];
    }

    private function adminRules(int $step): array
    {
        return match ($step) {
            1 => [
                'institution_name' => ['required', 'string', 'max:200'],
                'address'          => ['nullable', 'string'],
                'phone'            => ['nullable', 'string', 'max:20'],
            ],
            2 => [
                'designation' => ['nullable', 'string', 'max:100'],
            ],
            3 => [],
            default => [],
        };
    }

    private function teacherRules(int $step): array
    {
        return match ($step) {
            1 => [
                'dob'     => ['nullable', 'date'],
                'gender'  => ['nullable', 'in:male,female,other'],
                'address' => ['nullable', 'string'],
                'city'    => ['nullable', 'string', 'max:100'],
                'state'   => ['nullable', 'string', 'max:100'],
                'pincode' => ['nullable', 'string', 'max:10'],
            ],
            2 => [
                'qualification'   => ['required', 'string', 'max:200'],
                'specialization'  => ['nullable', 'string', 'max:200'],
                'experience_years'=> ['nullable', 'integer', 'min:0', 'max:50'],
            ],
            3 => [
                'id_proof_type' => ['nullable', 'string'],
                'photo_path'    => ['nullable', 'string'],
            ],
            4 => [],
            default => [],
        };
    }

    private function studentRules(int $step): array
    {
        return match ($step) {
            1 => [
                'first_name'       => ['required', 'string', 'max:100'],
                'last_name'        => ['required', 'string', 'max:100'],
                'dob'              => ['nullable', 'date'],
                'gender'           => ['nullable', 'in:male,female,other'],
                'phone'            => ['nullable', 'string', 'max:20'],
                'guardian_name'    => ['required', 'string', 'max:150'],
                'guardian_phone'   => ['required', 'string', 'max:20'],
                'guardian_relation'=> ['nullable', 'string', 'max:50'],
            ],
            2 => [
                'last_qualification' => ['nullable', 'string', 'max:200'],
                'last_institute'     => ['nullable', 'string', 'max:200'],
                'last_percentage'    => ['nullable', 'string', 'max:10'],
            ],
            3 => [],
            4 => [],
            default => [],
        };
    }

    private function staffRules(int $step): array
    {
        return match ($step) {
            1 => [
                'dob'    => ['nullable', 'date'],
                'gender' => ['nullable', 'in:male,female,other'],
            ],
            2 => [
                'designation'   => ['nullable', 'string', 'max:100'],
                'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            ],
            3 => [
                'emergency_contact_name'  => ['nullable', 'string', 'max:150'],
                'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
            ],
            default => [],
        };
    }

    private function salesRules(int $step): array
    {
        return match ($step) {
            1 => [
                'dob'    => ['nullable', 'date'],
                'gender' => ['nullable', 'in:male,female,other'],
            ],
            2 => [
                'territory'      => ['nullable', 'string', 'max:150'],
                'monthly_target' => ['nullable', 'numeric', 'min:0'],
            ],
            default => [],
        };
    }

    private function receptionistRules(int $step): array
    {
        return match ($step) {
            1 => [
                'dob'         => ['nullable', 'date'],
                'gender'      => ['nullable', 'in:male,female,other'],
                'designation' => ['nullable', 'string', 'max:100'],
            ],
            2 => [
                'shift'         => ['nullable', 'in:morning,afternoon,evening,night'],
                'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            ],
            default => [],
        };
    }
}
