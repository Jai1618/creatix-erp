@extends('student._layout')

@section('title', 'Attendance Percentage')
@section('breadcrumb', 'Attendance Percentage')

@section('content')

<div class="glass-panel rounded-2xl p-5 mb-6">
    <h2 class="text-base font-headline font-semibold text-on-surface mb-1">Attendance Percentage Breakdown</h2>
    <p class="text-xs text-on-surface-variant">Minimum required: <span class="text-warning-amber font-semibold">75%</span> to be eligible for examinations.</p>
</div>

{{-- Circular Progress Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @php
    $subjects = [
        ['code'=>'CS301','name'=>'Data Structures & Algorithms','teacher'=>'Dr. Alan Turing','present'=>38,'total'=>40,'pct'=>95,'col'=>'#818cf8'],
        ['code'=>'EE205','name'=>'Digital Logic Design','teacher'=>'Prof. Ada Lovelace','present'=>30,'total'=>34,'pct'=>88,'col'=>'#34d399'],
        ['code'=>'MA201','name'=>'Discrete Mathematics','teacher'=>'Prof. R. Kumar','present'=>36,'total'=>39,'pct'=>92,'col'=>'#fb923c'],
        ['code'=>'CS205','name'=>'Database Management','teacher'=>'Dr. J. Smith','present'=>27,'total'=>30,'pct'=>90,'col'=>'#818cf8'],
        ['code'=>'CS290','name'=>'Communication Skills','teacher'=>'Ms. Priya R.','present'=>19,'total'=>19,'pct'=>100,'col'=>'#34d399'],
    ];
    @endphp
    @foreach($subjects as $s)
    @php
    $circumference = 2 * 3.14159 * 32;
    $offset = $circumference - ($s['pct'] / 100) * $circumference;
    $statusText = $s['pct'] >= 90 ? 'Excellent' : ($s['pct'] >= 75 ? 'Safe' : 'At Risk');
    $statusClass = $s['pct'] >= 90 ? 'bg-success-green/10 text-success-green border-success-green/20' : ($s['pct'] >= 75 ? 'bg-warning-amber/10 text-warning-amber border-warning-amber/20' : 'bg-danger-red/10 text-danger-red border-danger-red/20');
    @endphp
    <div class="glass-panel rounded-2xl p-6 flex flex-col items-center text-center">
        {{-- Circular Progress --}}
        <div class="relative w-28 h-28 mb-4">
            <svg class="w-full h-full -rotate-90" viewBox="0 0 80 80">
                <circle cx="40" cy="40" r="32" fill="transparent" stroke="rgba(255,255,255,0.05)" stroke-width="7"/>
                <circle cx="40" cy="40" r="32" fill="transparent" stroke="{{ $s['col'] }}" stroke-width="7"
                    stroke-dasharray="{{ $circumference }}"
                    stroke-dashoffset="{{ $offset }}"
                    stroke-linecap="round"/>
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span class="text-xl font-headline font-bold text-on-surface">{{ $s['pct'] }}%</span>
                <span class="text-[9px] text-on-surface-variant">Attendance</span>
            </div>
        </div>

        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-primary/10 text-primary border border-primary/20 mb-2">{{ $s['code'] }}</span>
        <h3 class="text-sm font-headline font-semibold text-on-surface mb-1">{{ $s['name'] }}</h3>
        <p class="text-[11px] text-on-surface-variant mb-3">{{ $s['teacher'] }}</p>

        <div class="flex items-center gap-4 text-xs mb-3">
            <div class="text-center">
                <div class="font-bold text-success-green text-base">{{ $s['present'] }}</div>
                <div class="text-on-surface-variant text-[9px]">Present</div>
            </div>
            <div class="w-px h-8 bg-surface-border"></div>
            <div class="text-center">
                <div class="font-bold text-danger-red text-base">{{ $s['total'] - $s['present'] }}</div>
                <div class="text-on-surface-variant text-[9px]">Absent</div>
            </div>
            <div class="w-px h-8 bg-surface-border"></div>
            <div class="text-center">
                <div class="font-bold text-on-surface text-base">{{ $s['total'] }}</div>
                <div class="text-on-surface-variant text-[9px]">Total</div>
            </div>
        </div>

        <span class="badge {{ $statusClass }} border text-[10px]">{{ $statusText }}</span>

        @if($s['pct'] < 85)
        <div class="mt-3 p-2.5 rounded-lg bg-warning-amber/5 border border-warning-amber/20 text-[10px] text-warning-amber w-full">
            ⚠ Need {{ ceil(($s['total'] * 0.75 - $s['present']) / (1 - 0.75)) }} more classes to reach 75%
        </div>
        @endif
    </div>
    @endforeach

    {{-- Overall Card --}}
    <div class="glass-panel rounded-2xl p-6 flex flex-col items-center text-center bg-gradient-to-br from-primary/5 to-secondary/5 border-primary/20">
        <div class="relative w-28 h-28 mb-4">
            <svg class="w-full h-full -rotate-90" viewBox="0 0 80 80">
                <circle cx="40" cy="40" r="32" fill="transparent" stroke="rgba(255,255,255,0.05)" stroke-width="7"/>
                <circle cx="40" cy="40" r="32" fill="transparent" stroke="url(#overallGrad)" stroke-width="7"
                    stroke-dasharray="201.1" stroke-dashoffset="16.1" stroke-linecap="round"/>
                <defs>
                    <linearGradient id="overallGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#818cf8"/>
                        <stop offset="100%" stop-color="#34d399"/>
                    </linearGradient>
                </defs>
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span class="text-xl font-headline font-bold text-on-surface">92%</span>
                <span class="text-[9px] text-on-surface-variant">Overall</span>
            </div>
        </div>
        <h3 class="text-sm font-headline font-bold text-on-surface mb-1">Overall Attendance</h3>
        <p class="text-[11px] text-on-surface-variant mb-3">Semester 3 · All Subjects</p>
        <span class="badge bg-success-green/10 text-success-green border border-success-green/20 text-[10px]">Well Above Threshold</span>
    </div>
</div>
@endsection
