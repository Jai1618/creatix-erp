@extends('student._layout')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
{{-- Welcome Hero --}}
<div class="glass-panel rounded-2xl p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative overflow-hidden">
    <div class="absolute -right-16 -top-16 w-56 h-56 bg-primary/10 rounded-full blur-[60px] pointer-events-none"></div>
    <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-secondary/10 rounded-full blur-[50px] pointer-events-none"></div>
    <div class="relative z-10">
        <p class="text-xs font-semibold text-primary tracking-widest uppercase mb-1">Good Evening 👋</p>
        <h1 class="text-2xl md:text-3xl font-headline font-bold text-on-surface mb-2">Welcome back, <span class="text-primary">Aryan!</span></h1>
        <p class="text-sm text-on-surface-variant max-w-md">You have <span class="text-warning-amber font-semibold">2 assignments due</span> this week and your attendance is at <span class="text-success-green font-semibold">92%</span>. Keep it up!</p>
        <div class="flex flex-wrap gap-3 mt-4">
            <a href="{{ route('student.classes.today') }}" class="flex items-center gap-2 bg-primary/20 hover:bg-primary/30 border border-primary/30 text-primary text-xs font-semibold px-4 py-2 rounded-lg transition-colors">
                <span class="material-symbols-outlined" style="font-size:16px;">today</span> Today's Schedule
            </a>
            <a href="{{ route('student.assignments') }}" class="flex items-center gap-2 bg-surface-container hover:bg-surface-container-high border border-surface-border text-on-surface-variant text-xs font-semibold px-4 py-2 rounded-lg transition-colors">
                <span class="material-symbols-outlined" style="font-size:16px;">assignment</span> My Assignments
            </a>
        </div>
    </div>
    <div class="relative z-10 flex items-center gap-5 shrink-0">
        {{-- CGPA Ring --}}
        <div class="flex flex-col items-center">
            <div class="relative w-24 h-24">
                <svg class="w-full h-full -rotate-90" viewBox="0 0 80 80">
                    <circle cx="40" cy="40" r="32" fill="transparent" stroke="rgba(129,140,248,0.1)" stroke-width="7"/>
                    <circle cx="40" cy="40" r="32" fill="transparent" stroke="url(#cgpaGrad)" stroke-width="7" stroke-dasharray="201.1" stroke-dashoffset="40" stroke-linecap="round"/>
                    <defs>
                        <linearGradient id="cgpaGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#818cf8"/>
                            <stop offset="100%" stop-color="#34d399"/>
                        </linearGradient>
                    </defs>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-xl font-headline font-bold text-on-surface">8.4</span>
                    <span class="text-[9px] text-on-surface-variant uppercase tracking-wider font-semibold">CGPA</span>
                </div>
            </div>
            <span class="text-[10px] text-success-green font-semibold mt-1">↑ Top 15%</span>
        </div>
    </div>
</div>

{{-- Quick Stats --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div class="stat-card flex flex-col gap-2">
        <div class="flex justify-between items-start">
            <span class="text-[10px] text-on-surface-variant uppercase tracking-wider font-semibold">Attendance</span>
            <span class="material-symbols-outlined text-secondary" style="font-size:18px;">how_to_reg</span>
        </div>
        <div class="text-2xl font-headline font-bold text-on-surface">92<span class="text-base text-on-surface-variant">%</span></div>
        <div class="progress-bar"><div class="progress-fill bg-secondary" style="width:92%"></div></div>
        <span class="text-[10px] text-success-green">↑ +2% this month</span>
    </div>
    <div class="stat-card flex flex-col gap-2">
        <div class="flex justify-between items-start">
            <span class="text-[10px] text-on-surface-variant uppercase tracking-wider font-semibold">Assignments</span>
            <span class="material-symbols-outlined text-warning-amber" style="font-size:18px;">assignment_late</span>
        </div>
        <div class="text-2xl font-headline font-bold text-on-surface">2</div>
        <div class="text-[10px] text-warning-amber font-semibold">Due this week</div>
        <span class="text-[10px] text-on-surface-variant">5 submitted this month</span>
    </div>
    <div class="stat-card flex flex-col gap-2">
        <div class="flex justify-between items-start">
            <span class="text-[10px] text-on-surface-variant uppercase tracking-wider font-semibold">Fees Due</span>
            <span class="material-symbols-outlined text-danger-red" style="font-size:18px;">account_balance_wallet</span>
        </div>
        <div class="text-2xl font-headline font-bold text-on-surface">₹5,000</div>
        <a href="{{ route('student.fees.pay') }}" class="text-[10px] text-danger-red font-semibold hover:underline">Pay Now →</a>
        <span class="text-[10px] text-on-surface-variant">Due: Aug 15, 2024</span>
    </div>
    <div class="stat-card flex flex-col gap-2">
        <div class="flex justify-between items-start">
            <span class="text-[10px] text-on-surface-variant uppercase tracking-wider font-semibold">Current CGPA</span>
            <span class="material-symbols-outlined text-primary" style="font-size:18px;">school</span>
        </div>
        <div class="text-2xl font-headline font-bold text-on-surface">8.4</div>
        <div class="text-[10px] text-success-green font-semibold">↑ +0.2 from last sem</div>
        <span class="text-[10px] text-on-surface-variant">Rank #12 / 80</span>
    </div>
</div>

{{-- Main Grid --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Left: Enrolled Courses --}}
    <div class="lg:col-span-2 space-y-5">
        <div class="glass-panel rounded-2xl p-5">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-base font-headline font-semibold text-on-surface">My Enrolled Courses</h2>
                <a href="{{ route('student.progress') }}" class="text-xs text-primary hover:underline font-medium">View All</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach([
                    ['code'=>'CS301','name'=>'Data Structures & Algorithms','teacher'=>'Dr. Alan Turing','pct'=>65,'col'=>'primary','next'=>'Today, 2:00 PM'],
                    ['code'=>'EE205','name'=>'Digital Logic Design','teacher'=>'Prof. Ada Lovelace','pct'=>40,'col'=>'secondary','next'=>'Tomorrow, 10:00 AM'],
                    ['code'=>'MA201','name'=>'Discrete Mathematics','teacher'=>'Prof. R. Kumar','pct'=>78,'col'=>'tertiary','next'=>'Mon, 9:00 AM'],
                    ['code'=>'CS205','name'=>'Database Management','teacher'=>'Dr. J. Smith','pct'=>55,'col'=>'primary','next'=>'Wed, 11:00 AM'],
                ] as $c)
                <div class="bg-surface-container rounded-xl p-4 border border-surface-border hover:border-primary/30 transition-colors group cursor-pointer">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-[10px] font-bold tracking-wider uppercase px-2 py-0.5 rounded bg-{{ $c['col'] }}/10 text-{{ $c['col'] }} border border-{{ $c['col'] }}/20">{{ $c['code'] }}</span>
                    </div>
                    <h4 class="font-headline font-semibold text-sm text-on-surface mb-1 group-hover:text-primary transition-colors">{{ $c['name'] }}</h4>
                    <p class="text-[11px] text-on-surface-variant mb-3">{{ $c['teacher'] }}</p>
                    <div class="space-y-1 mb-2">
                        <div class="flex justify-between text-[10px]">
                            <span class="text-on-surface-variant">Progress</span>
                            <span class="font-semibold text-on-surface">{{ $c['pct'] }}%</span>
                        </div>
                        <div class="progress-bar"><div class="progress-fill bg-{{ $c['col'] }}" style="width:{{ $c['pct'] }}%"></div></div>
                    </div>
                    <div class="flex items-center gap-1.5 text-[10px] text-on-surface-variant">
                        <span class="material-symbols-outlined text-secondary" style="font-size:12px;">schedule</span>
                        Next: {{ $c['next'] }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Upcoming Assignments --}}
        <div class="glass-panel rounded-2xl p-5">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-base font-headline font-semibold text-on-surface">Upcoming Assignments</h2>
                <a href="{{ route('student.assignments') }}" class="text-xs text-primary hover:underline font-medium">View All</a>
            </div>
            <div class="space-y-2">
                @foreach([
                    ['icon'=>'description','bg'=>'danger-red','title'=>'Lab Report: Combinational Circuits','code'=>'EE205','due'=>'Due Today, 11:59 PM','duecol'=>'danger-red','status'=>'Submit','statusbg'=>'danger-red'],
                    ['icon'=>'code','bg'=>'warning-amber','title'=>'Project Phase 1: BST Implementation','code'=>'CS301','due'=>'Due in 2 days','duecol'=>'warning-amber','status'=>'In Progress','statusbg'=>'outline'],
                    ['icon'=>'calculate','bg'=>'primary','title'=>'Assignment 3: Graph Theory','code'=>'MA201','due'=>'Due in 5 days','duecol'=>'on-surface-variant','status'=>'Start','statusbg'=>'primary'],
                ] as $a)
                <div class="flex items-center justify-between p-3 rounded-xl bg-surface-container hover:bg-surface-container-high border border-surface-border hover:border-primary/20 transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-{{ $a['bg'] }}/10 flex items-center justify-center text-{{ $a['bg'] }} border border-{{ $a['bg'] }}/20 shrink-0">
                            <span class="material-symbols-outlined" style="font-size:18px;">{{ $a['icon'] }}</span>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-on-surface">{{ $a['title'] }}</h4>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-[9px] font-bold uppercase px-1.5 py-0.5 rounded bg-primary/10 text-primary">{{ $a['code'] }}</span>
                                <span class="text-[10px] text-{{ $a['duecol'] }}">{{ $a['due'] }}</span>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('student.assignments.submit') }}" class="text-[10px] font-semibold px-3 py-1.5 rounded-lg bg-{{ $a['statusbg'] }}/10 text-{{ $a['statusbg'] }} border border-{{ $a['statusbg'] }}/20 hover:bg-{{ $a['statusbg'] }}/20 transition-colors whitespace-nowrap">{{ $a['status'] }}</a>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Right: Schedule + Notices --}}
    <div class="space-y-5">
        {{-- Today's Schedule --}}
        <div class="glass-panel rounded-2xl p-5">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-sm font-headline font-semibold text-on-surface">Today's Schedule</h2>
                <a href="{{ route('student.classes.today') }}" class="text-[10px] text-primary hover:underline">Full View</a>
            </div>
            <div class="space-y-3">
                @foreach([
                    ['time'=>'10:00 – 11:30 AM','name'=>'Database Systems','room'=>'Room 304','teacher'=>'Dr. Smith','active'=>true],
                    ['time'=>'02:00 – 03:00 PM','name'=>'DS & Algo Lab','room'=>'Lab 2','teacher'=>'Dr. Turing','active'=>false],
                    ['time'=>'04:00 – 05:00 PM','name'=>'Digital Logic','room'=>'Room 201','teacher'=>'Prof. Lovelace','active'=>false],
                ] as $cls)
                <div class="flex gap-3 items-start">
                    <div class="flex flex-col items-center shrink-0 pt-1">
                        <div class="w-2.5 h-2.5 rounded-full {{ $cls['active'] ? 'bg-secondary border-2 border-secondary/50 shadow-[0_0_6px_rgba(52,211,153,0.5)]' : 'bg-surface-border border border-outline' }}"></div>
                        <div class="w-px flex-1 bg-surface-border mt-1 h-8"></div>
                    </div>
                    <div class="pb-3 flex-1">
                        <div class="text-[9px] font-semibold {{ $cls['active'] ? 'text-secondary' : 'text-on-surface-variant' }} mb-0.5">
                            {{ $cls['active'] ? '● NOW · ' : '' }}{{ $cls['time'] }}
                        </div>
                        <div class="text-xs font-semibold text-on-surface">{{ $cls['name'] }}</div>
                        <div class="text-[10px] text-on-surface-variant">{{ $cls['teacher'] }} · {{ $cls['room'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Notice Board --}}
        <div class="glass-panel rounded-2xl p-5">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-sm font-headline font-semibold text-on-surface">Notice Board</h2>
                <a href="{{ route('student.notifications') }}" class="text-[10px] text-primary hover:underline">All</a>
            </div>
            <div class="space-y-4">
                @foreach([
                    ['dot'=>'danger-red','text'=>'Mid-Semester Exam schedule has been published.','time'=>'2 hrs ago · Exam Dept'],
                    ['dot'=>'primary','text'=>'Registration open for Hackathon 2024.','time'=>'Yesterday · Student Council'],
                    ['dot'=>'warning-amber','text'=>'Fee payment deadline extended to Aug 20.','time'=>'2 days ago · Accounts'],
                ] as $n)
                <div class="flex gap-3 items-start group cursor-pointer">
                    <div class="w-2 h-2 rounded-full bg-{{ $n['dot'] }} mt-1.5 shrink-0"></div>
                    <div>
                        <p class="text-xs text-on-surface group-hover:text-primary transition-colors">{{ $n['text'] }}</p>
                        <p class="text-[10px] text-on-surface-variant mt-0.5">{{ $n['time'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Quick Fee Status --}}
        <div class="glass-panel rounded-2xl p-5">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-sm font-headline font-semibold text-on-surface">Fee Status</h2>
                <a href="{{ route('student.fees') }}" class="text-[10px] text-primary hover:underline">Details</a>
            </div>
            <div class="flex justify-between text-xs mb-2">
                <span class="text-on-surface-variant">Total Paid</span>
                <span class="font-semibold text-success-green">₹45,000</span>
            </div>
            <div class="flex justify-between text-xs mb-3">
                <span class="text-on-surface-variant">Remaining</span>
                <span class="font-semibold text-danger-red">₹5,000</span>
            </div>
            <div class="progress-bar mb-3"><div class="progress-fill bg-gradient-to-r from-primary to-secondary" style="width:90%"></div></div>
            <a href="{{ route('student.fees.pay') }}" class="w-full flex items-center justify-center gap-2 bg-primary/20 hover:bg-primary/30 border border-primary/30 text-primary text-xs font-semibold py-2 rounded-lg transition-colors">
                <span class="material-symbols-outlined" style="font-size:14px;">credit_card</span> Pay ₹5,000 Now
            </a>
        </div>
    </div>
</div>
@endsection