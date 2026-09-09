<?php

namespace App\Services\Staff;

use App\Contracts\Staff\StaffProfileServiceInterface;
use App\Models\User;
use App\Models\StaffProfile;

class StaffProfileService implements StaffProfileServiceInterface
{
    public function getProfileData(User $user): array
    {
        $profile = StaffProfile::with(['department', 'branch'])->firstOrCreate(
            ['user_id' => $user->id],
            [
                'employee_id'            => 'STF-2023-' . str_pad($user->id, 3, '0', STR_PAD_LEFT),
                'designation'            => 'Senior Lecturer',
                'joining_date'           => '2020-08-12',
                'phone_alt'              => '+91 98765 43210',
                'address'                => 'Flat 402, Green Glen Heights, Sector 14, City',
                'emergency_contact_name' => 'Anjali Verma',
                'emergency_contact_phone'=> '+91 98765 00000',
                'emergency_contact_relation' => 'Spouse',
            ]
        );

        return [
            'user' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '+91 98765 43210',
                'role'  => $user->role,
            ],
            'profile' => [
                'employee_id'                => $profile->employee_id ?? 'STF-2023-084',
                'designation'                => $profile->designation ?? 'Senior Lecturer',
                'department'                 => $profile->department ? $profile->department->name : 'Computer Science & IT',
                'branch'                     => $profile->branch ? $profile->branch->name : 'Creatix HQ',
                'joining_date'               => $profile->joining_date ? $profile->joining_date->format('F d, Y') : 'August 12, 2020',
                'shift'                      => '09:00 AM - 05:00 PM',
                'employment_status'          => 'Permanent / Full-Time',
                'phone_alt'                  => $profile->phone_alt ?? $user->phone,
                'address'                    => $profile->address ?? 'Flat 402, Green Glen Heights, Sector 14, City',
                'emergency_contact_name'     => $profile->emergency_contact_name ?? 'Anjali Verma',
                'emergency_contact_phone'    => $profile->emergency_contact_phone ?? '+91 98765 00000',
                'emergency_contact_relation' => $profile->emergency_contact_relation ?? 'Spouse',
            ],
        ];
    }

    public function updateProfile(User $user, array $data): bool
    {
        if (!empty($data['name'])) {
            $user->name = $data['name'];
        }
        if (!empty($data['phone'])) {
            $user->phone = $data['phone'];
        }
        $user->save();

        $profile = StaffProfile::firstOrNew(['user_id' => $user->id]);

        $profileFields = [
            'phone_alt',
            'address',
            'city',
            'state',
            'pincode',
            'emergency_contact_name',
            'emergency_contact_phone',
            'emergency_contact_relation',
        ];

        foreach ($profileFields as $field) {
            if (isset($data[$field])) {
                $profile->$field = $data[$field];
            }
        }

        $profile->save();

        return true;
    }
}
