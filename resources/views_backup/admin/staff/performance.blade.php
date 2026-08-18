@extends('admin.layout')
@section('title', 'Performance Overview')
@php $activePage = 'performance'; $pageTitle = 'Performance Overview'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Performance Overview</h2>
        <p class="text-slate-400 text-sm mt-1">Review feedback, ratings, and course completion indexes for all teachers</p>
    </div>
</div>

{{-- Performance List --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
    @foreach([
        ['Dr. Rajesh Kumar','Development','96%','4.9/5','4 active batches','indigo'],
        ['Prof. Anita Sharma','Analytics','91%','4.7/5','3 active batches','cyan'],
        ['Mr. Vikram Singh','AI/ML','89%','4.5/5','2 active batches','violet'],
        ['Ms. Priya Nair','Design','94%','4.8/5','1 active batch','emerald']
    ] as [$name,$dept,$complete,$rating,$batches,$color])
    <div class="glass-card rounded-xl p-5 group hover:border-[#6366F1]/30 transition-all">
        <div class="flex justify-between items-start mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#16213E] flex items-center justify-center font-headline text-base font-bold text-white">{{ strtoupper(substr($name,4,2)) }}</div>
                <div>
                    <h4 class="font-headline font-bold text-white text-sm">{{ $name }}</h4>
                    <p class="text-[10px] text-slate-500">{{ $dept }} Department</p>
                </div>
            </div>
            <span class="px-2 py-0.5 bg-{{ $color }}-500/10 text-{{ $color }}-400 text-[10px] font-bold rounded-full">{{ $batches }}</span>
        </div>
        <div class="space-y-3.5 mb-4 text-xs">
            <div class="flex justify-between"><span class="text-slate-400">Student Feedback Score:</span><span class="text-white font-bold">{{ $rating }}</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Course Syllabus Completed:</span><span class="text-emerald-400 font-bold font-mono">{{ $complete }}</span></div>
        </div>
        <div class="w-full bg-white/5 h-1.5 rounded-full mb-4"><div class="bg-[#6366F1] h-full rounded-full" style="width:{{ trim($complete, '%') }}%"></div></div>
        <button onclick="showToast('Loading full review logs...','info')" class="w-full py-2 bg-surface1 hover:bg-[#16213E] text-slate-300 text-xs font-semibold rounded-lg transition-all flex items-center justify-center gap-1.5"><span class="material-symbols-outlined text-[14px]">insights</span>Detailed Insights</button>
    </div>
    @endforeach
</div>
@endsection
