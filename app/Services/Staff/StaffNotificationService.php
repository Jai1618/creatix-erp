<?php

namespace App\Services\Staff;

use App\Contracts\Staff\StaffNotificationServiceInterface;
use App\Models\User;
use App\Models\UserNotification;
use Carbon\Carbon;

class StaffNotificationService implements StaffNotificationServiceInterface
{
    public function getNotificationsData(User $user, ?string $filter = null): array
    {
        $count = UserNotification::where('user_id', $user->id)->count();

        if ($count === 0) {
            $defaultNotifs = [
                ['title' => 'Faculty Meeting Rescheduled', 'body' => "Tomorrow's sync moved to 3:00 PM in Main Hall.", 'type' => 'announcements', 'is_read' => false],
                ['title' => 'Leave Application Status', 'body' => 'Your casual leave request for next week has been approved by HOD.', 'type' => 'leave', 'is_read' => false],
                ['title' => '15 New Assignment Submissions', 'body' => 'Students uploaded DSA Assignment 2 for review.', 'type' => 'tasks', 'is_read' => false],
                ['title' => 'Exam Hall Invigilation Duties Assigned', 'body' => 'You are assigned as chief invigilator for Block B Room 102 on Nov 05.', 'type' => 'announcements', 'is_read' => true],
            ];

            foreach ($defaultNotifs as $n) {
                UserNotification::create(array_merge($n, ['user_id' => $user->id]));
            }
        }

        $query = UserNotification::where('user_id', $user->id)->latest();

        if ($filter && $filter !== 'all') {
            $query->where('type', $filter);
        }

        $notifs = $query->get()->map(function ($n) {
            $icon = match ($n->type) {
                'leave'         => 'fact_check',
                'tasks'         => 'assignment_add',
                'announcements' => 'campaign',
                default         => 'notifications',
            };

            $color = match ($n->type) {
                'leave'         => 'emerald',
                'tasks'         => 'indigo',
                'announcements' => 'blue',
                default         => 'purple',
            };

            return [
                'id'       => $n->id,
                'title'    => $n->title,
                'text'     => $n->body,
                'category' => $n->type,
                'time'     => $n->created_at ? $n->created_at->diffForHumans() : 'Just now',
                'icon'     => $icon,
                'color'    => $color,
                'is_read'  => (bool)$n->is_read,
            ];
        })->toArray();

        return [
            'notifications' => $notifs,
        ];
    }

    public function markAsRead(User $user, int $id): bool
    {
        $notif = UserNotification::where('user_id', $user->id)->findOrFail($id);
        $notif->is_read = true;
        $notif->read_at = Carbon::now();
        $notif->save();

        return true;
    }
}
