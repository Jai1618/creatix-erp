@extends('sales.layout')
@section('title', 'Admission Report')
@php $activePage = 'reports-admission'; $pageTitle = 'Admission Report'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
<div class="flex items-center justify-between gap-3 mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('sales.reports') }}" class="p-2 rounded-lg bg-surface1 border border-white/10 text-slate-400 hover:text-white transition-all">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        </a>
        <div>
            <h2 class="font-headline text-2xl font-bold text-white">Admission Report</h2>
            <p class="text-slate-400 text-sm mt-0.5">Course-wise enrollment numbers and trend analysis</p>
        </div>
    </div>
    <div class="flex gap-3">
        <select class="bg-surface1 border border-white/10 text-slate-300 text-sm font-semibold rounded-lg px-4 py-2 focus:ring-primary/50">
            <option>This Month</option><option>Last Month</option><option>This Quarter</option>
        </select>
        <button onclick="showToast('Exporting...','info')" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-surface1 border border-white/10 text-sm font-semibold hover:bg-white/5 transition-all">
            <span class="material-symbols-outlined text-[18px]">download</span>Export
        </button>
    </div>
</div>

{{-- Admission Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['Total Admissions','145','emerald','how_to_reg'],
        ['New This Month','32','indigo','person_add'],
        ['Male Students','88','cyan','man'],
        ['Female Students','57','violet','woman'],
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

{{-- Course-wise Admissions --}}
<div class="glass-card rounded-2xl overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-white/10">
        <h3 class="font-bold text-white text-sm">Course-wise Admissions This Month</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white/5 border-b border-white/10">
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Course Name</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Total Seats</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Enrolled</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Revenue</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Fill Rate</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach([
                    ['Full Stack Development','30','22','₹ 9,90,000','73%','indigo'],
                    ['Data Science Pro','25','18','₹ 9,00,000','72%','cyan'],
                    ['UI/UX Design Masterclass','20','15','₹ 4,50,000','75%','violet'],
                    ['Python Programming','25','20','₹ 4,00,000','80%','emerald'],
                    ['Cloud Computing AWS','20','10','₹ 4,00,000','50%','amber'],
                ] as [$course,$seats,$enrolled,$rev,$pct,$color])
                <tr class="hover:bg-white/5 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-8 bg-{{ $color }}-500 rounded-full"></div>
                            <p class="text-sm font-bold text-white">{{ $course }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-400">{{ $seats }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-{{ $color }}-400">{{ $enrolled }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-emerald-400">{{ $rev }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="flex-1 h-1.5 bg-white/5 rounded-full overflow-hidden">
                                <div class="bg-{{ $color }}-500 h-full rounded-full" style="width: {{ $pct }}"></div>
                            </div>
                            <span class="text-xs font-bold text-slate-400">{{ $pct }}</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Monthly Trend --}}
<div class="glass-card rounded-2xl p-6">
    <h4 class="font-headline text-base font-bold text-white mb-5">Monthly Admission Trend</h4>
    <div class="flex items-end gap-3 h-40">
        @foreach([['Jul','45','indigo'],['Aug','62','indigo'],['Sep','58','indigo'],['Oct','75','indigo'],['Nov (so far)','32','primary']] as [$month,$count,$color])
        <div class="flex-1 flex flex-col items-center justify-end gap-1">
            <span class="text-xs font-bold text-white">{{ $count }}</span>
            <div class="w-full rounded-t-lg bg-{{ $color === 'primary' ? 'primary' : 'indigo' }}-500 {{ $color === 'primary' ? 'opacity-100' : 'opacity-50' }}" style="height: {{ round(($count/100)*100) }}%"></div>
            <span class="text-[10px] text-slate-500 font-semibold">{{ $month }}</span>
        </div>
        @endforeach
    </div>
</div>
@endsection
