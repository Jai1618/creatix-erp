@extends('student._layout')

@section('title', 'Completed Modules')
@section('breadcrumb', 'Completed Modules')

@section('content')

{{-- Summary --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @foreach([
        ['label'=>'Modules Done','val'=>'30','icon'=>'check_circle','col'=>'success-green'],
        ['label'=>'In Progress','val'=>'8','icon'=>'pending','col'=>'warning-amber'],
        ['label'=>'Credits Earned','val'=>'36','icon'=>'workspace_premium','col'=>'primary'],
        ['label'=>'Avg. Score','val'=>'84%','icon'=>'grade','col'=>'secondary'],
    ] as $s)
    <div class="stat-card flex flex-col gap-2">
        <div class="flex justify-between items-start">
            <span class="text-[10px] text-on-surface-variant uppercase tracking-wider font-semibold">{{ $s['label'] }}</span>
            <span class="material-symbols-outlined text-{{ $s['col'] }}" style="font-size:18px;">{{ $s['icon'] }}</span>
        </div>
        <div class="text-2xl font-headline font-bold text-on-surface">{{ $s['val'] }}</div>
    </div>
    @endforeach
</div>

{{-- Modules List --}}
<div class="glass-panel rounded-2xl p-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <h2 class="text-base font-headline font-semibold text-on-surface">Module Completion Log</h2>
        <div class="flex gap-2">
            <select class="bg-surface-container border border-surface-border text-on-surface text-xs rounded-lg px-3 py-1.5 focus:outline-none focus:border-primary/50">
                <option>All Courses</option>
                <option>CS301</option>
                <option>EE205</option>
                <option>MA201</option>
                <option>CS205</option>
            </select>
            <select class="bg-surface-container border border-surface-border text-on-surface text-xs rounded-lg px-3 py-1.5 focus:outline-none focus:border-primary/50">
                <option>All Status</option>
                <option>Completed</option>
                <option>In Progress</option>
            </select>
        </div>
    </div>

    <div class="space-y-2">
        @php
        $modules = [
            ['code'=>'CS301','m'=>'M1','name'=>'Arrays & Strings','date'=>'10 Jul 2024','score'=>92,'status'=>'completed'],
            ['code'=>'CS301','m'=>'M2','name'=>'Linked Lists','date'=>'15 Jul 2024','score'=>88,'status'=>'completed'],
            ['code'=>'MA201','m'=>'M1','name'=>'Set Theory & Logic','date'=>'12 Jul 2024','score'=>95,'status'=>'completed'],
            ['code'=>'CS205','m'=>'M1','name'=>'ER Model & Database Design','date'=>'8 Jul 2024','score'=>78,'status'=>'completed'],
            ['code'=>'EE205','m'=>'M1','name'=>'Number Systems','date'=>'5 Jul 2024','score'=>90,'status'=>'completed'],
            ['code'=>'CS301','m'=>'M3','name'=>'Stacks & Queues','date'=>'18 Jul 2024','score'=>85,'status'=>'completed'],
            ['code'=>'MA201','m'=>'M2','name'=>'Relations & Functions','date'=>'14 Jul 2024','score'=>91,'status'=>'completed'],
            ['code'=>'CS205','m'=>'M2','name'=>'Relational Model & SQL Basics','date'=>'11 Jul 2024','score'=>82,'status'=>'completed'],
            ['code'=>'EE205','m'=>'M2','name'=>'Boolean Algebra','date'=>'9 Jul 2024','score'=>75,'status'=>'completed'],
            ['code'=>'CS301','m'=>'M4','name'=>'Trees – BST & AVL','date'=>'In Progress','score'=>null,'status'=>'inprogress'],
        ];
        @endphp

        @foreach($modules as $m)
        <div class="flex items-center gap-4 p-3.5 rounded-xl bg-surface-container border border-surface-border hover:border-primary/20 transition-all">
            {{-- Status Icon --}}
            <div class="w-9 h-9 rounded-xl {{ $m['status'] === 'completed' ? 'bg-success-green/10 border-success-green/20 border' : 'bg-warning-amber/10 border-warning-amber/20 border' }} flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined {{ $m['status'] === 'completed' ? 'text-success-green' : 'text-warning-amber' }}" style="font-size:18px;">
                    {{ $m['status'] === 'completed' ? 'check_circle' : 'pending' }}
                </span>
            </div>

            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-0.5">
                    <span class="text-[9px] font-bold uppercase bg-primary/10 text-primary border border-primary/20 px-1.5 py-0.5 rounded">{{ $m['code'] }}</span>
                    <span class="text-[9px] text-on-surface-variant font-mono">{{ $m['m'] }}</span>
                    <h4 class="text-xs font-semibold text-on-surface truncate">{{ $m['name'] }}</h4>
                </div>
                <div class="flex items-center gap-3 text-[10px] text-on-surface-variant">
                    <span class="flex items-center gap-1">
                        <span class="material-symbols-outlined" style="font-size:11px;font-variation-settings:'FILL' 0;">calendar_today</span>
                        {{ $m['date'] }}
                    </span>
                </div>
            </div>

            {{-- Score --}}
            <div class="text-right shrink-0">
                @if($m['score'] !== null)
                <div class="text-base font-headline font-bold {{ $m['score'] >= 85 ? 'text-success-green' : ($m['score'] >= 70 ? 'text-warning-amber' : 'text-danger-red') }}">{{ $m['score'] }}%</div>
                <div class="text-[9px] text-on-surface-variant">Quiz Score</div>
                @else
                <span class="badge bg-warning-amber/10 text-warning-amber border border-warning-amber/20 text-[9px]">In Progress</span>
                @endif
            </div>

            {{-- Certificate Icon --}}
            @if($m['status'] === 'completed')
            <button class="p-1.5 rounded-lg hover:bg-surface-container-high transition-colors" title="Download Certificate">
                <span class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-colors" style="font-size:18px;">workspace_premium</span>
            </button>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endsection
