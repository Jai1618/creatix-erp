<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StudentProfile;
use App\Models\OnboardingStep;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

/**
 * Handles Student Registration from Management side (Admin / Sales).
 */
class StudentRegistrationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['required', 'string', 'max:100'],
            'email'      => ['required', 'email', 'unique:users,email'],
            'phone'      => ['required', 'string', 'max:20'],
            'password'   => ['nullable', 'string', 'min:6'],
            'dob'        => ['nullable', 'date'],
            'gender'     => ['nullable', 'in:male,female,other'],
        ]);

        $password = $validated['password'] ?? 'Student@123';
        $branchId = auth()->user()?->branch_id ?? 1;

        DB::beginTransaction();
        try {
            // 1. Create User
            $user = User::create([
                'name'                 => trim($validated['first_name'] . ' ' . $validated['last_name']),
                'email'                => strtolower($validated['email']),
                'phone'                => $validated['phone'],
                'password'             => Hash::make($password),
                'role'                 => 'student',
                'status'               => 'active',
                'branch_id'            => $branchId,
                'onboarding_completed' => false, // Will go through onboarding upon first login
                'email_verified_at'    => now(),
            ]);

            // Assign Spatie Role
            $user->assignRole('student');

            // 2. Create Student Profile
            $count = StudentProfile::count() + 1;
            $studentId = 'STU-' . date('Y') . '-' . str_pad((string)$count, 3, '0', STR_PAD_LEFT);

            StudentProfile::create([
                'user_id'          => $user->id,
                'branch_id'        => $branchId,
                'student_id'       => $studentId,
                'first_name'       => $validated['first_name'],
                'last_name'        => $validated['last_name'],
                'dob'              => $validated['dob'] ?? null,
                'gender'           => $validated['gender'] ?? null,
                'phone'            => $validated['phone'],
                'admission_status' => 'enrolled',
                'admission_date'   => now()->toDateString(),
            ]);

            // 3. Create Onboarding Tracking Step
            OnboardingStep::create([
                'user_id'         => $user->id,
                'role'            => 'student',
                'completed_steps' => [],
                'current_step'    => 1,
                'total_steps'     => 4,
                'is_complete'     => false,
            ]);

            DB::commit();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Student {$user->name} registered successfully!",
                    'student' => $user->load('studentProfile'),
                ]);
            }

            return redirect()->route('admin.students')
                             ->with('success', "Student {$user->name} registered successfully! Credentials: {$user->email} / {$password}");

        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
