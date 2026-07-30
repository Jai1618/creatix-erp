@extends('sales.layout')
@section('title', 'Sales Reports & Analytics')
@php $activePage = 'reports'; $pageTitle = 'Sales Reports'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
{{-- Page Header --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="font-headline text-2xl lg:text-3xl font-bold text-white">Sales & CRM Analytics</h2>
        <p class="text-slate-400 text-sm mt-1">Detailed breakdown of lead conversions and sales performance</p>
    </div>
    <div class="flex items-center gap-3">
        <select class="bg-surface1 border border-white/10 text-slate-300 text-sm font-semibold rounded-lg px-4 py-2 focus:ring-primary/50">
            <option>Last 30 Days</option>
            <option>This Quarter</option>
            <option>This Year</option>
        </select>
        <button onclick="showToast('Exporting Report...','info')" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-surface1 border border-white/10 text-sm font-semibold hover:bg-white/5 transition-all">
            <span class="material-symbols-outlined text-[18px]">download</span>Export
        </button>
    </div>
</div>

{{-- Top Metrics --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    {{-- Lead Conversion --}}
    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h4 class="font-headline text-lg font-bold text-white">Lead Conversion</h4>
            <span class="material-symbols-outlined text-indigo-400 bg-indigo-500/10 p-2 rounded-xl">monitoring</span>
        </div>
        <div class="flex items-end gap-3 mb-2">
            <span class="text-4xl font-headline font-bold text-white">18.5%</span>
            <span class="text-sm font-bold text-emerald-400 flex items-center mb-1"><span class="material-symbols-outlined text-[16px]">arrow_upward</span> 3.2%</span>
        </div>
        <p class="text-xs text-slate-500">Average conversion rate this month.</p>
        <div class="mt-4 space-y-2">
            <div class="flex justify-between text-xs text-slate-400"><span class="font-semibold">Web Leads</span><span class="text-white font-bold">22%</span></div>
            <div class="flex justify-between text-xs text-slate-400"><span class="font-semibold">Walk-ins</span><span class="text-white font-bold">45%</span></div>
            <div class="flex justify-between text-xs text-slate-400"><span class="font-semibold">Referrals</span><span class="text-white font-bold">68%</span></div>
        </div>
    </div>

    {{-- Admission Report --}}
    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h4 class="font-headline text-lg font-bold text-white">Admissions</h4>
            <span class="material-symbols-outlined text-emerald-400 bg-emerald-500/10 p-2 rounded-xl">how_to_reg</span>
        </div>
        <div class="flex items-end gap-3 mb-2">
            <span class="text-4xl font-headline font-bold text-white">145</span>
            <span class="text-sm font-bold text-emerald-400 flex items-center mb-1"><span class="material-symbols-outlined text-[16px]">arrow_upward</span> 12</span>
        </div>
        <p class="text-xs text-slate-500">Total enrollments finalized this month.</p>
        <div class="mt-4 space-y-2">
            <div class="flex justify-between text-xs text-slate-400"><span class="font-semibold">Full Stack</span><span class="text-white font-bold">65</span></div>
            <div class="flex justify-between text-xs text-slate-400"><span class="font-semibold">Data Science</span><span class="text-white font-bold">45</span></div>
            <div class="flex justify-between text-xs text-slate-400"><span class="font-semibold">UI/UX Design</span><span class="text-white font-bold">35</span></div>
        </div>
    </div>

    {{-- Sales Performance --}}
    <div class="glass-card rounded-2xl p-6 relative overflow-hidden">
        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-orange-500/10 rounded-full blur-2xl"></div>
        <div class="flex items-center justify-between mb-4">
            <h4 class="font-headline text-lg font-bold text-white">Sales Performance</h4>
            <span class="material-symbols-outlined text-orange-400 bg-orange-500/10 p-2 rounded-xl">payments</span>
        </div>
        <div class="flex items-end gap-3 mb-2">
            <span class="text-4xl font-headline font-bold text-white">₹ 12.5L</span>
            <span class="text-sm font-bold text-emerald-400 flex items-center mb-1"><span class="material-symbols-outlined text-[16px]">arrow_upward</span> 8%</span>
        </div>
        <p class="text-xs text-slate-500">Revenue generated from new admissions.</p>
        <div class="mt-4 pt-4 border-t border-white/5 flex justify-between items-center">
            <div>
                <p class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">Target</p>
                <p class="text-sm font-bold text-slate-300">₹ 15.0L</p>
            </div>
            <div class="w-24 bg-white/5 h-2 rounded-full overflow-hidden">
                <div class="bg-orange-500 h-full rounded-full transition-all" style="width: 83%"></div>
            </div>
        </div>
    </div>
</div>

{{-- Main Charts Area --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    
    {{-- Monthly Conversion Trend --}}
    <div class="glass-card rounded-2xl p-6">
        <h4 class="font-headline text-lg font-bold text-white mb-6">Conversion Trend</h4>
        <div class="h-64 flex items-end justify-between gap-2">
            @foreach([['Week 1', 12, 45], ['Week 2', 18, 60], ['Week 3', 25, 80], ['Week 4', 40, 110]] as [$week, $adm, $leads])
            <div class="flex-1 flex flex-col items-center justify-end gap-2 group h-full">
                <div class="w-full flex items-end justify-center gap-1 h-[80%]">
                    {{-- Leads Bar --}}
                    <div class="w-1/3 bg-indigo-500/20 rounded-t-sm relative group-hover:bg-indigo-500/40 transition-colors" style="height: {{ ($leads/150)*100 }}%">
                        <div class="absolute -top-6 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 text-[10px] text-indigo-300 font-bold">{{ $leads }}</div>
                    </div>
                    {{-- Admissions Bar --}}
                    <div class="w-1/3 bg-emerald-500 rounded-t-sm relative group-hover:brightness-110 transition-all shadow-[0_0_10px_rgba(16,185,129,0.3)]" style="height: {{ ($adm/150)*100 }}%">
                        <div class="absolute -top-6 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 text-[10px] text-emerald-400 font-bold">{{ $adm }}</div>
                    </div>
                </div>
                <span class="text-xs font-semibold text-slate-500 mt-2">{{ $week }}</span>
            </div>
            @endforeach
        </div>
        <div class="flex justify-center gap-6 mt-4 pt-4 border-t border-white/5">
            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded bg-indigo-500/30"></span><span class="text-xs text-slate-400">Total Leads</span></div>
            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded bg-emerald-500"></span><span class="text-xs text-slate-400">Converted Admissions</span></div>
        </div>
    </div>

    {{-- Sales Rep Performance --}}
    <div class="glass-card rounded-2xl p-6">
        <h4 class="font-headline text-lg font-bold text-white mb-6">Sales Rep Performance</h4>
        <div class="space-y-6">
            @foreach([
                ['Amit Sharma', 45, 12, '80%'],
                ['Priya Mehta', 38, 10, '65%'],
                ['Rahul Verma', 32, 8,  '55%'],
                ['Sneha Patil', 30, 9,  '60%']
            ] as [$name, $leads, $conv, $pct])
            <div>
                <div class="flex justify-between items-center mb-2">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-surface1 flex items-center justify-center font-bold text-slate-300 text-xs">{{ substr($name, 0, 1) }}</div>
                        <div>
                            <p class="text-sm font-bold text-white">{{ $name }}</p>
                            <p class="text-[10px] text-slate-500">{{ $leads }} Leads handled</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-emerald-400">{{ $conv }} Admissions</p>
                    </div>
                </div>
                <div class="w-full bg-white/5 h-1.5 rounded-full overflow-hidden">
                    <div class="bg-indigo-500 h-full rounded-full" style="width: {{ $pct }}"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>

@endsection
