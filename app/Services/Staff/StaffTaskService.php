<?php

namespace App\Services\Staff;

use App\Contracts\Staff\StaffTaskServiceInterface;
use App\Models\User;
use App\Models\StaffTask;
use Carbon\Carbon;

class StaffTaskService implements StaffTaskServiceInterface
{
    public function getTasksData(User $user): array
    {
        // Check if user has tasks; if none, seed default initial staff tasks
        $tasksCount = StaffTask::where('user_id', $user->id)->count();

        if ($tasksCount === 0) {
            $defaultTasks = [
                ['title' => 'Upload Mid-Term Exam Question Papers', 'category' => 'Academics', 'priority' => 'High', 'due_date' => Carbon::now()->addDays(2), 'completed' => false],
                ['title' => 'Verify Student Attendance Shortage List', 'category' => 'Administration', 'priority' => 'Medium', 'due_date' => Carbon::now()->addDays(4), 'completed' => false],
                ['title' => 'Grade CS-301 Assignment 2 Submissions', 'category' => 'Grading', 'priority' => 'High', 'due_date' => Carbon::now()->addDays(3), 'completed' => true, 'completed_at' => Carbon::now()->subDay()],
                ['title' => 'Submit AI Lab Equipment Requirement Note', 'category' => 'Infrastructure', 'priority' => 'Low', 'due_date' => Carbon::now()->addDays(8), 'completed' => false],
                ['title' => 'Prepare Faculty Monthly Progress Report', 'category' => 'Reporting', 'priority' => 'Medium', 'due_date' => Carbon::now()->addDays(12), 'completed' => false],
            ];

            foreach ($defaultTasks as $t) {
                StaffTask::create(array_merge($t, ['user_id' => $user->id]));
            }
        }

        $tasks = StaffTask::where('user_id', $user->id)
            ->orderBy('completed')
            ->orderBy('due_date')
            ->get()
            ->map(function ($task) {
                $color = match ($task->priority) {
                    'High', 'Urgent' => 'red',
                    'Medium'         => 'amber',
                    default          => 'cyan',
                };

                return [
                    'id'        => $task->id,
                    'title'     => $task->title,
                    'category'  => $task->category,
                    'priority'  => $task->priority,
                    'color'     => $color,
                    'dueDate'   => $task->due_date ? $task->due_date->format('M d, Y') : '—',
                    'completed' => (bool)$task->completed,
                ];
            })->toArray();

        $pendingCount = count(array_filter($tasks, fn ($t) => !$t['completed']));
        $completedCount = count(array_filter($tasks, fn ($t) => $t['completed']));

        return [
            'tasks'          => $tasks,
            'pendingCount'   => $pendingCount,
            'completedCount' => $completedCount,
        ];
    }

    public function toggleTask(User $user, int $taskId): StaffTask
    {
        $task = StaffTask::where('user_id', $user->id)->findOrFail($taskId);
        $task->completed = !$task->completed;
        $task->completed_at = $task->completed ? Carbon::now() : null;
        $task->save();

        return $task;
    }

    public function createTask(User $user, array $data): StaffTask
    {
        return StaffTask::create([
            'user_id'   => $user->id,
            'title'     => $data['title'],
            'category'  => $data['category'] ?? 'General',
            'priority'  => $data['priority'] ?? 'Medium',
            'due_date'  => isset($data['due_date']) ? Carbon::parse($data['due_date']) : null,
            'completed' => false,
        ]);
    }
}
