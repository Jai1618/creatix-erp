@php $active = 'classes.batches'; @endphp
@extends('teacher._layout')

@section('title', 'Batch-wise Classes')
@section('breadcrumb', 'Batch-wise Classes')

@section('header-actions')
<a href="{{ route('teacher.classes.start') }}" class="bg-primary text-on-primary text-xs font-semibold py-2 px-4 rounded-lg hover:bg-primary-container transition-colors flex items-center gap-1.5">
    <span class="material-symbols-outlined" style="font-size:14px;">play_circle</span>
    <span class="hidden sm:inline">Start Class</span>
</a>
@endsection

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
    <div>
        <h1 class="font-headline font-bold text-2xl text-on-surface">Batch-wise Classes</h1>
        <p class="text-on-surface-variant text-sm mt-0.5">Manage and view all your assigned batches</p>
    </div>
    <select class="bg-surface-card border border-surface-border rounded-lg py-2 px-3 text-sm text-on-surface focus:outline-none focus:border-primary">
        <option>All Subjects</option><option>CS-101</option><option>CS-201</option><option>CS-302</option><option>CS-405</option>
    </select>
</div>

<!-- Summary -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-headline font-bold text-primary">5</div><div class="text-xs text-on-surface-variant mt-1">Total Batches</div></div>
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-headline font-bold text-secondary">120</div><div class="text-xs text-on-surface-variant mt-1">Total Students</div></div>
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-headline font-bold text-success-green">3</div><div class="text-xs text-on-surface-variant mt-1">Active Today</div></div>
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-headline font-bold text-warning-amber">87%</div><div class="text-xs text-on-surface-variant mt-1">Avg Attendance</div></div>
</div>

<!-- Batch Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @php
    $batches = [
        ['code'=>'CS-101','name'=>'Intro to Programming','batch'=>'Batch A','students'=>42,'room'=>'Lab 3','time'=>'09:00–10:30','days'=>'Mon, Wed, Fri','att'=>89,'status'=>'active','completed'=>18,'total'=>30],
        ['code'=>'CS-302','name'=>'Data Structures','batch'=>'Batch B','students'=>38,'room'=>'Room 402','time'=>'11:00–12:30','days'=>'Tue, Thu','att'=>82,'status'=>'active','completed'=>12,'total'=>24],
        ['code'=>'CS-405','name'=>'Advanced Algorithms','batch'=>'Batch A','students'=>35,'room'=>'Room 405','time'=>'14:00–15:30','days'=>'Mon, Wed','att'=>91,'status'=>'upcoming','completed'=>8,'total'=>20],
        ['code'=>'CS-201','name'=>'OOP Concepts','batch'=>'Batch C','students'=>40,'room'=>'Lab 1','time'=>'16:00–17:00','days'=>'Tue, Fri','att'=>85,'status'=>'active','completed'=>14,'total'=>28],
        ['code'=>'CS-110','name'=>'Discrete Mathematics','batch'=>'Batch D','students'=>45,'room'=>'Room 201','time'=>'10:00–11:00','days'=>'Mon, Thu','att'=>78,'status'=>'active','completed'=>10,'total'=>22],
    ];
    @endphp
    @foreach($batches as $b)
    <div class="glass-panel rounded-xl overflow-hidden hover:border-primary/40 transition-all">
        <div class="px-5 py-4 border-b border-surface-border flex items-center justify-between bg-surface-card/50">
            <div>
                <div class="font-headline font-bold text-base text-on-surface">{{ $b['code'] }}</div>
                <div class="text-xs text-on-surface-variant">{{ $b['name'] }}</div>
            </div>
            <div class="flex flex-col items-end gap-1">
                <span class="badge {{ $b['status']==='active'?'bg-success-green/10 text-success-green':'bg-warning-amber/10 text-warning-amber' }} text-[10px]">{{ ucfirst($b['status']) }}</span>
                <span class="badge bg-primary/10 text-primary text-[10px]">{{ $b['batch'] }}</span>
            </div>
        </div>
        <div class="p-5 space-y-3">
            <div class="grid grid-cols-2 gap-2">
                <div class="flex items-center gap-2 text-xs text-on-surface-variant"><span class="material-symbols-outlined" style="font-size:15px;">person</span>{{ $b['students'] }} Students</div>
                <div class="flex items-center gap-2 text-xs text-on-surface-variant"><span class="material-symbols-outlined" style="font-size:15px;">room</span>{{ $b['room'] }}</div>
                <div class="flex items-center gap-2 text-xs text-on-surface-variant"><span class="material-symbols-outlined" style="font-size:15px;">schedule</span>{{ $b['time'] }}</div>
                <div class="flex items-center gap-2 text-xs text-on-surface-variant"><span class="material-symbols-outlined" style="font-size:15px;">calendar_today</span>{{ $b['days'] }}</div>
            </div>
            <div class="pt-2 border-t border-surface-border">
                <div class="flex justify-between mb-1"><span class="text-xs text-on-surface-variant">Attendance Rate</span><span class="text-xs font-semibold {{ $b['att']>=85?'text-success-green':'text-warning-amber' }}">{{ $b['att'] }}%</span></div>
                <div class="progress-bar"><div class="progress-fill {{ $b['att']>=85?'bg-success-green':'bg-warning-amber' }}" style="width:{{ $b['att'] }}%;"></div></div>
            </div>
            <div class="pt-2 border-t border-surface-border">
                <div class="flex justify-between mb-1"><span class="text-xs text-on-surface-variant">Classes Completed</span><span class="text-xs font-semibold text-primary">{{ $b['completed'] }}/{{ $b['total'] }}</span></div>
                <div class="progress-bar"><div class="progress-fill bg-primary" style="width:{{ round(($b['completed']/$b['total'])*100) }}%;"></div></div>
            </div>
            <div class="flex gap-2 pt-1">
                <a href="{{ route('teacher.attendance.student') }}" class="flex-1 text-center py-1.5 text-xs font-medium bg-surface-container hover:bg-surface-container-high border border-surface-border rounded-lg transition-colors text-on-surface-variant hover:text-on-surface">Take Attendance</a>
                <a href="{{ route('teacher.classes.start') }}" class="flex-1 text-center py-1.5 text-xs font-semibold bg-primary/15 hover:bg-primary/25 text-primary rounded-lg transition-colors border border-primary/20">Start Class</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
