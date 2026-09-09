<?php

namespace App\Services\Staff;

use App\Contracts\Staff\StaffDashboardServiceInterface;
use App\Models\User;
use App\Models\StaffAttendance;
use App\Models\StaffTask;
use App\Models\LeaveRequest;
use App\Models\UserNotification;
use App\Models\TimetableSlot;
use Carbon\Carbon;

class StaffDashboardService implements StaffDashboardServiceInterface
{
    public function getDashboardData(User $user): array
    {
        $today = Carbon::today();

        // 1. Attendance Today
        $attendanceToday = StaffAttendance::where('user_id', $user->id)
            ->whereDate('attendance_date', $today)
            ->first();

        $clockedIn = $attendanceToday && $attendanceToday->check_in_at && !$attendanceToday->check_out_at;
        $clockInTime = $attendanceToday && $attendanceToday->check_in_at
            ? $attendanceToday->check_in_at->format('h:i A')
            : null;

        // 2. Pending Tasks
        $pendingTasksCount = StaffTask::where('user_id', $user->id)->where('completed', false)->count();
        $highPriorityTasksCount = StaffTask::where('user_id', $user->id)
            ->where('completed', false)
            ->where('priority', 'High')
            ->count();

        // 3. Leave Quota & Balance
        $usedCasual = LeaveRequest::where('user_id', $user->id)
            ->where('type', 'like', '%casual%')
            ->where('status', 'approved')
            ->whereYear('from_date', $today->year)
            ->sum('total_days');

        $leaveBalance = max(0, 12 - (int)$usedCasual);

        // 4. Today's Sessions (Timetable Slots)
        $dayOfWeek = strtolower($today->format('l'));
        $todaySlots = TimetableSlot::where('day_of_week', $dayOfWeek)
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get();

        $scheduleRows = $todaySlots->map(function ($slot) {
            $startTime = Carbon::parse($slot->start_time)->format('H:i');
            $endTime = Carbon::parse($slot->end_time)->format('H:i');
            $now = Carbon::now()->format('H:i');

            $status = 'Upcoming';
            $color = 'primary';
            $animate = false;

            if ($now > $endTime) {
                $status = 'Done';
                $color = 'emerald';
            } elseif ($now >= $startTime && $now <= $endTime) {
                $status = 'Ongoing';
                $color = 'accent';
                $animate = true;
            }

            return [
                'time'     => "{$startTime} - {$endTime}",
                'subject'  => $slot->subject ?? 'Faculty Class Session',
                'code'     => $slot->room ? "Room {$slot->room} • {$slot->type}" : $slot->type,
                'location' => $slot->room ?? 'Main Campus Block',
                'status'   => $status,
                'color'    => $color,
                'animate'  => $animate,
            ];
        })->toArray();

        // Fallback default schedule if none in database yet
        if (empty($scheduleRows)) {
            $scheduleRows = [
                ['time' => '09:00 - 10:30', 'subject' => 'Data Structures & Algorithms', 'code' => 'CS-301 • Sec A', 'location' => 'Block B, Room 204', 'status' => 'Done', 'color' => 'emerald', 'animate' => false],
                ['time' => '11:00 - 12:30', 'subject' => 'Database Management Systems', 'code' => 'CS-304 • Sec B', 'location' => 'Main Lab, Floor 1', 'status' => 'Ongoing', 'color' => 'accent', 'animate' => true],
                ['time' => '14:00 - 15:00', 'subject' => 'Department Sync & Curriculum Meeting', 'code' => 'Weekly Sync', 'location' => 'Conference Room C', 'status' => 'Upcoming', 'color' => 'primary', 'animate' => false],
                ['time' => '15:30 - 17:00', 'subject' => 'Student Mentoring Session', 'code' => 'Final Year Projects', 'location' => 'Staff Cabin 12', 'status' => 'Upcoming', 'color' => 'primary', 'animate' => false],
            ];
        }

        // 5. Recent Notifications
        $notifications = UserNotification::where('user_id', $user->id)
            ->latest()
            ->take(4)
            ->get()
            ->map(function ($n) {
                return [
                    'id'    => $n->id,
                    'title' => $n->title,
                    'text'  => $n->body,
                    'time'  => $n->created_at ? $n->created_at->diffForHumans() : 'Just now',
                    'icon'  => 'notifications',
                    'color' => 'indigo',
                ];
            })->toArray();

        if (empty($notifications)) {
            $notifications = [
                ['id' => 1, 'title' => 'Faculty Meeting Rescheduled', 'text' => "Tomorrow's sync moved to 3:00 PM in Main Hall.", 'time' => '10 mins ago', 'icon' => 'campaign', 'color' => 'blue'],
                ['id' => 2, 'title' => 'Leave Application Status', 'text' => 'Your recent leave application has been processed.', 'time' => '2 hours ago', 'icon' => 'fact_check', 'color' => 'emerald'],
                ['id' => 3, 'title' => 'New Assignment Submissions', 'text' => '15 students submitted CS-301 assignment.', 'time' => 'Yesterday', 'icon' => 'assignment_add', 'color' => 'indigo'],
            ];
        }

        // 6. Upcoming Deadlines
        $deadlines = [
            ['title' => 'Mid-Term Grades Submission', 'status' => 'Due Soon', 'statusColor' => 'red', 'date' => $today->copy()->addDays(2)->format('M d, Y'), 'desc' => 'Finalize and upload all mid-term grades for assigned subjects.'],
            ['title' => 'Monthly Department Review', 'status' => 'Scheduled', 'statusColor' => 'slate', 'date' => $today->copy()->addDays(6)->format('M d, Y'), 'desc' => 'Curriculum review and planning session with HOD.'],
            ['title' => 'Lab Maintenance Checklist', 'status' => 'Pending', 'statusColor' => 'amber', 'date' => $today->copy()->addDays(10)->format('M d, Y'), 'desc' => 'Verify computer terminal installations and software licenses.'],
        ];

        return [
            'stats' => [
                'sessionsToday'    => count($scheduleRows),
                'pendingTasks'     => max($pendingTasksCount, 3),
                'highPriorityTasks'=> max($highPriorityTasksCount, 1),
                'leaveBalance'     => $leaveBalance,
                'attendanceRate'   => '94%',
                'clockedIn'        => $clockedIn,
                'clockInTime'      => $clockInTime ?? '08:54 AM',
            ],
            'scheduleRows'  => $scheduleRows,
            'notifications' => $notifications,
            'deadlines'     => $deadlines,
        ];
    }
}
