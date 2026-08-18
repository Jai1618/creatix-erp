@extends('student._layout')

@section('title', 'Attendance Overview')
@section('breadcrumb', 'Attendance')

@section('content')

{{-- Header Stats --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @foreach([
        ['label'=>'Overall Attendance','val'=>'92%','icon'=>'how_to_reg','col'=>'secondary','sub'=>'Above 75% threshold'],
        ['label'=>'Classes Present','val'=>'138','icon'=>'check_circle','col'=>'success-green','sub'=>'Out of 150 total'],
        ['label'=>'Classes Absent','val'=>'12','icon'=>'cancel','col'=>'danger-red','sub'=>'This semester'],
        ['label'=>'Leaves Approved','val'=>'3','icon'=>'event_busy','col'=>'warning-amber','sub'=>'This month'],
    ] as $s)
    <div class="stat-card flex flex-col gap-2">
        <div class="flex justify-between items-start">
            <span class="text-[10px] text-on-surface-variant uppercase tracking-wider font-semibold">{{ $s['label'] }}</span>
            <span class="material-symbols-outlined text-{{ $s['col'] }}" style="font-size:18px;">{{ $s['icon'] }}</span>
        </div>
        <div class="text-2xl font-headline font-bold text-on-surface">{{ $s['val'] }}</div>
        <span class="text-[10px] text-on-surface-variant">{{ $s['sub'] }}</span>
    </div>
    @endforeach
</div>

{{-- Subject-wise Attendance --}}
<div class="glass-panel rounded-2xl p-5">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-base font-headline font-semibold text-on-surface">Subject-wise Attendance</h2>
        <a href="{{ route('student.attendance.percentage') }}" class="text-xs text-primary hover:underline">Detailed View</a>
    </div>
    <div class="space-y-4">
        @foreach([
            ['code'=>'CS301','name'=>'Data Structures & Algorithms','present'=>38,'total'=>40,'pct'=>95,'status'=>'Excellent'],
            ['code'=>'EE205','name'=>'Digital Logic Design','present'=>30,'total'=>34,'pct'=>88,'status'=>'Good'],
            ['code'=>'MA201','name'=>'Discrete Mathematics','present'=>36,'total'=>39,'pct'=>92,'status'=>'Excellent'],
            ['code'=>'CS205','name'=>'Database Management','present'=>27,'total'=>30,'pct'=>90,'status'=>'Good'],
            ['code'=>'CS290','name'=>'Communication Skills','present'=>19,'total'=>19,'pct'=>100,'status'=>'Perfect'],
        ] as $s)
        <div class="p-4 rounded-xl bg-surface-container border border-surface-border">
            <div class="flex items-center justify-between mb-2">
                <div class="flex items-center gap-2">
                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-primary/10 text-primary border border-primary/20">{{ $s['code'] }}</span>
                    <span class="text-sm font-medium text-on-surface">{{ $s['name'] }}</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xs text-on-surface-variant">{{ $s['present'] }}/{{ $s['total'] }} classes</span>
                    <span class="text-sm font-bold {{ $s['pct'] >= 90 ? 'text-success-green' : ($s['pct'] >= 75 ? 'text-warning-amber' : 'text-danger-red') }}">{{ $s['pct'] }}%</span>
                    <span class="badge {{ $s['pct'] >= 90 ? 'bg-success-green/10 text-success-green border border-success-green/20' : 'bg-warning-amber/10 text-warning-amber border border-warning-amber/20' }} text-[9px]">{{ $s['status'] }}</span>
                </div>
            </div>
            <div class="progress-bar">
                <div class="progress-fill {{ $s['pct'] >= 90 ? 'bg-success-green' : ($s['pct'] >= 75 ? 'bg-warning-amber' : 'bg-danger-red') }}" style="width:{{ $s['pct'] }}%"></div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- Monthly Calendar Heatmap --}}
<div class="glass-panel rounded-2xl p-5">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-base font-headline font-semibold text-on-surface">Attendance Calendar – July 2024</h2>
        <div class="flex gap-2">
            <button class="p-1.5 rounded-lg hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined text-on-surface-variant" style="font-size:18px;font-variation-settings:'FILL' 0;">chevron_left</span>
            </button>
            <button class="p-1.5 rounded-lg hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined text-on-surface-variant" style="font-size:18px;font-variation-settings:'FILL' 0;">chevron_right</span>
            </button>
        </div>
    </div>
    <div class="grid grid-cols-7 gap-1 mb-2">
        @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $d)
        <div class="text-center text-[10px] font-semibold text-on-surface-variant py-1">{{ $d }}</div>
        @endforeach
    </div>
    <div class="grid grid-cols-7 gap-1">
        {{-- Empty cells for start of month --}}
        @for($i = 0; $i < 1; $i++)
        <div></div>
        @endfor
        @php
        $statuses = ['present','present','present','weekend','weekend','present','absent','present','present','present','weekend','weekend','present','present','late','present','present','weekend','weekend','present','present','present','absent','present','weekend','weekend','present','present','present','present','present'];
        @endphp
        @foreach($statuses as $idx => $status)
        <div class="aspect-square rounded-lg flex items-center justify-center text-[10px] font-semibold
            {{ $status === 'present' ? 'bg-success-green/20 text-success-green border border-success-green/30' :
               ($status === 'absent' ? 'bg-danger-red/20 text-danger-red border border-danger-red/30' :
               ($status === 'late' ? 'bg-warning-amber/20 text-warning-amber border border-warning-amber/30' :
               'bg-surface-container text-on-surface-variant border border-surface-border')) }}">
            {{ $idx + 1 }}
        </div>
        @endforeach
    </div>
    <div class="flex items-center gap-4 mt-4 text-[10px] text-on-surface-variant">
        <div class="flex items-center gap-1.5"><div class="w-3 h-3 rounded-sm bg-success-green/20 border border-success-green/30"></div> Present</div>
        <div class="flex items-center gap-1.5"><div class="w-3 h-3 rounded-sm bg-danger-red/20 border border-danger-red/30"></div> Absent</div>
        <div class="flex items-center gap-1.5"><div class="w-3 h-3 rounded-sm bg-warning-amber/20 border border-warning-amber/30"></div> Late</div>
        <div class="flex items-center gap-1.5"><div class="w-3 h-3 rounded-sm bg-surface-container border border-surface-border"></div> Weekend</div>
    </div>
</div>

{{-- Quick Links --}}
<div class="flex flex-wrap gap-3">
    <a href="{{ route('student.attendance.record') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-primary/10 hover:bg-primary/20 border border-primary/20 text-primary text-sm font-medium transition-colors">
        <span class="material-symbols-outlined" style="font-size:16px;">event_note</span> View Detailed Record
    </a>
    <a href="{{ route('student.attendance.percentage') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container hover:bg-surface-container-high border border-surface-border text-on-surface-variant text-sm font-medium transition-colors">
        <span class="material-symbols-outlined" style="font-size:16px;">donut_large</span> Percentage Breakdown
    </a>
</div>
@endsection
