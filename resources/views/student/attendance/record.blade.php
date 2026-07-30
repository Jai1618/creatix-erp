@extends('student._layout')

@section('title', 'Attendance Record')
@section('breadcrumb', 'Attendance Record')

@section('header-actions')
<div class="flex gap-2">
    <select class="bg-surface-container border border-surface-border text-on-surface text-xs rounded-lg px-3 py-1.5 focus:outline-none focus:border-primary/50">
        <option>All Subjects</option>
        <option>CS301 – Data Structures</option>
        <option>EE205 – Digital Logic</option>
        <option>MA201 – Discrete Math</option>
        <option>CS205 – Database</option>
    </select>
    <select class="bg-surface-container border border-surface-border text-on-surface text-xs rounded-lg px-3 py-1.5 focus:outline-none focus:border-primary/50">
        <option>July 2024</option>
        <option>June 2024</option>
        <option>May 2024</option>
    </select>
</div>
@endsection

@section('content')

{{-- Summary Bar --}}
<div class="glass-panel rounded-2xl p-5">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-headline font-semibold text-on-surface">Detailed Attendance Record</h2>
            <p class="text-xs text-on-surface-variant mt-0.5">Showing records for July 2024 · All Subjects</p>
        </div>
        <div class="flex gap-3">
            <div class="text-center">
                <div class="text-lg font-headline font-bold text-success-green">27</div>
                <div class="text-[9px] text-on-surface-variant uppercase tracking-wider">Present</div>
            </div>
            <div class="w-px bg-surface-border"></div>
            <div class="text-center">
                <div class="text-lg font-headline font-bold text-danger-red">2</div>
                <div class="text-[9px] text-on-surface-variant uppercase tracking-wider">Absent</div>
            </div>
            <div class="w-px bg-surface-border"></div>
            <div class="text-center">
                <div class="text-lg font-headline font-bold text-warning-amber">1</div>
                <div class="text-[9px] text-on-surface-variant uppercase tracking-wider">Late</div>
            </div>
            <div class="w-px bg-surface-border"></div>
            <div class="text-center">
                <div class="text-lg font-headline font-bold text-primary">93%</div>
                <div class="text-[9px] text-on-surface-variant uppercase tracking-wider">Rate</div>
            </div>
        </div>
    </div>
</div>

{{-- Attendance Table --}}
<div class="glass-panel rounded-2xl p-5">
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="border-b border-surface-border">
                    <th class="text-left py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider">Date</th>
                    <th class="text-left py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider">Day</th>
                    <th class="text-left py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider">Subject</th>
                    <th class="text-left py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider">Time</th>
                    <th class="text-left py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider">Teacher</th>
                    <th class="text-center py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider">Status</th>
                    <th class="text-left py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider">Remark</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-border">
                @php
                $records = [
                    ['date'=>'24 Jul','day'=>'Wed','sub'=>'CS301','subname'=>'Data Structures','time'=>'2:00 PM','teacher'=>'Dr. Turing','status'=>'present','remark'=>'—'],
                    ['date'=>'24 Jul','day'=>'Wed','sub'=>'CS205','subname'=>'Database Mgmt','time'=>'11:00 AM','teacher'=>'Dr. Smith','status'=>'present','remark'=>'—'],
                    ['date'=>'23 Jul','day'=>'Tue','sub'=>'EE205','subname'=>'Digital Logic','time'=>'10:00 AM','teacher'=>'Prof. Lovelace','status'=>'present','remark'=>'—'],
                    ['date'=>'22 Jul','day'=>'Mon','sub'=>'MA201','subname'=>'Discrete Math','time'=>'9:00 AM','teacher'=>'Prof. Kumar','status'=>'absent','remark'=>'Medical Leave'],
                    ['date'=>'22 Jul','day'=>'Mon','sub'=>'CS301','subname'=>'Data Structures','time'=>'2:00 PM','teacher'=>'Dr. Turing','status'=>'present','remark'=>'—'],
                    ['date'=>'19 Jul','day'=>'Fri','sub'=>'CS290','subname'=>'Communication','time'=>'4:00 PM','teacher'=>'Ms. Priya R.','status'=>'late','remark'=>'Arrived 15 min late'],
                    ['date'=>'18 Jul','day'=>'Thu','sub'=>'CS205','subname'=>'Database Mgmt','time'=>'11:00 AM','teacher'=>'Dr. Smith','status'=>'present','remark'=>'—'],
                    ['date'=>'17 Jul','day'=>'Wed','sub'=>'EE205','subname'=>'Digital Logic','time'=>'10:00 AM','teacher'=>'Prof. Lovelace','status'=>'present','remark'=>'—'],
                    ['date'=>'16 Jul','day'=>'Tue','sub'=>'MA201','subname'=>'Discrete Math','time'=>'9:00 AM','teacher'=>'Prof. Kumar','status'=>'present','remark'=>'—'],
                    ['date'=>'15 Jul','day'=>'Mon','sub'=>'CS301','subname'=>'Data Structures','time'=>'2:00 PM','teacher'=>'Dr. Turing','status'=>'absent','remark'=>'Unexcused'],
                ];
                @endphp
                @foreach($records as $r)
                <tr class="hover:bg-surface-container transition-colors">
                    <td class="py-3 font-medium text-on-surface">{{ $r['date'] }}</td>
                    <td class="py-3 text-on-surface-variant">{{ $r['day'] }}</td>
                    <td class="py-3">
                        <div class="flex flex-col">
                            <span class="font-semibold text-primary text-[10px]">{{ $r['sub'] }}</span>
                            <span class="text-on-surface-variant text-[10px]">{{ $r['subname'] }}</span>
                        </div>
                    </td>
                    <td class="py-3 text-on-surface-variant">{{ $r['time'] }}</td>
                    <td class="py-3 text-on-surface-variant">{{ $r['teacher'] }}</td>
                    <td class="py-3 text-center">
                        @if($r['status'] === 'present')
                            <span class="badge bg-success-green/10 text-success-green border border-success-green/20">Present</span>
                        @elseif($r['status'] === 'absent')
                            <span class="badge bg-danger-red/10 text-danger-red border border-danger-red/20">Absent</span>
                        @else
                            <span class="badge bg-warning-amber/10 text-warning-amber border border-warning-amber/20">Late</span>
                        @endif
                    </td>
                    <td class="py-3 text-on-surface-variant text-[11px]">{{ $r['remark'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{-- Pagination --}}
    <div class="flex items-center justify-between mt-4 pt-4 border-t border-surface-border">
        <span class="text-xs text-on-surface-variant">Showing 1–10 of 150 records</span>
        <div class="flex gap-1">
            <button class="px-3 py-1.5 text-xs rounded-lg bg-surface-container border border-surface-border text-on-surface-variant hover:border-primary/30 transition-colors">← Prev</button>
            <button class="px-3 py-1.5 text-xs rounded-lg bg-primary text-white font-semibold">1</button>
            <button class="px-3 py-1.5 text-xs rounded-lg bg-surface-container border border-surface-border text-on-surface-variant hover:border-primary/30 transition-colors">2</button>
            <button class="px-3 py-1.5 text-xs rounded-lg bg-surface-container border border-surface-border text-on-surface-variant hover:border-primary/30 transition-colors">3</button>
            <button class="px-3 py-1.5 text-xs rounded-lg bg-surface-container border border-surface-border text-on-surface-variant hover:border-primary/30 transition-colors">Next →</button>
        </div>
    </div>
</div>
@endsection
