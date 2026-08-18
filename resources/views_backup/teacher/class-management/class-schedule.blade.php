@php $active = 'classes.schedule'; @endphp
@extends('teacher._layout')

@section('title', 'Class Schedule')
@section('breadcrumb', 'Class Schedule')

@section('extra-style')
.time-slot { min-width: 80px; }
.class-block { border-radius: 8px; padding: 6px 10px; font-size: 11px; font-weight: 600; cursor: pointer; transition: all .18s; border: 1px solid transparent; }
.class-block:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,.3); }
@endsection

@section('header-actions')
<div class="flex items-center gap-2">
    <button class="bg-surface-card border border-surface-border text-on-surface text-xs font-medium py-1.5 px-3 rounded-lg hover:bg-surface-container-high transition-colors flex items-center gap-1.5">
        <span class="material-symbols-outlined" style="font-size:14px;fill:0;">chevron_left</span>
    </button>
    <span class="text-sm font-semibold text-on-surface hidden sm:block">Week of July 21, 2025</span>
    <button class="bg-surface-card border border-surface-border text-on-surface text-xs font-medium py-1.5 px-3 rounded-lg hover:bg-surface-container-high transition-colors flex items-center gap-1.5">
        <span class="material-symbols-outlined" style="font-size:14px;fill:0;">chevron_right</span>
    </button>
</div>
@endsection

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
    <div>
        <h1 class="font-headline font-bold text-2xl text-on-surface">Class Schedule</h1>
        <p class="text-on-surface-variant text-sm mt-0.5">Weekly timetable overview across all batches</p>
    </div>
    <div class="flex items-center gap-2">
        <button class="bg-surface-card border border-surface-border text-on-surface text-xs font-medium py-1.5 px-3 rounded-lg hover:bg-surface-container-high transition-colors">Today</button>
        <button class="bg-primary text-on-primary text-xs font-semibold py-1.5 px-3 rounded-lg hover:bg-primary-container transition-colors">Week View</button>
    </div>
</div>

<!-- Legend -->
<div class="flex items-center gap-4 flex-wrap">
    <div class="flex items-center gap-1.5"><div class="w-3 h-3 rounded bg-primary/50"></div><span class="text-xs text-on-surface-variant">CS-101 Programming</span></div>
    <div class="flex items-center gap-1.5"><div class="w-3 h-3 rounded bg-secondary/50"></div><span class="text-xs text-on-surface-variant">CS-302 Data Structures</span></div>
    <div class="flex items-center gap-1.5"><div class="w-3 h-3 rounded bg-tertiary/50"></div><span class="text-xs text-on-surface-variant">CS-405 Algorithms</span></div>
    <div class="flex items-center gap-1.5"><div class="w-3 h-3 rounded bg-success-green/50"></div><span class="text-xs text-on-surface-variant">CS-201 OOP</span></div>
    <div class="flex items-center gap-1.5"><div class="w-3 h-3 rounded bg-warning-amber/50"></div><span class="text-xs text-on-surface-variant">CS-110 Discrete Math</span></div>
</div>

<!-- Schedule Grid -->
<div class="glass-panel rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse" style="min-width:700px;">
            <thead>
                <tr class="bg-surface-card/60 border-b border-surface-border">
                    <th class="py-3 px-4 text-left text-xs font-semibold text-on-surface-variant uppercase tracking-wider w-24">Time</th>
                    @php $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']; @endphp
                    @foreach($days as $i => $day)
                    <th class="py-3 px-2 text-center text-xs font-semibold uppercase tracking-wider {{ $i===0?'text-primary':'text-on-surface-variant' }}">
                        {{ substr($day,0,3) }}
                        <div class="text-[11px] font-normal mt-0.5 {{ $i===0?'text-primary/70':'text-on-surface-variant/60' }}">Jul {{ 21+$i }}</div>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-border/40">
                @php
                $slots = [
                    '09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00'
                ];
                $schedule = [
                    'Monday' => [
                        '09:00' => ['CS-101 (A)', 'Lab 3', 'primary', '90 min'],
                        '14:00' => ['CS-405 (A)', 'Room 405', 'tertiary', '90 min'],
                    ],
                    'Tuesday' => [
                        '11:00' => ['CS-302 (B)', 'Room 402', 'secondary', '90 min'],
                        '16:00' => ['CS-201 (C)', 'Lab 1', 'success-green', '60 min'],
                    ],
                    'Wednesday' => [
                        '09:00' => ['CS-101 (A)', 'Lab 3', 'primary', '90 min'],
                        '14:00' => ['CS-405 (A)', 'Room 405', 'tertiary', '90 min'],
                    ],
                    'Thursday' => [
                        '10:00' => ['CS-110 (D)', 'Room 201', 'warning-amber', '60 min'],
                        '11:00' => ['CS-302 (B)', 'Room 402', 'secondary', '90 min'],
                    ],
                    'Friday' => [
                        '09:00' => ['CS-101 (A)', 'Lab 3', 'primary', '90 min'],
                        '16:00' => ['CS-201 (C)', 'Lab 1', 'success-green', '60 min'],
                    ],
                    'Saturday' => [],
                ];
                @endphp
                @foreach($slots as $slot)
                <tr class="hover:bg-surface-container-lowest/30 transition-colors">
                    <td class="py-3 px-4 font-mono text-xs text-on-surface-variant align-top">{{ $slot }}</td>
                    @foreach($days as $day)
                    <td class="py-2 px-2 align-top">
                        @if(isset($schedule[$day][$slot]))
                            @php $cls = $schedule[$day][$slot]; @endphp
                            <div class="class-block bg-{{ $cls[2] }}/15 border-{{ $cls[2] }}/30 text-{{ $cls[2] }} hover:bg-{{ $cls[2] }}/25">
                                <div class="font-bold">{{ $cls[0] }}</div>
                                <div class="font-normal text-[10px] opacity-80 mt-0.5">{{ $cls[1] }} · {{ $cls[3] }}</div>
                            </div>
                        @else
                            <div class="h-8"></div>
                        @endif
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Upcoming Classes This Week -->
<div class="glass-panel rounded-xl overflow-hidden">
    <div class="flex items-center justify-between px-5 py-3.5 border-b border-surface-border bg-surface-card/60">
        <h2 class="font-headline font-semibold text-base text-on-surface flex items-center gap-2">
            <span class="material-symbols-outlined text-primary" style="font-size:18px;">upcoming</span> Upcoming Classes This Week
        </h2>
    </div>
    <div class="divide-y divide-surface-border">
        @php
        $upcoming = [
            ['CS-405 (A)','Advanced Algorithms','Today','14:00–15:30','Room 405','tertiary','In 2h 30m'],
            ['CS-201 (C)','OOP Concepts','Today','16:00–17:00','Lab 1','success-green','In 4h'],
            ['CS-302 (B)','Data Structures','Tuesday','11:00–12:30','Room 402','secondary','Tomorrow'],
            ['CS-110 (D)','Discrete Mathematics','Thursday','10:00–11:00','Room 201','warning-amber','In 3 days'],
        ];
        @endphp
        @foreach($upcoming as $u)
        <div class="flex items-center gap-4 px-5 py-3.5 hover:bg-surface-container-lowest/40 transition-colors">
            <div class="w-2 h-2 rounded-full bg-{{ $u[5] }} shrink-0"></div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold text-on-surface">{{ $u[0] }}</span>
                    <span class="badge bg-surface-container-high text-on-surface-variant text-[10px]">{{ $u[2] }}</span>
                </div>
                <div class="text-xs text-on-surface-variant mt-0.5">{{ $u[1] }} · {{ $u[3] }} · {{ $u[4] }}</div>
            </div>
            <div class="text-right shrink-0">
                <div class="text-xs font-semibold text-{{ $u[5] }}">{{ $u[6] }}</div>
                <a href="{{ route('teacher.classes.start') }}" class="text-[10px] text-primary hover:underline">Start</a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
