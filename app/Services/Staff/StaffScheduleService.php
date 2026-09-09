<?php

namespace App\Services\Staff;

use App\Contracts\Staff\StaffScheduleServiceInterface;
use App\Models\User;
use App\Models\TimetableSlot;
use Carbon\Carbon;

class StaffScheduleService implements StaffScheduleServiceInterface
{
    public function getWeeklySchedule(User $user): array
    {
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $slots = TimetableSlot::where('is_active', true)
            ->orderBy('start_time')
            ->get();

        $timetable = [];

        foreach ($days as $day) {
            $daySlots = $slots->where('day_of_week', strtolower($day));

            if ($daySlots->isNotEmpty()) {
                $timetable[$day] = $daySlots->map(function ($s) {
                    $start = Carbon::parse($s->start_time)->format('H:i');
                    $end = Carbon::parse($s->end_time)->format('H:i');

                    $typeText = match ($s->type) {
                        'lab'      => 'Lab Session',
                        'lecture'  => 'Lecture',
                        'tutorial' => 'Meeting',
                        default    => ucfirst($s->type),
                    };

                    return [
                        'time'    => "{$start} - {$end}",
                        'course'  => $s->subject ?? 'Core Computer Science',
                        'section' => $s->room ? "Section A • Room {$s->room}" : 'Section A',
                        'room'    => $s->room ? "Block B, Room {$s->room}" : 'Main Lab, Fl 1',
                        'type'    => $typeText,
                    ];
                })->values()->toArray();
            }
        }

        // Fallback default schedule if empty
        if (empty($timetable)) {
            $timetable = [
                'Monday' => [
                    ['time' => '09:00 - 10:30', 'course' => 'Data Structures (CS-301)', 'section' => 'Sec A', 'room' => 'Block B, Rm 204', 'type' => 'Lecture'],
                    ['time' => '11:00 - 12:30', 'course' => 'Database Lab (CS-304L)', 'section' => 'Sec B', 'room' => 'Main Lab, Fl 1', 'type' => 'Lab Session'],
                    ['time' => '14:00 - 15:30', 'course' => 'Curriculum & Faculty Sync', 'section' => 'Dept', 'room' => 'Conf Room C', 'type' => 'Meeting'],
                ],
                'Tuesday' => [
                    ['time' => '09:00 - 10:30', 'course' => 'Data Structures (CS-301)', 'section' => 'Sec A', 'room' => 'Block B, Rm 204', 'type' => 'Lecture'],
                    ['time' => '11:00 - 12:30', 'course' => 'Database Systems (CS-304)', 'section' => 'Sec B', 'room' => 'Block A, Rm 102', 'type' => 'Lecture'],
                    ['time' => '15:30 - 17:00', 'course' => 'Final Year Mentoring', 'section' => 'Projects', 'room' => 'Staff Cabin 12', 'type' => 'Mentoring'],
                ],
                'Wednesday' => [
                    ['time' => '10:00 - 11:30', 'course' => 'Algorithms & Complexity', 'section' => 'Sec C', 'room' => 'Block C, Rm 301', 'type' => 'Lecture'],
                    ['time' => '13:30 - 15:00', 'course' => 'Database Systems (CS-304)', 'section' => 'Sec B', 'room' => 'Block A, Rm 102', 'type' => 'Lecture'],
                ],
                'Thursday' => [
                    ['time' => '09:00 - 10:30', 'course' => 'Data Structures (CS-301)', 'section' => 'Sec A', 'room' => 'Block B, Rm 204', 'type' => 'Lecture'],
                    ['time' => '11:00 - 13:00', 'course' => 'DSA Lab (CS-301L)', 'section' => 'Sec A', 'room' => 'Lab 3, Fl 2', 'type' => 'Lab Session'],
                ],
                'Friday' => [
                    ['time' => '09:30 - 11:00', 'course' => 'Research & AI Seminar', 'section' => 'Faculty', 'room' => 'Auditorium B', 'type' => 'Seminar'],
                    ['time' => '14:00 - 16:00', 'course' => 'Student Doubt Clearing', 'section' => 'Open', 'room' => 'Staff Cabin 12', 'type' => 'Office Hours'],
                ],
            ];
        }

        return [
            'timetable' => $timetable,
            'days'      => $days,
        ];
    }
}
