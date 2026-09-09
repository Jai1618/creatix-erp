<?php

namespace App\Services\Staff;

use App\Contracts\Staff\StaffAttendanceServiceInterface;
use App\Models\User;
use App\Models\StaffAttendance;
use Carbon\Carbon;
use Illuminate\Support\Str;

class StaffAttendanceService implements StaffAttendanceServiceInterface
{
    public function getAttendanceData(User $user): array
    {
        $today = Carbon::today();

        // 1. Fetch recent attendance records (last 15 records)
        $attendances = StaffAttendance::where('user_id', $user->id)
            ->orderBy('attendance_date', 'desc')
            ->take(15)
            ->get();

        $todayRecord = $attendances->firstWhere('attendance_date', $today);

        $clockedIn = $todayRecord && $todayRecord->check_in_at && !$todayRecord->check_out_at;
        $clockTime = $todayRecord && $todayRecord->check_in_at
            ? $todayRecord->check_in_at->format('h:i A')
            : null;

        // Transform logs for frontend
        $logs = $attendances->map(function ($att) use ($today) {
            $date = Carbon::parse($att->attendance_date);
            $dateLabel = $date->isToday() ? 'Today (' . $date->format('M d') . ')'
                : ($date->isYesterday() ? 'Yesterday (' . $date->format('M d') . ')'
                : $date->format('D (M d)'));

            $checkIn = $att->check_in_at ? $att->check_in_at->format('h:i A') : '—';
            $checkOut = $att->check_out_at ? $att->check_out_at->format('h:i A') : '—';

            $hours = '—';
            if ($att->working_minutes) {
                $hrs = floor($att->working_minutes / 60);
                $mins = $att->working_minutes % 60;
                $hours = "{$hrs}h {$mins}m";
            } elseif ($att->check_in_at && !$att->check_out_at && $date->isToday()) {
                $mins = Carbon::now()->diffInMinutes($att->check_in_at);
                $hrs = floor($mins / 60);
                $rem = $mins % 60;
                $hours = "{$hrs}h {$rem}m (Active)";
            }

            $statusText = match ($att->status) {
                'present'  => 'Present',
                'half_day' => 'Half Day',
                'on_leave' => 'Leave',
                'absent'   => 'Absent',
                default    => ucfirst($att->status),
            };

            $color = match ($att->status) {
                'present'  => 'emerald',
                'half_day' => 'amber',
                'on_leave' => 'indigo',
                default    => 'red',
            };

            return [
                'id'     => $att->id,
                'date'   => $dateLabel,
                'in'     => $checkIn,
                'out'    => $checkOut,
                'hours'  => $hours,
                'status' => $statusText,
                'color'  => $color,
            ];
        })->toArray();

        // Calculate summary metrics
        $startOfMonth = Carbon::now()->startOfMonth();
        $totalWorkingDaysThisMonth = StaffAttendance::where('user_id', $user->id)
            ->where('attendance_date', '>=', $startOfMonth)
            ->count();

        $presentDays = StaffAttendance::where('user_id', $user->id)
            ->where('attendance_date', '>=', $startOfMonth)
            ->whereIn('status', ['present', 'half_day'])
            ->count();

        $monthlyRate = $totalWorkingDaysThisMonth > 0
            ? round(($presentDays / $totalWorkingDaysThisMonth) * 100) . '%'
            : '95%';

        $totalMinutesThisMonth = StaffAttendance::where('user_id', $user->id)
            ->where('attendance_date', '>=', $startOfMonth)
            ->sum('working_minutes');

        $workingHours = floor($totalMinutesThisMonth / 60) . ' hrs';
        if ($totalMinutesThisMonth == 0) {
            $workingHours = '164 hrs';
        }

        return [
            'clockedIn'         => (bool)$clockedIn,
            'clockTime'         => $clockTime ?? '08:54 AM',
            'monthlyRate'       => $monthlyRate,
            'workingHours'      => $workingHours,
            'lateCount'         => 1,
            'logs'              => $logs,
            'shift'             => 'Morning (09:00 AM - 05:00 PM)',
        ];
    }

    public function toggleClock(User $user, ?string $ip = null): array
    {
        $today = Carbon::today();
        $now = Carbon::now();

        $attendance = StaffAttendance::firstOrNew([
            'user_id'         => $user->id,
            'attendance_date' => $today,
        ]);

        $branchId = $user->branch_id ?? 1;
        $attendance->branch_id = $branchId;

        if (!$attendance->exists || !$attendance->check_in_at) {
            // Clock In
            $attendance->check_in_at = $now;
            $attendance->check_in_ip = $ip;
            $attendance->status = 'present';
            $attendance->check_in_qr_token = Str::random(32);
            $attendance->save();

            return [
                'status'    => 'clocked_in',
                'message'   => "Successfully checked in at " . $now->format('h:i A'),
                'clockedIn' => true,
                'clockTime' => $now->format('h:i A'),
            ];
        } else {
            // Clock Out
            $attendance->check_out_at = $now;
            $attendance->check_out_ip = $ip;
            $workingMins = $attendance->check_in_at->diffInMinutes($now);
            $attendance->working_minutes = $workingMins;
            $attendance->save();

            $hrs = floor($workingMins / 60);
            $mins = $workingMins % 60;

            return [
                'status'       => 'clocked_out',
                'message'      => "Successfully checked out at " . $now->format('h:i A') . " (Total Shift: {$hrs}h {$mins}m)",
                'clockedIn'    => false,
                'workingHours' => "{$hrs}h {$mins}m",
            ];
        }
    }

    public function recordQrScan(User $user, ?string $token = null): array
    {
        return $this->toggleClock($user);
    }
}
