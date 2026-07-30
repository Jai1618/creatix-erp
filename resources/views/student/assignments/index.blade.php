@extends('student._layout')

@section('title', 'Assignments')
@section('breadcrumb', 'Assignments')

@section('content')

{{-- Tabs --}}
<div class="glass-panel rounded-2xl p-1 flex gap-1 mb-5">
    @foreach(['All'=>'all','Pending'=>'pending','Submitted'=>'submitted','Graded'=>'graded'] as $label => $tab)
    <button onclick="switchTab('{{ $tab }}')" id="tab-{{ $tab }}"
        class="tab-btn flex-1 py-2 px-3 rounded-xl text-xs font-semibold transition-all {{ $tab === 'all' ? 'bg-primary text-white' : 'text-on-surface-variant hover:text-on-surface' }}">
        {{ $label }}
        @if($tab === 'pending')<span class="ml-1 bg-danger-red text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full">2</span>@endif
    </button>
    @endforeach
</div>

{{-- Assignment Cards --}}
<div id="assignments-list" class="space-y-3">
    @php
    $assignments = [
        ['title'=>'Lab Report: Combinational Circuits','code'=>'EE205','teacher'=>'Prof. Lovelace','dueDate'=>'Today, 11:59 PM','submitted'=>'—','grade'=>null,'status'=>'pending','urgent'=>true,'desc'=>'Write a detailed lab report on the combinational circuits experiment covering half adder, full adder, and multiplexer implementations.'],
        ['title'=>'Project Phase 1: BST Implementation','code'=>'CS301','teacher'=>'Dr. Turing','dueDate'=>'26 Jul 2024','submitted'=>'—','grade'=>null,'status'=>'pending','urgent'=>false,'desc'=>'Implement a Binary Search Tree in C++ with insert, delete, search, and traversal operations.'],
        ['title'=>'Assignment 3: Graph Theory Problems','code'=>'MA201','teacher'=>'Prof. Kumar','dueDate'=>'29 Jul 2024','submitted'=>'—','grade'=>null,'status'=>'pending','urgent'=>false,'desc'=>'Solve 10 graph theory problems covering BFS, DFS, shortest path, and spanning trees.'],
        ['title'=>'ER Diagram – Hospital Database','code'=>'CS205','teacher'=>'Dr. Smith','dueDate'=>'20 Jul 2024','submitted'=>'20 Jul 2024','grade'=>null,'status'=>'submitted','urgent'=>false,'desc'=>'Design a complete ER diagram for a hospital management database with all entities and relationships.'],
        ['title'=>'Assignment 2: SQL Queries','code'=>'CS205','teacher'=>'Dr. Smith','dueDate'=>'10 Jul 2024','submitted'=>'9 Jul 2024','grade'=>'88/100','status'=>'graded','urgent'=>false,'desc'=>'Write SQL queries for the given database schema covering SELECT, JOIN, GROUP BY, and subqueries.'],
        ['title'=>'Truth Table – Logic Gates','code'=>'EE205','teacher'=>'Prof. Lovelace','dueDate'=>'5 Jul 2024','submitted'=>'4 Jul 2024','grade'=>'76/100','status'=>'graded','urgent'=>false,'desc'=>'Create truth tables for AND, OR, NOT, NAND, NOR, XOR gates and verify using boolean algebra.'],
    ];
    @endphp

    @foreach($assignments as $a)
    <div class="assignment-card glass-panel rounded-xl p-5 border hover:border-primary/20 transition-all"
        data-status="{{ $a['status'] }}"
        data-urgency="{{ $a['urgent'] ? 'urgent' : 'normal' }}">
        <div class="flex flex-col sm:flex-row gap-4">
            {{-- Icon --}}
            <div class="w-10 h-10 rounded-xl shrink-0
                {{ $a['status'] === 'graded' ? 'bg-success-green/10 border-success-green/20' :
                   ($a['status'] === 'submitted' ? 'bg-secondary/10 border-secondary/20' :
                   ($a['urgent'] ? 'bg-danger-red/10 border-danger-red/20' : 'bg-warning-amber/10 border-warning-amber/20')) }}
                border flex items-center justify-center">
                <span class="material-symbols-outlined
                    {{ $a['status'] === 'graded' ? 'text-success-green' :
                       ($a['status'] === 'submitted' ? 'text-secondary' :
                       ($a['urgent'] ? 'text-danger-red' : 'text-warning-amber')) }}" style="font-size:20px;">
                    {{ $a['status'] === 'graded' ? 'grade' : ($a['status'] === 'submitted' ? 'task_alt' : 'assignment') }}
                </span>
            </div>

            {{-- Content --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-3 flex-wrap mb-1">
                    <h3 class="text-sm font-headline font-semibold text-on-surface">{{ $a['title'] }}</h3>
                    <div class="flex items-center gap-2 shrink-0">
                        @if($a['urgent'])
                            <span class="badge bg-danger-red/10 text-danger-red border border-danger-red/20 text-[9px]">Urgent</span>
                        @endif
                        @if($a['status'] === 'graded')
                            <span class="badge bg-success-green/10 text-success-green border border-success-green/20 text-[9px]">Graded</span>
                        @elseif($a['status'] === 'submitted')
                            <span class="badge bg-secondary/10 text-secondary border border-secondary/20 text-[9px]">Submitted</span>
                        @else
                            <span class="badge bg-warning-amber/10 text-warning-amber border border-warning-amber/20 text-[9px]">Pending</span>
                        @endif
                    </div>
                </div>

                <p class="text-xs text-on-surface-variant mb-3 leading-relaxed">{{ $a['desc'] }}</p>

                <div class="flex items-center gap-4 flex-wrap text-[10px] text-on-surface-variant">
                    <span class="font-bold text-primary">{{ $a['code'] }}</span>
                    <span>· {{ $a['teacher'] }}</span>
                    <span class="flex items-center gap-1">
                        <span class="material-symbols-outlined {{ $a['urgent'] ? 'text-danger-red' : '' }}" style="font-size:12px;font-variation-settings:'FILL' 0;">schedule</span>
                        <span class="{{ $a['urgent'] ? 'text-danger-red font-semibold' : '' }}">Due: {{ $a['dueDate'] }}</span>
                    </span>
                    @if($a['submitted'] !== '—')
                    <span class="flex items-center gap-1 text-success-green">
                        <span class="material-symbols-outlined" style="font-size:12px;font-variation-settings:'FILL' 0;">check</span>
                        Submitted: {{ $a['submitted'] }}
                    </span>
                    @endif
                    @if($a['grade'])
                    <span class="font-bold text-success-green">Score: {{ $a['grade'] }}</span>
                    @endif
                </div>
            </div>

            {{-- Action --}}
            <div class="shrink-0 flex items-center">
                @if($a['status'] === 'pending')
                    <a href="{{ route('student.assignments.submit') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:opacity-90 transition-opacity">
                        <span class="material-symbols-outlined" style="font-size:14px;">upload</span> Submit
                    </a>
                @elseif($a['status'] === 'submitted')
                    <button class="flex items-center gap-2 px-4 py-2 rounded-lg bg-surface-container border border-surface-border text-on-surface-variant text-xs font-medium hover:border-primary/20 transition-colors">
                        <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 0;">visibility</span> View
                    </button>
                @else
                    <button class="flex items-center gap-2 px-4 py-2 rounded-lg bg-success-green/10 border border-success-green/20 text-success-green text-xs font-semibold hover:bg-success-green/20 transition-colors">
                        <span class="material-symbols-outlined" style="font-size:14px;">download</span> Result
                    </button>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection

@section('extra-script')
function switchTab(tab) {
    document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.remove('bg-primary', 'text-white');
        b.classList.add('text-on-surface-variant');
    });
    const activeBtn = document.getElementById('tab-' + tab);
    activeBtn.classList.add('bg-primary', 'text-white');
    activeBtn.classList.remove('text-on-surface-variant');

    document.querySelectorAll('.assignment-card').forEach(card => {
        const status = card.dataset.status;
        if (tab === 'all') card.style.display = '';
        else if (tab === 'pending' && status === 'pending') card.style.display = '';
        else if (tab === 'submitted' && status === 'submitted') card.style.display = '';
        else if (tab === 'graded' && status === 'graded') card.style.display = '';
        else card.style.display = 'none';
    });
}
@endsection
