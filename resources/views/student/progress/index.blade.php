@extends('student._layout')

@section('title', 'Course Progress')
@section('breadcrumb', 'Course Progress')

@section('content')

{{-- Overall Progress Bar --}}
<div class="glass-panel rounded-2xl p-6 relative overflow-hidden">
    <div class="absolute -right-10 -top-10 w-40 h-40 bg-primary/10 rounded-full blur-[50px]"></div>
    <div class="relative z-10 flex flex-col md:flex-row gap-6 items-center">
        <div class="flex-1">
            <p class="text-xs font-semibold text-primary tracking-widest uppercase mb-1">Semester 3 Progress</p>
            <h2 class="text-xl font-headline font-bold text-on-surface mb-3">You've completed <span class="text-primary">62%</span> of your curriculum</h2>
            <div class="progress-bar h-3 mb-2">
                <div class="progress-fill h-full bg-gradient-to-r from-primary to-secondary" style="width:62%"></div>
            </div>
            <div class="flex justify-between text-xs text-on-surface-variant">
                <span>0 modules</span>
                <span class="font-semibold text-primary">62% Complete</span>
                <span>Total: 48 modules</span>
            </div>
        </div>
        <div class="grid grid-cols-3 gap-4 shrink-0">
            @foreach([['30','Completed','success-green'],['18','In Progress','warning-amber'],['0','Remaining','on-surface-variant']] as $s)
            <div class="text-center">
                <div class="text-2xl font-headline font-bold text-{{ $s[2] }}">{{ $s[0] }}</div>
                <div class="text-[9px] text-on-surface-variant uppercase tracking-wider mt-0.5">{{ $s[1] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Course Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    @php
    $courses = [
        ['code'=>'CS301','name'=>'Data Structures & Algorithms','teacher'=>'Dr. Alan Turing','totalModules'=>12,'completed'=>8,'col'=>'primary',
         'topics'=>['Arrays & Strings','Linked Lists','Stacks & Queues','Trees','Graphs','Sorting','Hashing','Dynamic Programming'],
         'status'=>[true,true,true,true,true,true,true,true,false,false,false,false]],
        ['code'=>'EE205','name'=>'Digital Logic Design','teacher'=>'Prof. Ada Lovelace','totalModules'=>10,'completed'=>4,'col'=>'secondary',
         'topics'=>['Number Systems','Boolean Algebra','Logic Gates','Combinational Circuits','K-Map','Sequential Circuits','Flip-Flops','Counters','Registers','Memory'],
         'status'=>[true,true,true,true,false,false,false,false,false,false]],
        ['code'=>'MA201','name'=>'Discrete Mathematics','teacher'=>'Prof. R. Kumar','totalModules'=>10,'completed'=>8,'col'=>'tertiary',
         'topics'=>['Set Theory','Relations','Functions','Logic','Proof Techniques','Counting','Graph Theory','Trees','Algebra','Combinatorics'],
         'status'=>[true,true,true,true,true,true,true,true,false,false]],
        ['code'=>'CS205','name'=>'Database Management','teacher'=>'Dr. J. Smith','totalModules'=>10,'completed'=>6,'col'=>'primary',
         'topics'=>['ER Model','Relational Model','SQL Basics','Advanced SQL','Normalization','Transactions','Concurrency','Indexing','NoSQL','Big Data'],
         'status'=>[true,true,true,true,true,true,false,false,false,false]],
    ];
    @endphp
    @foreach($courses as $c)
    @php $pct = round(($c['completed'] / $c['totalModules']) * 100); @endphp
    <div class="glass-panel rounded-2xl p-5">
        <div class="flex items-start justify-between mb-3">
            <div>
                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-{{ $c['col'] }}/10 text-{{ $c['col'] }} border border-{{ $c['col'] }}/20 mb-2 inline-block">{{ $c['code'] }}</span>
                <h3 class="text-sm font-headline font-semibold text-on-surface">{{ $c['name'] }}</h3>
                <p class="text-[11px] text-on-surface-variant">{{ $c['teacher'] }}</p>
            </div>
            <div class="text-right shrink-0">
                <div class="text-lg font-headline font-bold text-{{ $c['col'] }}">{{ $pct }}%</div>
                <div class="text-[9px] text-on-surface-variant">{{ $c['completed'] }}/{{ $c['totalModules'] }} modules</div>
            </div>
        </div>
        <div class="progress-bar mb-4">
            <div class="progress-fill bg-{{ $c['col'] }}" style="width:{{ $pct }}%"></div>
        </div>
        {{-- Modules Grid --}}
        <div class="grid grid-cols-4 gap-1.5">
            @foreach($c['status'] as $idx => $done)
            <div class="p-1.5 rounded-lg text-center text-[9px] font-medium border
                {{ $done ? 'bg-'.$c['col'].'/10 border-'.$c['col'].'/20 text-'.$c['col'] : 'bg-surface-container border-surface-border text-on-surface-variant' }}"
                title="{{ $c['topics'][$idx] ?? 'Module '.($idx+1) }}">
                @if($done)
                    <span class="material-symbols-outlined" style="font-size:14px;">check_circle</span>
                @else
                    M{{ $idx + 1 }}
                @endif
            </div>
            @endforeach
        </div>
        <div class="flex items-center justify-between mt-3">
            <div class="flex gap-3 text-[10px]">
                <span class="flex items-center gap-1 text-success-green"><span class="w-2 h-2 rounded-full bg-success-green"></span> Completed: {{ $c['completed'] }}</span>
                <span class="flex items-center gap-1 text-on-surface-variant"><span class="w-2 h-2 rounded-full bg-surface-border"></span> Pending: {{ $c['totalModules'] - $c['completed'] }}</span>
            </div>
            <a href="{{ route('student.progress.completed') }}" class="text-[10px] text-primary hover:underline font-medium">Details →</a>
        </div>
    </div>
    @endforeach
</div>
@endsection
