@extends('sales.layout')
@section('title', 'Sales Performance Report')
@php $activePage = 'reports-sales'; $pageTitle = 'Sales Performance'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
<div class="flex items-center justify-between gap-3 mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('sales.reports') }}" class="p-2 rounded-lg bg-surface1 border border-white/10 text-slate-400 hover:text-white transition-all">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        </a>
        <div>
            <h2 class="font-headline text-2xl font-bold text-white">Sales Performance Report</h2>
            <p class="text-slate-400 text-sm mt-0.5">Individual and team-level performance metrics</p>
        </div>
    </div>
    <button onclick="showToast('Exporting...','info')" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-surface1 border border-white/10 text-sm font-semibold hover:bg-white/5 transition-all">
        <span class="material-symbols-outlined text-[18px]">download</span>Export
    </button>
</div>

{{-- Revenue Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['Total Revenue','₹ 12.5L','emerald','payments'],
        ['Monthly Target','₹ 15.0L','amber','track_changes'],
        ['Target Achieved','83%','indigo','percent'],
        ['Avg. Deal Size','₹ 38,500','cyan','trending_up'],
    ] as [$label,$val,$color,$icon])
    <div class="glass-card rounded-xl p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-slate-400">{{ $label }}</p>
                <p class="text-2xl lg:text-3xl font-headline font-bold text-{{ $color }}-400 mt-1.5">{{ $val }}</p>
            </div>
            <div class="p-2 bg-{{ $color }}-500/10 rounded-xl">
                <span class="material-symbols-outlined text-{{ $color }}-400 text-[20px]">{{ $icon }}</span>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Target Progress --}}
<div class="glass-card rounded-2xl p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h4 class="font-headline text-base font-bold text-white">Monthly Revenue Target Progress</h4>
        <span class="text-sm font-bold text-indigo-400">₹ 12.5L / ₹ 15.0L</span>
    </div>
    <div class="relative w-full bg-white/5 h-4 rounded-full overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-500 to-violet-500 h-full rounded-full transition-all" style="width: 83%"></div>
    </div>
    <div class="flex justify-between mt-2 text-xs text-slate-500">
        <span>₹ 0</span><span>₹ 7.5L</span><span>₹ 15.0L</span>
    </div>
</div>

{{-- Individual Performance Table --}}
<div class="glass-card rounded-2xl overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-white/10">
        <h3 class="font-bold text-white text-sm">Sales Executive Leaderboard</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white/5 border-b border-white/10">
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Rank</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Sales Executive</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Leads Handled</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Conversions</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Revenue</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Rate</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach([
                    ['1', '🥇', 'Amit Sharma', '95', '42', '₹ 4.2L', '44%', 'emerald'],
                    ['2', '🥈', 'Priya Mehta', '78', '32', '₹ 3.1L', '41%', 'slate'],
                    ['3', '🥉', 'Rahul Verma', '65', '25', '₹ 2.4L', '38%', 'slate'],
                    ['4', '', 'Sneha Patil', '60', '22', '₹ 2.1L', '37%', 'slate'],
                    ['5', '', 'Kavita Rao', '55', '18', '₹ 1.7L', '33%', 'slate'],
                ] as [$rank,$medal,$name,$leads,$conv,$rev,$rate,$color])
                <tr class="hover:bg-white/5 transition-colors {{ $rank === '1' ? 'bg-emerald-500/5' : '' }}">
                    <td class="px-6 py-4">
                        <span class="text-sm">{{ $medal }} #{{ $rank }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-{{ $color }}-500/10 text-{{ $color === 'emerald' ? 'emerald' : 'primary' }}-400 font-bold flex items-center justify-center text-xs">{{ substr($name, 0, 1) }}</div>
                            <p class="text-sm font-bold text-white">{{ $name }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-400">{{ $leads }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-{{ $color === 'emerald' ? 'emerald' : 'indigo' }}-400">{{ $conv }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-white">{{ $rev }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="flex-1 min-w-[80px] h-1.5 bg-white/5 rounded-full overflow-hidden">
                                <div class="bg-{{ $color === 'emerald' ? 'emerald' : 'indigo' }}-500 h-full rounded-full" style="width: {{ $rate }}"></div>
                            </div>
                            <span class="text-xs font-bold text-slate-400">{{ $rate }}</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
