<?php

namespace App\Services\CRM;

use App\Contracts\CrmLeadServiceInterface;
use App\Models\Lead;
use App\Models\User;
use App\Models\StudentProfile;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * CrmLeadService — Concrete implementation of CrmLeadServiceInterface.
 * SOLID Principles:
 * - SRP: Encapsulates all Lead domain logic & database query operations.
 * - DIP: Implements CrmLeadServiceInterface contract.
 */
class CrmLeadService implements CrmLeadServiceInterface
{
    public function getPaginatedLeads(?string $search = null, ?string $status = null, ?int $courseId = null, ?int $branchId = null, int $perPage = 15): LengthAwarePaginator
    {
        $query = Lead::with(['branch', 'course', 'assignedTo', 'createdBy'])
            ->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($courseId) {
            $query->where('course_id', $courseId);
        }

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        return $query->paginate($perPage);
    }

    public function getLeadById(int $id): Lead
    {
        return Lead::with(['branch', 'course', 'assignedTo', 'createdBy', 'followups.doneBy'])
            ->findOrFail($id);
    }

    public function getLeadStats(): array
    {
        return [
            'total'         => Lead::count(),
            'new_today'     => Lead::whereDate('created_at', today())->count(),
            'followup_due'  => Lead::whereDate('next_followup_date', '<=', today())
                                  ->whereNotIn('status', ['converted', 'lost'])
                                  ->count(),
            'converted'     => Lead::where('status', 'converted')->count(),
            'interested'    => Lead::where('status', 'interested')->count(),
            'lost'          => Lead::where('status', 'lost')->count(),
        ];
    }

    public function getLeadsGroupedByStatus(): array
    {
        $statuses = ['new', 'contacted', 'interested', 'not_interested', 'converted', 'lost'];
        $grouped = [];

        foreach ($statuses as $st) {
            $grouped[$st] = Lead::with(['branch', 'course', 'assignedTo'])
                ->where('status', $st)
                ->latest()
                ->get();
        }

        return $grouped;
    }

    public function createLead(array $data, int $creatorUserId): Lead
    {
        $data['created_by'] = $creatorUserId;
        if (empty($data['status'])) {
            $data['status'] = 'new';
        }

        return Lead::create($data);
    }

    public function updateLead(int $id, array $data): Lead
    {
        $lead = Lead::findOrFail($id);
        $lead->update($data);
        return $lead->fresh(['branch', 'course', 'assignedTo']);
    }

    public function deleteLead(int $id): bool
    {
        $lead = Lead::findOrFail($id);
        return (bool) $lead->delete();
    }

    public function updateLeadStatus(int $id, string $status): Lead
    {
        $lead = Lead::findOrFail($id);
        $lead->update(['status' => $status]);
        return $lead;
    }

    public function convertLeadToStudent(int $leadId, array $studentData): StudentProfile
    {
        return DB::transaction(function () use ($leadId, $studentData) {
            $lead = Lead::findOrFail($leadId);

            // Check if user already exists by email
            $user = null;
            if ($lead->email) {
                $user = User::where('email', $lead->email)->first();
            }

            if (!$user) {
                $email = $lead->email ?: Str::slug($lead->name) . '.' . time() . '@creatix.edu';

                $user = User::create([
                    'name'                 => $lead->name,
                    'email'                => $email,
                    'phone'                => $lead->phone,
                    'password'             => Hash::make($studentData['password'] ?? 'Student@123'),
                    'role'                 => 'student',
                    'status'               => 'active',
                    'branch_id'            => $studentData['branch_id'] ?? $lead->branch_id,
                    'onboarding_completed' => true,
                ]);

                $user->assignRole('student');
            }

            // Split name into first and last name
            $nameParts = explode(' ', trim($lead->name), 2);
            $firstName = $nameParts[0] ?? $lead->name;
            $lastName  = $nameParts[1] ?? '.';

            $studentId = 'STU-' . str_pad((string)$user->id, 5, '0', STR_PAD_LEFT);
            $profile = StudentProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'branch_id'      => $studentData['branch_id'] ?? $lead->branch_id,
                    'student_id'     => $studentId,
                    'first_name'     => $firstName,
                    'last_name'      => $lastName,
                    'phone'          => $lead->phone,
                    'dob'            => $studentData['dob'] ?? null,
                    'gender'         => $studentData['gender'] ?? 'other',
                    'city'           => $lead->city ?? $studentData['city'] ?? null,
                    'guardian_name'  => $studentData['guardian_name'] ?? null,
                    'guardian_phone' => $studentData['guardian_phone'] ?? null,
                    'meta'           => ['converted_from_lead' => $lead->id],
                ]
            );

            // Update lead status to converted
            $lead->update([
                'status' => 'converted',
                'notes'  => ($lead->notes ? $lead->notes . "\n" : '') . "Converted to Student (ID: {$user->id}, Student ID: {$studentId}) on " . now()->toDateTimeString(),
            ]);

            return $profile->load(['user', 'branch']);
        });
    }
}
