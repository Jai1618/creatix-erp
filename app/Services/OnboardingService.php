<?php

namespace App\Services;

use App\Contracts\OnboardingServiceInterface;
use App\Models\User;
use App\Models\OnboardingStep;

/**
 * OnboardingService — Concrete implementation.
 * Open/Closed Principle: new roles can be added by extending this map,
 * without modifying existing code.
 */
class OnboardingService implements OnboardingServiceInterface
{
    /**
     * Number of onboarding steps per role.
     * OCP: extend this map for new roles without touching core logic.
     */
    private const ROLE_STEPS = [
        'admin'        => 3,
        'teacher'      => 4,
        'student'      => 4,
        'staff'        => 3,
        'sales'        => 2,
        'receptionist' => 2,
    ];

    public function initializeForUser(User $user): void
    {
        OnboardingStep::firstOrCreate(
            ['user_id' => $user->id],
            [
                'role'            => $user->role,
                'completed_steps' => [],
                'current_step'    => 1,
                'total_steps'     => $this->getTotalSteps($user->role),
                'is_complete'     => false,
            ]
        );
    }

    public function getTotalSteps(string $role): int
    {
        return self::ROLE_STEPS[$role] ?? 3;
    }

    public function saveStep(User $user, int $step, array $data): bool
    {
        $onboarding = $user->onboardingStep;

        if (!$onboarding) {
            $this->initializeForUser($user);
            $onboarding = $user->fresh()->onboardingStep;
        }

        // Persist form data incrementally
        $formData           = $onboarding->form_data ?? [];
        $formData["step_{$step}"] = $data;
        $onboarding->form_data = $formData;
        $onboarding->save();

        // Write to the actual profile table
        $this->persistStepData($user, $step, $data);

        // Mark step complete
        $onboarding->markStepComplete($step);

        return true;
    }

    public function markComplete(User $user): void
    {
        $user->update(['onboarding_completed' => true, 'status' => 'active']);

        $user->onboardingStep()->update([
            'is_complete'  => true,
            'completed_at' => now(),
        ]);
    }

    public function isComplete(User $user): bool
    {
        return (bool) $user->onboarding_completed;
    }

    public function getCurrentStep(User $user): int
    {
        return $user->onboardingStep?->current_step ?? 1;
    }

    // ─── Private: Dispatch step data to correct profile table ────────────────

    private function persistStepData(User $user, int $step, array $data): void
    {
        match ($user->role) {
            'admin'        => $this->persistAdminStep($user, $step, $data),
            'teacher'      => $this->persistTeacherStep($user, $step, $data),
            'student'      => $this->persistStudentStep($user, $step, $data),
            'staff'        => $this->persistStaffStep($user, $step, $data),
            'sales'        => $this->persistSalesStep($user, $step, $data),
            'receptionist' => $this->persistReceptionistStep($user, $step, $data),
            default        => null,
        };
    }

    private function persistAdminStep(User $user, int $step, array $data): void
    {
        $profile = $user->adminProfile()->firstOrCreate(['user_id' => $user->id]);
        if ($step === 1) {
            // Institution details → stored in settings / branch
            $branch = \App\Models\Branch::updateOrCreate(
                ['code' => $data['branch_code'] ?? 'HQ-001'],
                ['name' => $data['institution_name'] ?? 'Creatix', ...$data]
            );
            $user->update(['branch_id' => $branch->id]);
        }
        if ($step === 2) {
            $profile->update(['designation' => $data['designation'] ?? 'Administrator', ...$data]);
        }
    }

    private function persistTeacherStep(User $user, int $step, array $data): void
    {
        $profile = $user->teacherProfile()->firstOrCreate(['user_id' => $user->id]);
        $allowed = match ($step) {
            1 => ['dob', 'gender', 'phone_alt', 'address', 'city', 'state', 'pincode'],
            2 => ['qualification', 'specialization', 'experience_years', 'subjects'],
            3 => ['id_proof_type', 'id_proof_path', 'resume_path', 'photo_path'],
            4 => [],
            default => [],
        };
        $profile->update(array_intersect_key($data, array_flip($allowed)));
    }

    private function persistStudentStep(User $user, int $step, array $data): void
    {
        $profile = $user->studentProfile()->firstOrCreate(['user_id' => $user->id], [
            'first_name' => $data['first_name'] ?? $user->name,
            'last_name'  => $data['last_name'] ?? '',
        ]);
        $allowed = match ($step) {
            1 => ['first_name', 'last_name', 'dob', 'gender', 'phone',
                  'address', 'city', 'state', 'pincode',
                  'guardian_name', 'guardian_relation', 'guardian_phone'],
            2 => ['last_qualification', 'last_institute', 'last_percentage'],
            3 => [],  // fee plan handled by FeeInvoice
            4 => ['photo_path', 'id_proof_type', 'id_proof_path', 'address_proof_path'],
            default => [],
        };
        $profile->update(array_intersect_key($data, array_flip($allowed)));
    }

    private function persistStaffStep(User $user, int $step, array $data): void
    {
        $profile = $user->staffProfile()->firstOrCreate(['user_id' => $user->id]);
        $allowed = match ($step) {
            1 => ['dob', 'gender', 'phone_alt', 'address', 'city', 'state', 'pincode'],
            2 => ['designation', 'department_id', 'joining_date'],
            3 => ['emergency_contact_name', 'emergency_contact_phone',
                  'id_proof_type', 'id_proof_path', 'photo_path'],
            default => [],
        };
        $profile->update(array_intersect_key($data, array_flip($allowed)));
    }

    private function persistSalesStep(User $user, int $step, array $data): void
    {
        $profile = $user->salesProfile()->firstOrCreate(['user_id' => $user->id]);
        $allowed = match ($step) {
            1 => ['dob', 'gender', 'phone_alt'],
            2 => ['territory', 'team_name', 'monthly_target', 'designation'],
            default => [],
        };
        $profile->update(array_intersect_key($data, array_flip($allowed)));
    }

    private function persistReceptionistStep(User $user, int $step, array $data): void
    {
        $profile = $user->receptionistProfile()->firstOrCreate(['user_id' => $user->id]);
        $allowed = match ($step) {
            1 => ['dob', 'gender', 'phone_alt', 'designation'],
            2 => ['shift', 'department_id', 'joining_date'],
            default => [],
        };
        $profile->update(array_intersect_key($data, array_flip($allowed)));
    }
}
