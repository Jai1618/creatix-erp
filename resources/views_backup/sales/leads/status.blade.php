@extends('sales.layout')
@section('title', 'Lead Status Board')
@php $activePage = 'leads-status'; $pageTitle = 'Lead Status'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
<div class="flex items-center justify-between gap-3 mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('sales.leads') }}" class="p-2 rounded-lg bg-surface1 border border-white/10 text-slate-400 hover:text-white transition-all">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        </a>
        <div>
            <h2 class="font-headline text-2xl font-bold text-white">Lead Status Board</h2>
            <p class="text-slate-400 text-sm mt-0.5">Drag leads across stages to update their pipeline status</p>
        </div>
    </div>
    <a href="{{ route('sales.leads.new') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold shadow-lg shadow-indigo-500/20 hover:bg-indigo-500 transition-all">
        <span class="material-symbols-outlined text-[16px]">add</span>Add Lead
    </a>
</div>

{{-- Kanban Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    @foreach([
        ['Interested','42','indigo'],
        ['Follow-up','18','amber'],
        ['Demo','8','cyan'],
        ['Admission','5','emerald'],
        ['Lost','14','red'],
    ] as [$label,$count,$color])
    <div class="glass-card rounded-xl p-4 text-center">
        <p class="text-3xl font-headline font-bold text-{{ $color }}-400">{{ $count }}</p>
        <p class="text-xs font-semibold text-slate-400 mt-1">{{ $label }}</p>
    </div>
    @endforeach
</div>

{{-- Kanban Board --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
    @foreach([
        ['Interested', 'indigo', [
            ['Rahul Sharma', 'Full Stack Dev', '9876543210'],
            ['Ananya Mishra', 'UI/UX Design', '8765432109'],
            ['Vikram Singh', 'Cloud AWS', '7654321098'],
        ]],
        ['Follow-up', 'amber', [
            ['Rohan Verma', 'Python', '6543210987'],
            ['Kavya Nair', 'Data Science', '9876501234'],
        ]],
        ['Demo', 'cyan', [
            ['Sneha Gupta', 'Data Science Pro', '8765401234'],
            ['Arjun Khanna', 'Full Stack', '7654301234'],
        ]],
        ['Admission', 'emerald', [
            ['Sarah Smith', 'Full Stack Dev', '6543201234'],
        ]],
        ['Lost', 'red', [
            ['Anjali Mehta', 'Cloud Computing', '5432101234'],
            ['Deepak Raj', 'Python', '9876541234'],
        ]],
    ] as [$stage, $color, $cards])
    <div class="flex flex-col gap-3">
        <div class="flex items-center justify-between mb-1">
            <span class="text-xs font-bold text-{{ $color }}-400 uppercase tracking-widest">{{ $stage }}</span>
            <span class="text-xs bg-{{ $color }}-500/10 text-{{ $color }}-400 font-bold px-2 py-0.5 rounded-full border border-{{ $color }}-500/20">{{ count($cards) }}</span>
        </div>
        @foreach($cards as [$name, $course, $phone])
        <div class="glass-card rounded-xl p-4 border border-{{ $color }}-500/10 hover:border-{{ $color }}-500/30 transition-all cursor-pointer group">
            <div class="flex items-start justify-between mb-3">
                <div class="w-8 h-8 rounded-full bg-{{ $color }}-500/15 text-{{ $color }}-400 font-bold flex items-center justify-center text-xs">{{ substr($name, 0, 1) }}</div>
                <span class="text-[10px] px-2 py-0.5 rounded-full bg-{{ $color }}-500/10 text-{{ $color }}-400 font-bold border border-{{ $color }}-500/20">{{ $stage }}</span>
            </div>
            <p class="text-sm font-bold text-white mb-0.5">{{ $name }}</p>
            <p class="text-[11px] text-slate-500 mb-3">{{ $course }} • {{ $phone }}</p>
            <div class="flex gap-2">
                <button onclick="showToast('Status changed!','success')" class="flex-1 text-[10px] font-bold text-center py-1.5 rounded-lg bg-{{ $color }}-500/10 text-{{ $color }}-400 hover:bg-{{ $color }}-500/20 transition-all">Change Status</button>
                <a href="{{ route('sales.leads.notes') }}" class="p-1.5 rounded-lg bg-white/5 text-slate-400 hover:text-white transition-all">
                    <span class="material-symbols-outlined text-[14px]">speaker_notes</span>
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @endforeach
</div>
@endsection
