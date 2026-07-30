@extends('admin.layout')
@section('title', 'Attendance Report')
@php $activePage = 'student-attendance'; $pageTitle = 'Student Attendance Report'; @endphp
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Student Attendance Report</h2>
        <p class="text-slate-400 text-sm mt-1">Daily attendance overview and percentage breakdown</p>
    </div>
    <div class="flex gap-3">
        <select id="selectStudent" class="bg-[#1A1A2E] border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2">
            <option>Arjun Kapoor (CX-23001)</option>
            <option>Priya Sharma (CX-23042)</option>
            <option>Rahul Menon (CX-23105)</option>
        </select>
        <select id="selectMonth" class="bg-[#1A1A2E] border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2">
            <option>July 2026</option>
            <option>June 2026</option>
            <option>May 2026</option>
        </select>
    </div>
</div>

{{-- Attendance Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach([['Present Days','22 Days','check_circle','emerald'],['Absent Days','2 Days','cancel','red'],['Late Marks','1 Day','schedule','amber'],['Percentage','92%','bar_chart','indigo']] as [$l,$v,$i,$c])
    <div class="glass-card rounded-xl p-5">
        <div class="flex items-center justify-between">
            <div><p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ $l }}</p><h3 class="font-headline text-2xl font-bold text-white mt-1.5">{{ $v }}</h3></div>
            <div class="p-2.5 bg-{{ $c }}-500/10 rounded-xl"><span class="material-symbols-outlined text-{{ $c }}-400 text-[22px]">{{ $i }}</span></div>
        </div>
    </div>
    @endforeach
</div>

{{-- Calendar Attendance Log --}}
<div class="glass-card rounded-xl p-6">
    <h3 class="font-headline font-bold text-white mb-6">July 2026 Attendance Calendar</h3>
    <div class="grid grid-cols-7 gap-2 text-center text-xs font-bold text-slate-400 uppercase mb-4">
        <div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div><div>Sun</div>
    </div>
    <div class="grid grid-cols-7 gap-2">
        @for($day=1; $day<=31; $day++)
            @php 
                $status = 'present';
                if (in_array($day, [5, 12, 19, 26])) $status = 'sunday';
                elseif (in_array($day, [7, 18])) $status = 'absent';
                elseif ($day == 14) $status = 'late';
                elseif ($day > 19) $status = 'future';
                
                $color = match($status) {
                    'present' => 'bg-emerald-500/15 border-emerald-500/30 text-emerald-400',
                    'absent'  => 'bg-red-500/15 border-red-500/30 text-red-400',
                    'late'    => 'bg-amber-500/15 border-amber-500/30 text-amber-400',
                    'sunday'  => 'bg-white/5 border-white/10 text-slate-500',
                    'future'  => 'bg-transparent border-white/5 text-slate-700'
                };
            @endphp
            <div class="border rounded-xl p-3 h-20 flex flex-col justify-between {{ $color }}">
                <span class="text-xs font-bold">{{ $day }}</span>
                <span class="text-[9px] uppercase font-extrabold tracking-wider">
                    @if($status === 'present')Present
                    @elseif($status === 'absent')Absent
                    @elseif($status === 'late')Late
                    @elseif($status === 'sunday')Sun
                    @else—@endif
                </span>
            </div>
        @endfor
    </div>
</div>
@endsection
